<?php

namespace App\Http\Controllers\Sidang\S3;

use App\Http\Controllers\Controller;
use App\Models\TAjuanSidang;
use App\Models\TJudul;
use App\Support\S3Tahapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SidangS3Controller extends Controller
{
    public function index(Request $request)
    {
        $user = session('auth_user');
        $strata = 'S3';

        $aturan = $request->get('aturan');
        if (!in_array($aturan, ['lama', 'per43'], true)) {
            $autoTahapan = $request->get('tahapan');
            $aturan = ($autoTahapan && in_array($autoTahapan, S3Tahapan::PER_43_TAHAPAN, true)) ? 'per43' : 'lama';
        }
        $isPer43 = ($aturan === 'per43');
        $stages = S3Tahapan::stages($isPer43);

        $juduls = collect();
        $activeJudulId = null;

        $tahapSub = function ($tahapan) {
            return '(SELECT x.* FROM t_ajuan_sidang x INNER JOIN (SELECT id_judul, MAX(id) as max_id FROM t_ajuan_sidang WHERE tahapan_sidang = "' . $tahapan . '" GROUP BY id_judul) y ON x.id = y.max_id AND x.id_judul = y.id_judul)';
        };

        $caseSql = function ($alias, $tahapan) {
            return "
                CASE
                    WHEN MAX({$alias}.status_lulus) IS NOT NULL AND MAX({$alias}.status_lulus) != 'diajukan' THEN MAX({$alias}.status_lulus)
                    WHEN MAX({$alias}.id) IS NULL OR COALESCE(MAX({$alias}.status_ajukan_mhs), 't') != 'y' THEN 'belum diajukan'
                    WHEN COALESCE(MAX({$alias}.status_ajukan_prodi), 't') != 'y' THEN 'belum diajukan'
                    WHEN COALESCE(MAX({$alias}.status_ajukan_kpps), 't') = 'y' AND EXISTS (
                        SELECT 1 FROM t_kpps k0
                        INNER JOIN t_ajuan_sidang x0 ON x0.KODE_PRODI = k0.KODE_PRODI
                        WHERE x0.id_judul = j.id AND x0.tahapan_sidang = '{$tahapan}' AND k0.STATUS_AKTIF = 'AKTIF'
                    ) AND (
                        SELECT COUNT(DISTINCT app.ID_USER) FROM t_app_ajuan_sidang app
                        INNER JOIN t_ajuan_sidang x2 ON x2.id = app.ID_AJUAN_SIDANG
                        WHERE x2.id_judul = j.id AND x2.tahapan_sidang = '{$tahapan}' AND app.STATUS_APPROVE IN ('t', 'y')
                        AND EXISTS (SELECT 1 FROM t_kpps kk WHERE kk.ID_USER = app.ID_USER AND kk.STATUS_AKTIF = 'AKTIF')
                    ) >= (
                        SELECT COUNT(DISTINCT k.ID_USER) FROM t_kpps k
                        INNER JOIN t_ajuan_sidang x3 ON x3.KODE_PRODI = k.KODE_PRODI
                        WHERE x3.id_judul = j.id AND x3.tahapan_sidang = '{$tahapan}' AND k.STATUS_AKTIF = 'AKTIF'
                    ) THEN 'terjadwal'
                    WHEN COALESCE(MAX({$alias}.status_ajukan_kpps), 't') = 'y' THEN 'menunggu approve kpps'
                    WHEN EXISTS (
                        SELECT 1 FROM t_app_ajuan_sidang app
                        INNER JOIN t_ajuan_sidang x2 ON x2.id = app.ID_AJUAN_SIDANG
                        WHERE x2.id_judul = j.id AND x2.tahapan_sidang = '{$tahapan}' AND app.STATUS_APPROVE = 'f'
                    ) THEN 'rejected'
                    ELSE 'diproses di fakultas'
                END";
        };

        $selects = [
            'j.id as id_judul',
            'j.JUDUL as Judul',
            'j.NIM as Nim',
            'u.NAMA_LENGKAP as nama_mhs',
            'u.NAMA_PRODI as nama_prodi',
        ];
        foreach ($stages as $idx => $stage) {
            $alias = 'a' . ($idx + 1);
            $selects[] = DB::raw($caseSql($alias, $stage['tahapan']) . ' as ' . $stage['key']);
        }

        $query = DB::table('t_judul as j')
            ->leftJoin('t_user as u', 'j.ID_USER_MHS', '=', 'u.id')
            ->select($selects);

        foreach ($stages as $idx => $stage) {
            $alias = 'a' . ($idx + 1);
            $query->leftJoin(DB::raw($tahapSub($stage['tahapan']) . ' as ' . $alias), 'j.id', '=', $alias . '.id_judul');
        }

        $query->where(function ($q) use ($strata) {
                $q->where('u.STRATA', $strata)
                  ->orWhereExists(function ($sub) use ($strata) {
                      $sub->selectRaw('1')
                          ->from('t_ajuan_sidang as xs')
                          ->whereColumn('xs.id_judul', 'j.id')
                          ->where('xs.STRATA', $strata);
                  });
            });

        S3Tahapan::applyAturanScope($query, $isPer43, 'j', 'u');

        $query->groupBy('j.id', 'j.JUDUL', 'j.NIM', 'u.NAMA_LENGKAP', 'u.NAMA_PRODI');

        if ($user['role'] === 'TU Prodi') {
            $prodiIds = DB::table('t_user_prodi')
                ->where('ID_USER', $user['id'] ?? 0)
                ->pluck('ID_PRODI')
                ->all();

            if (!empty($prodiIds)) {
                $kodeProdiList = \App\Models\TProdi::whereIn('id', $prodiIds)->pluck('KODE_PRODI')->all();
                // Muncul jika ajuan punya ID_PRODI/KODE_PRODI prodi TU, ATAU mahasiswa prodinya cocok
                // (agar judul yang belum punya ajuan / ID_PRODI kosong tetap terlihat)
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
            // FS sees all records
        } elseif (in_array($user['role'], ['Pembimbing', 'Penguji', 'KPPS'])) {
            $query->join('t_tim_sidang as ts', 'j.id', '=', 'ts.ID_JUDUL')
                  ->where('ts.ID_USER_PENILAI', $user['id']);
        } elseif ($user['role'] === 'Ketua Sidang') {
            // Ketua Sidang hanya melihat judul tempat ia tercatat sebagai
            // Ketua Sidang pada tim sidang — bukan seluruh progress S3.
            $query->whereExists(function ($sub) use ($user) {
                $sub->selectRaw('1')
                    ->from('t_tim_sidang as tk')
                    ->whereColumn('tk.ID_JUDUL', 'j.id')
                    ->where('tk.ID_USER_PENILAI', $user['id'] ?? 0)
                    ->whereRaw("UPPER(tk.STATUS_TIM_SIDANG) LIKE '%KETUA SIDANG%'");
            });
        }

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

        $statusFilters = [];
        foreach (array_column($stages, 'key') as $col) {
            if ($val = $request->get($col)) {
                $statusFilters[$col] = $val;
            }
        }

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
            $tableHtml = view('sidang.s3._table', compact('tracking', 'strata', 'aturan', 'isPer43', 'stages'))->render();
            return response()->json(['html' => $tableHtml]);
        }

        $mahasiswaList = collect();
        if (in_array($user['role'], ['TU Prodi', 'FS'])) {
            $mhsQuery = \App\Models\TUser::where('JENIS_USER', 'Mahasiswa')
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
                    $kodeProdiList = \App\Models\TProdi::whereIn('id', $prodiIds)->pluck('KODE_PRODI');
                    $mhsQuery->whereIn('KODE_PRODI', $kodeProdiList);
                } else {
                    $mhsQuery->where('KODE_PRODI', $user['kode_prodi']);
                }
            }
            $mahasiswaList = $mhsQuery->orderBy('NAMA_LENGKAP')->get(['id', 'NIP_NIM', 'NAMA_LENGKAP']);
        }

        return view('sidang.s3.index', compact('strata', 'aturan', 'isPer43', 'stages', 'tracking', 'juduls', 'activeJudulId', 'mahasiswaList'));
    }
    
    public function show($id)
    {
        $sidang = TAjuanSidang::with(['judul', 'user', 'timSidang', 'cekPersyaratan'])->find($id);
        
        if (!$sidang) {
            abort(404);
        }
        
        return view('sidang.s3-detail', compact('sidang'));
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
        $user = session('auth_user');
        
        // Get current judul from t_judul
        $judul = DB::table('t_judul')
            ->select('t_judul.ID as id_judul', 't_judul.JUDUL as Judul', 't_judul.ABSTRAK as ABSTRAK', 't_judul.OPSI as OPSI', 't_user.NAMA_LENGKAP as nama_mhs', 't_user.NIP_NIM as Nim')
            ->join('t_user', 't_judul.NIM', '=', 't_user.NIP_NIM')
            ->where('t_judul.ID', $idJudul)
            ->first();
        
        if (!$judul) {
            abort(404);
        }

        // Get judul history from t_judul_temp
        $history = DB::table('t_judul_temp')
            ->select('ID_JUDUL', 'JUDUL as judul_lama', 'JUDUL_BARU as judul_baru', 'OPSI as opsi', 'OPSI_BARU as opsi_baru', 'TAHAP_PERUBAHAN as tahap', 'ALASAN_PERUBAHAN as alasan', 'TGL_CREATE as tgl_create')
            ->where('ID_JUDUL', $idJudul)
            ->orderBy('ID', 'desc')
            ->get();

        // Get tahap options based on S3 aturan
        $tahapOptions = S3Tahapan::isPer43ForJudul((int) $idJudul)
            ? S3Tahapan::PER_43_TAHAPAN
            : S3Tahapan::ATURAN_LAMA_TAHAPAN;

        return view('sidang.ubah-judul', compact('judul', 'history', 'tahapOptions', 'idJudul'));
    }

    public function storeUbahJudul(Request $request, $idJudul)
    {
        $request->validate([
            'judul_baru' => 'required|string',
            'abstrak' => 'required|string|max:1000',
            'opsi_baru' => 'nullable|string|max:250',
            'tahap' => ['required', Rule::in(S3Tahapan::allTahapan())],
            'alasan' => 'required|string',
        ]);

        $user = session('auth_user');

        $judulRow = DB::table('t_judul')->where('id', $idJudul)->first();
        $nim = $judulRow->NIM ?? null;
        $opsiLama = $request->input('opsi_lama', $judulRow->OPSI ?? null);

        // Insert into t_judul_temp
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

        // Update judul & abstrak in t_judul
        DB::table('t_judul')
            ->where('id', $idJudul)
            ->update([
                'Judul' => $request->judul_baru,
                'ABSTRAK' => $request->abstrak,
                'OPSI' => $request->input('opsi_baru'),
                'tgl_update' => now(),
            ]);

        // Update judul in t_ajuan_sidang
        DB::table('t_ajuan_sidang')
            ->where('id_judul', $idJudul)
            ->update(['Judul' => $request->judul_baru, 'tgl_update' => now()]);

        // Update judul in t_penilaian
        DB::table('t_penilaian')
            ->where('id_judul', $idJudul)
            ->update(['judul' => $request->judul_baru, 'tgl_update' => now()]);

        return redirect()->route('sidang.s3.ubah-judul', $idJudul)->with('success', 'Judul berhasil diubah');
    }

    public function storeJudul(Request $request)
    {
        $user = session('auth_user');

        $request->validate([
            'id_user_mhs' => 'required|exists:t_user,id',
            'judul' => 'required|string|max:500',
            'abstrak' => 'required|string|max:1000',
            'aturan' => 'nullable|in:lama,per43',
        ]);

        $mhs = \App\Models\TUser::find($request->id_user_mhs);
        if (!$mhs) {
            return redirect()->back()->with('error', 'Mahasiswa tidak ditemukan.');
        }

        $isPer43 = $request->input('aturan') === 'per43';
        $initialTahapan = S3Tahapan::initialTahapan($isPer43);

        // Cegah pendaftaran lintas aturan: jika mahasiswa sudah terdaftar di Aturan Lama,
        // tidak boleh dibuat di PER 43 2026 (dan sebaliknya).
        $oppositeTahapans = $isPer43 ? S3Tahapan::ATURAN_LAMA_TAHAPAN : S3Tahapan::PER_43_TAHAPAN;
        $hasOppositeAjuan = DB::table('t_ajuan_sidang')
            ->where(function ($q) use ($mhs) {
                $q->where('ID_USER', $mhs->id)
                  ->orWhere('NIM', $mhs->NIP_NIM);
            })
            ->whereIn('TAHAPAN_SIDANG', $oppositeTahapans)
            ->exists();

        if ($hasOppositeAjuan) {
            $registeredLabel = $isPer43 ? 'Aturan Lama' : 'PER 43 2026';
            $targetLabel = $isPer43 ? 'PER 43 2026' : 'Aturan Lama';
            return redirect()->back()->with('error', "Mahasiswa dengan NIM {$mhs->NIP_NIM} sudah terdaftar pada {$registeredLabel} dan tidak dapat didaftarkan di {$targetLabel}.");
        }

        $kodeProdiMhs = \App\Services\MasterExcelService::normalizeKodeProdiByStrata($mhs->KODE_PRODI, $mhs->STRATA ?: 'S3');
        $prodi = \App\Models\TProdi::where('KODE_PRODI', $kodeProdiMhs)->first();
        if (!$prodi) {
            return redirect()->back()->with('error', 'Prodi mahasiswa tidak ditemukan. Periksa data prodi mahasiswa.');
        }

        $existingJudul = DB::table('t_judul')
            ->where(function ($q) use ($mhs) {
                $q->where('NIM', $mhs->NIP_NIM)
                  ->orWhere('ID_USER_MHS', $mhs->id);
            })
            ->first();

        // Judul sudah ada + ajuan tahap I ada → tolak
        // Judul sudah ada tapi ajuan hilang → lengkapi ajuan (auto-ajukan karena dibuat dari TU Prodi)
        if ($existingJudul) {
            $judulId = $existingJudul->id ?? $existingJudul->ID;
            $judulIsPer43 = S3Tahapan::isPer43ForJudul((int) $judulId, $mhs->THN_ANGKATAN);
            if ($judulIsPer43 !== $isPer43) {
                $registeredLabel = $judulIsPer43 ? 'PER 43 2026' : 'Aturan Lama';
                $targetLabel = $isPer43 ? 'PER 43 2026' : 'Aturan Lama';
                return redirect()->back()->with('error', "Mahasiswa dengan NIM {$mhs->NIP_NIM} sudah terdaftar pada {$registeredLabel} dan tidak dapat didaftarkan di {$targetLabel}.");
            }

            $hasAjuanAwal = DB::table('t_ajuan_sidang')
                ->where('ID_JUDUL', $judulId)
                ->whereIn('TAHAPAN_SIDANG', [$initialTahapan, 'tahap I', 'Ujian Konfirmasi'])
                ->exists();

            if ($hasAjuanAwal) {
                return redirect()->back()->with('error', 'Mahasiswa dengan NIM ' . $mhs->NIP_NIM . ' sudah memiliki judul.');
            }

            $this->insertAjuanTahap1FromTuProdi($judulId, $existingJudul->JUDUL ?? $request->judul, $mhs, $prodi, $user, $initialTahapan);

            return redirect()->back()->with('success', 'Judul sudah ada; pengajuan ' . S3Tahapan::label($initialTahapan) . ' dilengkapi dan langsung Diproses di TU Prodi.');
        }

        try {
            DB::transaction(function () use ($request, $mhs, $prodi, $user, $initialTahapan) {
                $judulId = DB::table('t_judul')->insertGetId([
                    'JUDUL' => $request->judul,
                    'ABSTRAK' => $request->abstrak ?? null,
                    'ID_USER_MHS' => $request->id_user_mhs,
                    'NIM' => $mhs->NIP_NIM,
                    'THN_CREATE' => date('Y'),
                    'TGL_CREATE' => now(),
                    'TGL_UPDATE' => now(),
                ]);

                $this->insertAjuanTahap1FromTuProdi($judulId, $request->judul, $mhs, $prodi, $user, $initialTahapan);
            });
        } catch (\Throwable $e) {
            \Log::error('storeJudul S3 gagal', ['error' => $e->getMessage(), 'mhs' => $mhs->id]);
            return redirect()->back()->with('error', 'Gagal menambah judul: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Judul berhasil ditambahkan dan langsung Diproses di TU Prodi.');
    }

    /**
     * Insert ajuan awal saat judul dibuat oleh TU Prodi/FS.
     * STATUS_AJUKAN_MHS = 'y' agar status langsung "Diproses di TU Prodi"
     * (beda dengan mahasiswa yang harus ajukan dulu).
     */
    private function insertAjuanTahap1FromTuProdi($judulId, string $judul, $mhs, $prodi, array $user, string $initialTahapan = 'tahap I'): void
    {
        DB::table('t_ajuan_sidang')->insert([
            'ID_USER' => $mhs->id,
            'NIM' => $mhs->NIP_NIM,
            'NAMA_MHS' => $mhs->NAMA_LENGKAP,
            'ANGKATAN' => $mhs->THN_ANGKATAN ?? date('Y'),
            'ID_JUDUL' => $judulId,
            'JUDUL' => $judul,
            'TAHAPAN_SIDANG' => $initialTahapan,
            'STRATA' => $mhs->STRATA ?: 'S3',
            'TGL_SIDANG' => null,
            'WAKTU_SIDANG' => null,
            'RUANG_SIDANG' => null,
            'STATUS_LULUS' => null,
            'STATUS_AJUKAN_MHS' => 'y',
            'STATUS_AJUKAN_PRODI' => 't',
            'TGL_CREATE' => now(),
            'TGL_UPDATE' => now(),
            'ID_USER_CREATE' => $user['id'],
            'NAMA_USER_CREATE' => $user['nama_lengkap'] ?? '-',
            'THN_CREATE' => date('Y'),
            'ID_PRODI' => $prodi->id,
            'KODE_PRODI' => $prodi->KODE_PRODI,
            'NAMA_PRODI' => $mhs->NAMA_PRODI ?? '-',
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

        $context = app(\App\Services\Tahap\TahapContextService::class)->build($tahapan, $idJudul, $user, 'S3');

        return request()->ajax()
            ? view($context['viewName'], $context['viewData'])->render()
            : view($context['viewName'], $context['viewData']);
    }
}
