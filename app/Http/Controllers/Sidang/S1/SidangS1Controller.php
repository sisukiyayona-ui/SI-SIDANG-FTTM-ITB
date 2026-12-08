<?php

namespace App\Http\Controllers\Sidang\S1;

use App\Http\Controllers\Controller;
use App\Models\TAjuanSidang;
use App\Models\TProdi;
use App\Models\TUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SidangS1Controller extends Controller
{
    public function index(Request $request)
    {
        $user = session('auth_user');
        $strata = 'S1';

        $juduls = collect();
        $activeJudulId = null;

        $tahapSub = function ($tahapan) {
            return '(SELECT x.* FROM t_ajuan_sidang x INNER JOIN (SELECT id_judul, MAX(id) as max_id FROM t_ajuan_sidang WHERE tahapan_sidang = "' . $tahapan . '" GROUP BY id_judul) y ON x.id = y.max_id AND x.id_judul = y.id_judul)';
        };

        // S1 tidak memakai KPPS: setelah TU Prodi approve, status lanjut ke
        // fakultas dan menjadi terjadwal begitu tanggal sidang diisi.
        $caseSql = function ($alias, $tahapan) {
            return "
                CASE
                    WHEN MAX({$alias}.status_lulus) IS NOT NULL AND MAX({$alias}.status_lulus) != 'diajukan' THEN MAX({$alias}.status_lulus)
                    WHEN MAX({$alias}.id) IS NULL OR COALESCE(MAX({$alias}.status_ajukan_mhs), 't') != 'y' THEN 'belum diajukan'
                    WHEN COALESCE(MAX({$alias}.status_ajukan_prodi), 't') != 'y' THEN 'diproses di TU Prodi'
                    WHEN EXISTS (
                        SELECT 1 FROM t_app_ajuan_sidang app
                        INNER JOIN t_ajuan_sidang x2 ON x2.id = app.ID_AJUAN_SIDANG
                        WHERE x2.id_judul = j.id AND x2.tahapan_sidang = '{$tahapan}' AND app.STATUS_APPROVE = 'f'
                    ) THEN 'rejected'
                    WHEN MAX({$alias}.tgl_sidang) IS NOT NULL THEN 'terjadwal'
                    ELSE 'diproses di fakultas'
                END";
        };

        $query = DB::table('t_judul as j')
            ->leftJoin('t_user as u', 'j.ID_USER_MHS', '=', 'u.id')
            ->select(
                'j.id as id_judul',
                'j.JUDUL as Judul',
                'j.NIM as Nim',
                'u.NAMA_LENGKAP as nama_mhs',
                'u.NAMA_PRODI as nama_prodi',
                DB::raw($caseSql('a1', 'TA I') . ' as tahap1'),
                DB::raw($caseSql('a2', 'TA II') . ' as tahap2')
            )
            ->leftJoin(DB::raw($tahapSub('TA I') . ' as a1'), 'j.id', '=', 'a1.id_judul')
            ->leftJoin(DB::raw($tahapSub('TA II') . ' as a2'), 'j.id', '=', 'a2.id_judul')
            ->where(function ($q) use ($strata) {
                $q->where('u.STRATA', $strata)
                  ->orWhereExists(function ($sub) use ($strata) {
                      $sub->selectRaw('1')
                          ->from('t_ajuan_sidang as xs')
                          ->whereColumn('xs.id_judul', 'j.id')
                          ->where('xs.STRATA', $strata);
                  });
            })
            ->groupBy('j.id', 'j.JUDUL', 'j.NIM', 'u.NAMA_LENGKAP', 'u.NAMA_PRODI');

        if ($user['role'] === 'TU Prodi') {
            $prodiIds = DB::table('t_user_prodi')
                ->where('ID_USER', $user['id'] ?? 0)
                ->pluck('ID_PRODI')
                ->all();

            if (!empty($prodiIds)) {
                $kodeProdiList = TProdi::whereIn('id', $prodiIds)->pluck('KODE_PRODI')->all();
                // Muncul jika ajuan punya prodi TU, ATAU mahasiswa prodinya cocok
                // (judul yang belum punya ajuan tetap terlihat)
                $query->where(function ($q) use ($prodiIds, $kodeProdiList) {
                    $q->whereExists(function ($sub) use ($prodiIds) {
                        $sub->selectRaw('1')
                            ->from('t_ajuan_sidang as xp')
                            ->whereColumn('xp.ID_JUDUL', 'j.id')
                            ->whereIn('xp.ID_PRODI', $prodiIds);
                    });
                    if (!empty($kodeProdiList)) {
                        $q->orWhereIn('u.KODE_PRODI', $kodeProdiList)
                          ->orWhereExists(function ($sub) use ($kodeProdiList) {
                              $sub->selectRaw('1')
                                  ->from('t_ajuan_sidang as xp')
                                  ->whereColumn('xp.ID_JUDUL', 'j.id')
                                  ->whereIn('xp.KODE_PRODI', $kodeProdiList);
                          });
                    }
                });
            } else {
                $query->where(function ($q) use ($user) {
                    $q->where('u.KODE_PRODI', $user['kode_prodi'])
                      ->orWhereExists(function ($sub) use ($user) {
                          $sub->selectRaw('1')
                              ->from('t_ajuan_sidang as xp')
                              ->whereColumn('xp.ID_JUDUL', 'j.id')
                              ->where('xp.KODE_PRODI', $user['kode_prodi']);
                      });
                });
            }
        } elseif ($user['role'] === 'FS') {
            // FS melihat semua
        } elseif ($user['role'] === 'KPPS') {
            // KPPS hanya menangani S3
            $query->whereRaw('1 = 0');
        } elseif (in_array($user['role'], ['Pembimbing', 'Penguji'])) {
            $query->join('t_tim_sidang as ts', 'j.id', '=', 'ts.ID_JUDUL')
                  ->where('ts.ID_USER_PENILAI', $user['id']);
        } elseif ($user['role'] === 'Ketua Sidang') {
            $query->whereExists(function ($sub) use ($user) {
                $sub->selectRaw('1')
                    ->from('t_tim_sidang as tk')
                    ->whereColumn('tk.ID_JUDUL', 'j.id')
                    ->where('tk.ID_USER_PENILAI', $user['id'] ?? 0)
                    ->whereRaw("UPPER(tk.STATUS_TIM_SIDANG) LIKE '%KETUA SIDANG%'");
            });
        }

        // Filter kolom dasar langsung di $query agar MySQL menyaring baris sebelum evaluasi subquery status
        if ($nim = $request->get('nim')) {
            $query->where('j.NIM', 'like', '%' . $nim . '%');
        }
        if ($nama = $request->get('nama')) {
            $query->where('u.NAMA_LENGKAP', 'like', '%' . $nama . '%');
        }
        if ($judul = $request->get('judul')) {
            $query->where('j.JUDUL', 'like', '%' . $judul . '%');
        }
        if ($namaProdi = $request->get('nama_prodi')) {
            $query->where('u.NAMA_PRODI', 'like', '%' . $namaProdi . '%');
        }

        $statusFilters = array_filter([
            'tahap1' => $request->get('tahap1'),
            'tahap2' => $request->get('tahap2'),
        ]);

        if (empty($statusFilters)) {
            $tracking = $query->orderBy('j.id', 'desc')
                ->paginate($this->resolvePerPage($request))
                ->withQueryString();
        } else {
            $tracking = DB::table(DB::raw("({$query->orderBy('j.id', 'desc')->toSql()}) as track"))
                ->mergeBindings($query)
                ->where(function ($q) use ($statusFilters) {
                    foreach ($statusFilters as $col => $val) {
                        $q->where($col, $val);
                    }
                })
                ->paginate($this->resolvePerPage($request))->withQueryString();
        }

        if ($request->ajax()) {
            $tableHtml = view('sidang.s1._table', compact('tracking', 'strata'))->render();
            return response()->json(['html' => $tableHtml]);
        }

        $mahasiswaList = collect();
        if (in_array($user['role'], ['TU Prodi', 'FS'])) {
            $mhsQuery = TUser::where('JENIS_USER', 'Mahasiswa')
                ->where('STRATA', 'S1')
                ->where('STATUS_AKTIF', 'AKTIF')
                ->whereNotIn('id', function ($sub) {
                    $sub->select('ID_USER_MHS')->from('t_judul')->whereNotNull('ID_USER_MHS');
                });
            if ($user['role'] === 'TU Prodi') {
                $prodiIds = DB::table('t_user_prodi')
                    ->where('id_user', $user['id'] ?? 0)
                    ->pluck('id_prodi')
                    ->all();
                if (!empty($prodiIds)) {
                    $kodeProdiList = TProdi::whereIn('id', $prodiIds)->pluck('KODE_PRODI');
                    $mhsQuery->whereIn('KODE_PRODI', $kodeProdiList);
                } else {
                    $mhsQuery->where('KODE_PRODI', $user['kode_prodi']);
                }
            }
            $mahasiswaList = $mhsQuery->orderBy('NAMA_LENGKAP')->get(['id', 'NIP_NIM', 'NAMA_LENGKAP']);
        }

        return view('sidang.s1.index', compact('strata', 'tracking', 'juduls', 'activeJudulId', 'mahasiswaList'));
    }
    
    public function show($id)
    {
        $sidang = TAjuanSidang::find($id);

        if (!$sidang) {
            abort(404);
        }

        return redirect()->route('sidang.s1', ['judul' => $sidang->ID_JUDUL]);
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'tgl_sidang' => 'nullable|date',
            'waktu_sidang' => 'nullable',
            'ruang_sidang' => 'nullable|string|max:250',
            'status_ajukan_prodi' => 'nullable|in:y,t',
            'status_lulus' => 'nullable|string|max:50',
        ]);
        
        $sidang = TAjuanSidang::find($id);
        if ($sidang) {
            $sidang->update([
                'tgl_sidang' => $request->tgl_sidang,
                'waktu_sidang' => $request->waktu_sidang,
                'ruang_sidang' => $request->ruang_sidang,
                'status_ajukan_prodi' => $request->status_ajukan_prodi,
                'status_lulus' => $request->status_lulus,
                'tgl_update' => now(),
            ]);
        }
        
        return redirect()->back()->with('success', 'Data sidang berhasil diperbarui');
    }

    public function ubahJudul($idJudul)
    {
        $judul = DB::table('t_judul')
            ->select('t_judul.ID as id_judul', 't_judul.JUDUL as Judul', 't_judul.ABSTRAK as ABSTRAK', 't_judul.OPSI as OPSI', 't_user.NAMA_LENGKAP as nama_mhs', 't_user.NIP_NIM as Nim')
            ->join('t_user', 't_judul.NIM', '=', 't_user.NIP_NIM')
            ->where('t_judul.ID', $idJudul)
            ->first();

        if (!$judul) {
            abort(404);
        }

        $history = DB::table('t_judul_temp')
            ->select('ID_JUDUL', 'JUDUL as judul_lama', 'JUDUL_BARU as judul_baru', 'OPSI as opsi', 'OPSI_BARU as opsi_baru', 'TAHAP_PERUBAHAN as tahap', 'ALASAN_PERUBAHAN as alasan', 'TGL_CREATE as tgl_create')
            ->where('ID_JUDUL', $idJudul)
            ->orderBy('ID', 'desc')
            ->get();

        return view('sidang.ubah-judul', [
            'judul' => $judul,
            'history' => $history,
            'tahapOptions' => ['TA I', 'TA II'],
            'idJudul' => $idJudul,
            'indexRoute' => route('sidang.s1'),
            'storeRoute' => route('sidang.s1.store-ubah-judul', $idJudul),
            'indexLabel' => 'Sidang S1',
        ]);
    }

    public function storeUbahJudul(Request $request, $idJudul)
    {
        $request->validate([
            'judul_baru' => 'required|string',
            'abstrak' => 'required|string|max:1000',
            'opsi_baru' => 'nullable|string|max:250',
            'tahap' => 'required|in:TA I,TA II',
            'alasan' => 'required|string',
        ]);

        $user = session('auth_user');
        $judulRow = DB::table('t_judul')->where('id', $idJudul)->first();
        $nim = $judulRow->NIM ?? null;
        $opsiLama = $request->input('opsi_lama', $judulRow->OPSI ?? null);

        DB::table('t_judul_temp')->insert([
            'ID_JUDUL' => $idJudul,
            'JUDUL' => $request->judul_lama,
            'JUDUL_BARU' => $request->judul_baru,
            'ABSTRAK' => $request->abstrak,
            'TAHAP_PERUBAHAN' => $request->tahap,
            'ALASAN_PERUBAHAN' => $request->alasan,
            'OPSI' => $opsiLama,
            'OPSI_BARU' => $request->input('opsi_baru'),
            'ID_USER_MHS' => $user['id'],
            'NIM' => $nim,
            'TGL_CREATE' => now(),
        ]);

        DB::table('t_judul')
            ->where('id', $idJudul)
            ->update([
                'Judul' => $request->judul_baru,
                'ABSTRAK' => $request->abstrak,
                'OPSI' => $request->input('opsi_baru'),
                'tgl_update' => now(),
            ]);

        DB::table('t_ajuan_sidang')
            ->where('id_judul', $idJudul)
            ->update(['Judul' => $request->judul_baru, 'tgl_update' => now()]);

        DB::table('t_penilaian')
            ->where('id_judul', $idJudul)
            ->update(['judul' => $request->judul_baru, 'tgl_update' => now()]);

        return redirect()->route('sidang.s1.ubah-judul', $idJudul)->with('success', 'Judul berhasil diubah');
    }

    public function storeJudul(Request $request)
    {
        $user = session('auth_user');

        $request->validate([
            'id_user_mhs' => 'required|exists:t_user,id',
            'judul'       => 'required|string|max:500',
            'abstrak'     => 'required|string|max:1000',
        ]);

        $mhs = TUser::find($request->id_user_mhs);
        if (!$mhs) {
            return redirect()->back()->with('error', 'Mahasiswa tidak ditemukan.');
        }

        $kodeProdiMhs = \App\Services\MasterExcelService::normalizeKodeProdiByStrata($mhs->KODE_PRODI, 'S1');
        $prodi = TProdi::where('KODE_PRODI', $kodeProdiMhs)->first();
        if (!$prodi) {
            return redirect()->back()->with('error', 'Prodi mahasiswa tidak ditemukan. Periksa data prodi mahasiswa.');
        }

        $existingJudul = DB::table('t_judul')
            ->where(function ($q) use ($mhs) {
                $q->where('NIM', $mhs->NIP_NIM)->orWhere('ID_USER_MHS', $mhs->id);
            })
            ->first();

        if ($existingJudul) {
            $judulId = $existingJudul->id ?? $existingJudul->ID;
            $hasAjuan = DB::table('t_ajuan_sidang')
                ->where('ID_JUDUL', $judulId)
                ->where('TAHAPAN_SIDANG', 'TA I')
                ->exists();

            if ($hasAjuan) {
                return redirect()->back()->with('error', 'Mahasiswa dengan NIM ' . $mhs->NIP_NIM . ' sudah memiliki judul.');
            }

            $this->insertAjuanTahap1FromTuProdi($judulId, $existingJudul->JUDUL ?? $request->judul, $mhs, $prodi, $user);
            return redirect()->back()->with('success', 'Judul sudah ada; pengajuan TA I dilengkapi dengan status Belum Diajukan.');
        }

        try {
            DB::transaction(function () use ($request, $mhs, $prodi, $user) {
                $judulId = DB::table('t_judul')->insertGetId([
                    'JUDUL'       => $request->judul,
                    'ABSTRAK'     => $request->abstrak ?? null,
                    'ID_USER_MHS' => $request->id_user_mhs,
                    'NIM'         => $mhs->NIP_NIM,
                    'THN_CREATE'  => date('Y'),
                    'TGL_CREATE'  => now(),
                    'TGL_UPDATE'  => now(),
                ]);

                $this->insertAjuanTahap1FromTuProdi($judulId, $request->judul, $mhs, $prodi, $user);
            });
        } catch (\Throwable $e) {
            \Log::error('storeJudul S1 gagal', ['error' => $e->getMessage(), 'mhs' => $mhs->id]);
            return redirect()->back()->with('error', 'Gagal menambah judul: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Judul berhasil ditambahkan dengan status Belum Diajukan.');
    }

    /**
     * Insert ajuan TA I saat judul S1 dibuat oleh TU Prodi / FS.
     * STATUS_AJUKAN_MHS = 't' agar status tetap "Belum Diajukan" sampai
     * mahasiswa klik Ajukan (baru jadi "Diproses di TU Prodi").
     */
    private function insertAjuanTahap1FromTuProdi(int $judulId, string $judul, $mhs, $prodi, array $user): void
    {
        DB::table('t_ajuan_sidang')->insert([
            'ID_USER'             => $mhs->id,
            'NIM'                 => $mhs->NIP_NIM,
            'NAMA_MHS'            => $mhs->NAMA_LENGKAP,
            'ANGKATAN'            => $mhs->THN_ANGKATAN ?? date('Y'),
            'ID_JUDUL'            => $judulId,
            'JUDUL'               => $judul,
            'TAHAPAN_SIDANG'      => 'TA I',
            'STRATA'              => 'S1',
            'STATUS_AJUKAN_MHS'   => 't',
            'STATUS_AJUKAN_PRODI' => 't',
            'STATUS_LULUS'        => null,
            'TGL_SIDANG'          => null,
            'WAKTU_SIDANG'        => null,
            'RUANG_SIDANG'        => null,
            'ID_PRODI'            => $prodi->id ?? null,
            'KODE_PRODI'          => $mhs->KODE_PRODI,
            'NAMA_PRODI'          => $mhs->NAMA_PRODI ?? '-',
            'ID_USER_CREATE'      => $user['id'],
            'NAMA_USER_CREATE'    => $user['nama_lengkap'],
            'THN_CREATE'          => date('Y'),
            'TGL_CREATE'          => now(),
            'TGL_UPDATE'          => now(),
        ]);
    }

    public function showTahap($tahapan)
    {
        $user = session('auth_user');
        $tahapan = explode('?', $tahapan)[0];
        $idJudul = (int) (request('id_judul') ?? session('active_judul_id'));
        if (!$idJudul) {
            return response()->json(['error' => 'ID Judul diperlukan.'], 400);
        }

        $context = app(\App\Services\Tahap\TahapContextService::class)->build($tahapan, $idJudul, $user, 'S1');

        return request()->ajax()
            ? view($context['viewName'], $context['viewData'])->render()
            : view($context['viewName'], $context['viewData']);
    }
}
