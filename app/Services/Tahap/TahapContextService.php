<?php

namespace App\Services\Tahap;

use App\Models\TAjuanSidang;
use App\Models\TJudul;
use App\Models\TPointPenilaian;
use App\Models\TProdi;
use App\Models\TUser;
use App\Services\KelengkapanNilaiSidang;
use App\Services\MasterExcelService;
use App\Support\TahapanHelper;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TahapContextService
{
    public function resolveStrataService(string $strata): BaseStrataTahapService
    {
        return match (strtoupper(trim($strata))) {
            'S1' => new S1TahapService(),
            'S2' => new S2TahapService(),
            default => new S3TahapService(),
        };
    }

    public function build(string $tahapan, int $idJudul, array $user, ?string $forcedStrata = null): array
    {
        $allAjuan = TAjuanSidang::where('id_judul', $idJudul)
            ->where('tahapan_sidang', $tahapan)
            ->orderBy('id')
            ->get();

        $ajuan = $allAjuan->last();

        $allAjuanJson = $allAjuan->map(function ($a) {
            return [
                'id' => $a->id,
                'tgl_sidang' => $a->tgl_sidang,
                'waktu_sidang' => $a->waktu_sidang,
                'ruang_sidang' => $a->ruang_sidang,
                'tgl_surat_undangan' => $a->tgl_undangan,
                'no_surat_undangan' => $a->NO_UNDANGAN,
                'tgl_surat_penelaah' => $a->tgl_penelaah,
                'no_surat_penelaah' => $a->no_surat_penelaah,
                'tgl_pemanggilan_penilai' => $a->tgl_pemanggilan_penilai,
                'tgl_hasil_penelahan' => $a->TGL_HASIL_PENELAHAN,
                'email_surat' => $a->email_surat,
                'no_sk_kelulusan' => $a->SK_LULUS,
                'semester' => $a->SEMESTER ?? '',
                'thn_akademik' => $a->THN_AKADEMIK ?? '',
            ];
        })->values();

        $judul = TJudul::with('user')->find($idJudul);
        $mahasiswaProdi = $judul?->user?->KODE_PRODI;

        $strataView = $forcedStrata && in_array(strtoupper($forcedStrata), ['S1', 'S2', 'S3'], true)
            ? strtoupper($forcedStrata)
            : TahapanHelper::detectStrata($ajuan, $judul, session('auth_user.strata'), $tahapan);

        $service = $this->resolveStrataService($strataView);

        $kodeProdi = null;
        $prodiId = null;
        $prodi = null;
        foreach (array_filter([$mahasiswaProdi, $ajuan->kode_prodi ?? null, session('auth_user.kode_prodi')]) as $kandidat) {
            $kandidatNormalized = MasterExcelService::normalizeKodeProdiByStrata($kandidat, $strataView);
            $prodi = TProdi::where('kode_prodi', $kandidatNormalized)->first();
            if ($prodi) {
                $kodeProdi = $kandidatNormalized;
                $prodiId = $prodi->id;
                break;
            }
        }

        $timSidang = $service->timSidang($idJudul, $tahapan);
        [$cekPersyaratan, $persyaratan] = $service->persyaratan($idJudul, $tahapan, $prodiId, $ajuan);

        $isKetuaSidangTim = ($user['role'] ?? '') === 'Ketua Sidang';
        $penilaian = $service->penilaian($idJudul, $tahapan, $ajuan, $user, $isKetuaSidangTim);

        $pointProdi = $kodeProdi ?: $mahasiswaProdi;
        $pointQuery = TPointPenilaian::where('tahapan_sidang', $tahapan)
            ->where('status_aktif', 'AKTIF');
        if ($pointProdi) {
            $pointQuery->where('KODE_PRODI', $pointProdi);
        }
        $allPointPenilaian = $pointQuery->get();

        $pointPenilaian = $allPointPenilaian
            ->pluck('NO_FORM')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->map(fn ($noForm) => (object) ['no_form' => $noForm]);

        $users = collect();
        $skList = collect();

        if (in_array($user['role'] ?? '', ['TU Prodi', 'Admin', 'FS'], true)) {
            $users = TUser::query()
                ->leftJoin('t_user_role', 't_user.ID', '=', 't_user_role.ID_USER')
                ->where('t_user.STATUS_AKTIF', 'AKTIF')
                ->where(function ($q) {
                    $q->where('t_user.STATUS_PEGAWAI', 'Dosen')
                      ->orWhereIn('t_user_role.ROLE', ['Pembimbing', 'Penguji']);
                })
                ->select('t_user.ID', 't_user.NAMA_LENGKAP', 't_user.NIP_NIM')
                ->distinct()
                ->orderBy('t_user.NAMA_LENGKAP')
                ->get();

            $skList = DB::table('t_sk')
                ->where('id_judul', $idJudul)
                ->where('tahapan_sidang', $tahapan)
                ->orderBy('id', 'desc')
                ->get();
        }

        $isKetuaPembimbing = false;
        if (($user['role'] ?? '') === 'Pembimbing') {
            $ketuaPembimbing = $timSidang->first(function ($item) use ($user) {
                return str_contains($item->status_tim_sidang ?? '', 'Pembimbing')
                    && $item->id_user_penilai == $user['id'];
            });
            $isKetuaPembimbing = $ketuaPembimbing !== null;
        }

        $kelengkapanNilai = KelengkapanNilaiSidang::cek($idJudul, $tahapan, $kodeProdi);
        $kppsGate = $service->kppsGate($idJudul, $tahapan, $mahasiswaProdi);
        $showKppsTab = $service->showKppsTab();

        $isStaffRole = in_array($user['role'] ?? '', ['Admin', 'TU Prodi', 'FS', 'Pembimbing', 'Penguji', 'Ketua Sidang'], true);
        $viewName = $service->viewName($isStaffRole);

        // Derived UI & role flags (shared cleanly with s1/s2/s3 Blade views & _shared partials)
        $role = $user['role'] ?? '';
        $isTahap1 = strtolower($tahapan) === 'tahap i';
        $judulHeader = $judul;
        $userHeader = $judulHeader?->user;
        $nama = $ajuan->nama_mhs ?? $userHeader?->NAMA_LENGKAP ?? ($user['nama_lengkap'] ?? '');
        $nim = $ajuan->Nim ?? $userHeader?->NIP_NIM ?? ($user['nip_nim'] ?? '');
        $judulText = $ajuan->Judul ?? $judulHeader?->Judul ?? '';
        $abstrakText = $judulHeader?->ABSTRAK ?? '';

        $isTuProdiAtauAdmin = in_array($role, ['TU Prodi', 'Admin'], true);
        $isKetuaSidangTim = $isKetuaSidangTim || ($role === 'Ketua Sidang');
        $canManageKelulusan = $isKetuaSidangTim;
        $pesanKelengkapanNilai = \App\Services\KelengkapanNilaiSidang::pesan($kelengkapanNilai);
        $isDataTerkunci = $penilaian->count() > 0 && $penilaian->where('NILAI_TERKUNCI', 1)->count() > 0;
        $isNilaiTerkunci = \App\Services\PenilaianSelesai::terkunci($ajuan, $penilaian);
        $isNilaiTerkunciUi = $isNilaiTerkunci && !$isTuProdiAtauAdmin;
        $penilaianSelesai = \App\Services\PenilaianSelesai::cek($ajuan, $penilaian);
        $isGateLockNilai = ($role === 'TU Prodi' || $isKetuaSidangTim) && !$isTahap1;

        $isKppsGateBlocking = $strataView === 'S3'
            && !empty($kppsGate['blocked'])
            && in_array($role, ['Pembimbing', 'Penguji'], true);
        $pesanKppsGate = \App\Services\KppsApproveGate::pesan($kppsGate);

        $isS2PenilaianBlocked = false;
        $isFsViewOnlyS2 = in_array($strataView, ['S1', 'S2'], true) && $role === 'FS';
        $isS2ScoreReadOnly = $strataView === 'S2' && $isFsViewOnlyS2;
        $canEditS2Status = !$isS2PenilaianBlocked && (($isKetuaSidangTim && !$isNilaiTerkunci) || ($isTuProdiAtauAdmin && $isNilaiTerkunci));
        $statusKelulusanS2 = $ajuan->STATUS_LULUS ?? '';
        if ($strataView === 'S2' && !$isNilaiTerkunci) {
            $statusKelulusanS2 = $penilaian->first(fn ($nilai) => !empty($nilai->STATUS_LULUS))?->STATUS_LULUS ?? '';
        }

        $kodeProdi = $ajuan->KODE_PRODI ?? $ajuan->kode_prodi ?? $kodeProdi ?? $mahasiswaProdi ?? ($judulHeader?->user?->KODE_PRODI ?? null);
        $nilaiMode = \App\Services\NilaiSidang::mode($kodeProdi);
        $isProdi123 = $nilaiMode === \App\Services\NilaiSidang::MODE_HURUF;
        $isProdi124 = $nilaiMode === \App\Services\NilaiSidang::MODE_100;
        $isProdi121 = $nilaiMode === \App\Services\NilaiSidang::MODE_121 && $strataView === 'S1' && in_array(strtoupper(trim($tahapan)), ['TA I', 'TA II'], true);
        $isProdi226 = $nilaiMode === \App\Services\NilaiSidang::MODE_121 && $strataView === 'S2';
        $isProdi125 = trim((string) $kodeProdi) === '125';
        $isProdi125S1 = $isProdi125 && $strataView === 'S1';
        $ajuanIp = $ajuan->IP ?? $ajuan->ip ?? '';
        $ajuanNilaiHuruf = strtoupper(trim((string) ($ajuan->NILAI_HURUF ?? $ajuan->nilai_huruf ?? '')));
        $ajuanNilaiHuruf2 = strtoupper(trim((string) ($ajuan->NILAI_HURUF2 ?? $ajuan->nilai_huruf2 ?? '')));
        $nilaiHurufOptions = $isProdi125S1 ? ['A', 'AB'] : ['A', 'AB', 'B', 'BC', 'C', 'CD', 'D'];
        $showKeterangan = !$isProdi123 && !$isProdi124;
        $showBobot = $isProdi124;

        $jadwalReadonlyRoles = ['Pembimbing', 'Penguji', 'Ketua Sidang'];
        if ($isFsViewOnlyS2) {
            $jadwalReadonlyRoles[] = 'FS';
        }

        // Khusus S3 PER 43 Ujian Konfirmasi: hitung default Status Kelulusan untuk Ketua Sidang
        // - Jika ada minimal 1 nilai < 3 (atau TIDAK LULUS) pada penilai manapun -> langsung 'tidak lulus'
        // - Jika seluruh penilai sudah mengisi semua parameter nilai dan semuanya >= 3 -> 'lulus'
        // - Selain itu (belum lengkap) -> '' (Pilih Status)
        $konfirmasiDefaultStatusLulus = '';
        if ($strataView === 'S3' && strtolower(trim($tahapan)) === 'ujian konfirmasi') {
            $penilaiTimIds = $timSidang->filter(function ($t) {
                $st = strtolower(trim((string) ($t->status_tim_sidang ?? $t->keterangan ?? '')));
                return $st !== 'ketua sidang' && (str_contains($st, 'pembimbing') || str_contains($st, 'penguji'));
            })->pluck('id')->all();

            if (!empty($penilaiTimIds)) {
                $allKonfRows = \App\Models\TPenilaian::where('ID_JUDUL', $idJudul)
                    ->where('TAHAPAN_SIDANG', $tahapan)
                    ->whereIn('ID_TIM_SIDANG', $penilaiTimIds)
                    ->get();

                $numVals = $allKonfRows->pluck('NILAI')->filter(fn ($v) => $v !== null && is_numeric($v))->map(fn ($v) => (float) $v);
                $hasTidakLulus = $allKonfRows->pluck('STATUS_LULUS')->contains(fn ($s) => strtoupper(trim((string) $s)) === 'TIDAK LULUS');

                if ($hasTidakLulus || $numVals->contains(fn ($v) => $v < 3)) {
                    $konfirmasiDefaultStatusLulus = 'tidak lulus';
                } else {
                    $requiredNumCount = $allPointPenilaian->filter(function ($p) {
                        $nf = strtolower(trim((string) ($p->NO_FORM ?? $p->no_form ?? '')));
                        $sc = strtolower(trim((string) ($p->STATUS_CATATAN ?? $p->status_catatan ?? '')));
                        return !str_contains($nf, '301.2') && $sc !== 'y';
                    })->count();

                    $byTim = $allKonfRows->groupBy('ID_TIM_SIDANG');
                    $allTimComplete = collect($penilaiTimIds)->every(function ($tid) use ($byTim, $requiredNumCount) {
                        $rows = $byTim->get($tid, collect());
                        $filledNums = $rows->pluck('NILAI')->filter(fn ($v) => $v !== null && is_numeric($v))->count();
                        return $requiredNumCount > 0 ? ($filledNums >= $requiredNumCount) : $filledNums > 0;
                    });

                    if ($allTimComplete && $numVals->isNotEmpty() && $numVals->every(fn ($v) => $v >= 3)) {
                        $konfirmasiDefaultStatusLulus = 'lulus';
                    }
                }
            }
        }

        $viewData = compact(
            'ajuan',
            'allAjuan',
            'allAjuanJson',
            'timSidang',
            'persyaratan',
            'cekPersyaratan',
            'penilaian',
            'tahapan',
            'idJudul',
            'judul',
            'pointPenilaian',
            'allPointPenilaian',
            'isKetuaPembimbing',
            'isKetuaSidangTim',
            'users',
            'skList',
            'kelengkapanNilai',
            'kppsGate',
            'strataView',
            'showKppsTab',
            'prodi',
            'kodeProdi',
            'mahasiswaProdi',
            'isTahap1',
            'judulHeader',
            'userHeader',
            'nama',
            'nim',
            'judulText',
            'abstrakText',
            'isTuProdiAtauAdmin',
            'canManageKelulusan',
            'pesanKelengkapanNilai',
            'isDataTerkunci',
            'isNilaiTerkunci',
            'isNilaiTerkunciUi',
            'penilaianSelesai',
            'isGateLockNilai',
            'isKppsGateBlocking',
            'pesanKppsGate',
            'isS2PenilaianBlocked',
            'isFsViewOnlyS2',
            'isS2ScoreReadOnly',
            'canEditS2Status',
            'statusKelulusanS2',
            'nilaiMode',
            'isProdi123',
            'isProdi124',
            'isProdi121',
            'isProdi226',
            'isProdi125',
            'isProdi125S1',
            'ajuanIp',
            'ajuanNilaiHuruf',
            'ajuanNilaiHuruf2',
            'nilaiHurufOptions',
            'showKeterangan',
            'showBobot',
            'jadwalReadonlyRoles',
            'konfirmasiDefaultStatusLulus'
        );

        return [
            'viewName' => $viewName,
            'viewData' => $viewData,
        ];
    }
}
