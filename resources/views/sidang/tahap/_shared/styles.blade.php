@php
if (!function_exists('getTahapLabel')) { function getTahapLabel($tahapan) {
    return \App\Support\S3Tahapan::label($tahapan);
}

}
if (!function_exists('getStatusColor')) { function getStatusColor($status) {
    $s = strtolower($status ?? '');
    switch($s) {
        case 'belum diajukan':
            return 'secondary';
        case 'diproses di tu prodi':
        case 'dalam proses':
            return 'warning';
        case 'diproses di fakultas':
            return 'orange';
        case 'menunggu pelaksanaan sidang':
        case 'menunggu approve kpps':
            return 'purple';
        case 'terjadwal':
            return 'primary';
        case 'lulus':
        case 'lulus sidang magister':
            return 'success';
        case 'tidak lulus':
        case 'tidak lulus sidang magister':
            return 'danger';
        case 'mengulangi sidang magister':
            return 'warning';
        case 'diajukan':
        case 'diajukan ke fs':
            return 'info';
        case 'rejected':
        case 'ditolak':
            return 'danger';
        default:
            return 'secondary';
    }
}

}
if (!function_exists('getAjuanDisplayStatus')) { function getAjuanDisplayStatus($ajuan) {
    if (!$ajuan) return 'Belum diajukan';
    if (strtoupper((string) ($ajuan->STRATA ?? '')) === 'S2') {
        $status = strtolower(trim((string) ($ajuan->STATUS_LULUS ?? '')));
        $labels = [
            'lulus sidang magister' => 'LULUS Sidang Magister',
            'tidak lulus sidang magister' => 'TIDAK LULUS Sidang Magister',
            'mengulangi sidang magister' => 'Mengulangi Sidang Magister',
        ];
        if (strtolower((string) ($ajuan->NILAI_TERKUNCI ?? '')) === 'y' && isset($labels[$status])) return $labels[$status];
        if (($ajuan->STATUS_AJUKAN_MHS ?? 't') !== 'y') return 'Belum Diajukan';
        return ($ajuan->STATUS_AJUKAN_PRODI ?? 't') === 'y' ? 'Terjadwal' : 'Diproses di TU Prodi';
    }
    $sl = $ajuan->status_lulus ?? $ajuan->STATUS_LULUS ?? null;
    if (!empty($sl) && strtolower($sl) !== 'diajukan') {
        $slMap = [
            'lulus sidang magister' => 'LULUS Sidang Magister',
            'tidak lulus sidang magister' => 'TIDAK LULUS Sidang Magister',
            'mengulangi sidang magister' => 'Mengulangi Sidang Magister',
        ];
        return $slMap[strtolower($sl)] ?? ucfirst($sl);
    }
    $mhs = $ajuan->status_ajukan_mhs ?? $ajuan->STATUS_AJUKAN_MHS ?? 't';
    if (empty($mhs) || $mhs === 't') return 'Belum diajukan';
    $prodi = $ajuan->status_ajukan_prodi ?? $ajuan->STATUS_AJUKAN_PRODI ?? 't';
    if ($prodi === 't') return 'Belum diajukan';

    $ajuanId = $ajuan->id ?? null;
    $strata = strtoupper($ajuan->STRATA ?? $ajuan->strata ?? 'S3');

    // S2: setelah TU Prodi approve (status_ajukan_prodi='y') langsung = Terjadwal
    if ($strata === 'S2') {
        if ($prodi === 'y') return 'Terjadwal';
        return 'Diproses di TU Prodi';
    }

    // S1: tidak memakai KPPS
    if ($strata !== 'S3') {
        if ($ajuanId) {
            $rejected = \Illuminate\Support\Facades\DB::table('t_app_ajuan_sidang')
                ->where('ID_AJUAN_SIDANG', $ajuanId)
                ->where('STATUS_APPROVE', 'f')
                ->exists();
            if ($rejected) return 'Rejected';
        }
        if ($ajuan->tgl_sidang ?? $ajuan->TGL_SIDANG ?? null) return 'Terjadwal';
        return 'Diproses di Fakultas';
    }

    $kpps = $ajuan->status_ajukan_kpps ?? $ajuan->STATUS_AJUKAN_KPPS ?? 't';
    if (($kpps ?? null) === 'y') {
        $approved = $ajuanId ? \Illuminate\Support\Facades\DB::table('t_app_ajuan_sidang as app')
            ->where('app.ID_AJUAN_SIDANG', $ajuanId)
            ->whereIn('app.STATUS_APPROVE', ['t', 'y'])
            ->whereExists(function ($q) {
                $q->selectRaw('1')->from('t_kpps as kk')->whereColumn('kk.ID_USER', 'app.ID_USER')->where('kk.STATUS_AKTIF', 'AKTIF');
            })
            ->distinct()
            ->count('app.ID_USER') : 0;
        $totalKpps = $ajuanId ? \Illuminate\Support\Facades\DB::table('t_kpps as k')
            ->join('t_ajuan_sidang as x3', 'x3.KODE_PRODI', '=', 'k.KODE_PRODI')
            ->where('x3.id', $ajuanId)
            ->where('k.STATUS_AKTIF', 'AKTIF')
            ->distinct()
            ->count('k.ID_USER') : 0;
        if ($totalKpps > 0 && $approved >= $totalKpps) return 'Terjadwal';
        return 'Menunggu Approve KPPS';
    }
    if ($ajuanId) {
        $rejected = \Illuminate\Support\Facades\DB::table('t_app_ajuan_sidang')
            ->where('ID_AJUAN_SIDANG', $ajuanId)
            ->where('STATUS_APPROVE', 'f')
            ->exists();
        if ($rejected) return 'Rejected';
    }
    if ($prodi === 'y' && (empty($kpps) || $kpps === 't')) return 'Diproses di Fakultas';
    return 'Menunggu Approve KPPS';
}
}
@endphp
<div class="card-body tahap-container">
    <style>
        .tahap-container {
            color: #1e293b;
        }

        /* Select2 full-width (mis. dropdown Nama di form Tim) */
        .tahap-container .form-group .select2-container {
            width: 100% !important;
        }
        .tahap-container .select2-container .select2-selection--single {
            height: calc(1.8125rem + 2px);
            display: flex;
            align-items: center;
        }
        .tahap-container .select2-container--bootstrap .select2-selection--single .select2-selection__rendered {
            flex: 1;
            line-height: 1.5;
            padding-left: 12px;
        }
        .tahap-container .select2-container--bootstrap .select2-selection--single .select2-selection__arrow {
            height: calc(1.8125rem + 2px);
        }

        .tahap-container .text-muted {
            color: #64748b;
        }

        .tahap-container .nilai-spin {
            position: relative;
            margin: 0 auto;
        }
        .tahap-container .nilai-spin .nilai-input {
            width: 100% !important;
            padding-right: 22px;
        }
        .tahap-container .nilai-spin-btns {
            position: absolute;
            top: 2px;
            right: 2px;
            bottom: 2px;
            width: 18px;
            display: flex;
            flex-direction: column;
        }
        .tahap-container .nilai-spin-btns button {
            flex: 1;
            padding: 0;
            border: 0;
            background: transparent;
            color: #64748b;
            font-size: 11px;
            line-height: 1;
            cursor: pointer;
        }
        .tahap-container .nilai-spin-btns button:hover {
            color: #0066cc;
            background: rgba(0, 102, 204, 0.08);
        }
        .tahap-container .nilai-spin .nilai-input:disabled + .nilai-spin-btns {
            display: none;
        }
        html.dark-mode .tahap-container .nilai-spin-btns button {
            color: #cbd5e1;
        }
        
        /* Light mode global overrides */
        html:not(.dark-mode) .tahap-container table thead th,
        html:not(.dark-mode) .tahap-container table thead th span {
            color: #1e293b !important;
        }
        html:not(.dark-mode) .tahap-container table thead {
            background-color: #f8fafc !important;
        }
        html:not(.dark-mode) .tahap-container .text-danger,
        html:not(.dark-mode) .tahap-container .text-primary {
            color: #1e293b !important;
            text-decoration-color: transparent !important;
        }
        html:not(.dark-mode) .tahap-container .jadwal-date-link.text-primary {
            color: #0066cc !important;
        }
        html:not(.dark-mode) .tahap-container .jadwal-date-link.text-primary:hover {
            color: #004499 !important;
        }
        html:not(.dark-mode) .tahap-container table tbody td span {
            color: #1e293b !important;
            text-decoration-color: transparent !important;
        }

        /* Tabs styling */
        html:not(.dark-mode) .tahap-container .nav-link.active,
        html:not(.dark-mode) .tahap-container .nav-item.active .nav-link {
            color: #0066cc !important;
            text-decoration: underline !important;
        }
        html.dark-mode .tahap-container .nav-link.active,
        html.dark-mode .tahap-container .nav-item.active .nav-link {
            color: #4da6ff !important;
            text-decoration: underline !important;
        }

        /* Dark mode global overrides */
        html.dark-mode .tahap-container,
        html.dark-mode .tahap-container .text-muted,
        html.dark-mode .tahap-container .text-primary,
        html.dark-mode .tahap-container .text-danger,
        html.dark-mode .tahap-container table th,
        html.dark-mode .tahap-container table td {
            color: #ffffff !important;
        }
        html.dark-mode .tahap-container table tbody tr {
            background-color: #1e293b !important;
        }
        html.dark-mode .tahap-container table tbody tr:nth-of-type(even) {
            background-color: #334155 !important;
        }
        html.dark-mode .tahap-container table thead,
        html.dark-mode .tahap-container table thead th {
            background-color: #0f172a !important;
            color: #ffffff !important;
        }

        /* Override di atas menetralkan .text-danger menjadi warna teks biasa.
           Warning upload perlu selalu merah & terbaca, jadi pakai kelas khusus
           yang menang dari override tersebut. */
        .tahap-container .warning-file-upload {
            display: flex;
            align-items: center;
            gap: 10px;
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 4px solid #dc2626;
            border-radius: 4px;
            padding: 10px 12px;
            font-size: 13px;
            line-height: 1.5;
            color: #991b1b;
        }
        html:not(.dark-mode) .tahap-container .warning-file-upload,
        html.dark-mode .tahap-container .warning-file-upload {
            color: #991b1b;
        }
        .tahap-container .warning-file-upload .warning-file-upload-icon {
            flex-shrink: 0;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background-color: #dc2626;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        html:not(.dark-mode) .tahap-container .warning-file-upload .warning-file-upload-icon,
        html.dark-mode .tahap-container .warning-file-upload .warning-file-upload-icon {
            color: #ffffff;
        }
        html.dark-mode .tahap-container .warning-file-upload {
            background-color: #450a0a;
            border-color: #7f1d1d;
            border-left-color: #ef4444;
            color: #fecaca;
        }
    </style>
<style>
#penilaianTableBody tr.penilaian-data-row { display: none; }
#penilaianReportBody tr.penilaian-data-row { display: none; }
.locked-overlay { position: relative; }
.locked-overlay input:disabled { opacity: 0.7; background-color: #e9ecef !important; cursor: not-allowed; }

.lock-nilai-wrap { display: inline-flex; cursor: not-allowed; }
.lock-nilai-wrap.is-ready { cursor: default; }
.lock-nilai-wrap .btn[disabled] { cursor: not-allowed; opacity: 0.65; }

.tooltip.lock-nilai-tooltip { max-width: 340px; }
.tooltip.lock-nilai-tooltip .tooltip-inner {
    max-width: 340px;
    white-space: normal;
    word-break: break-word;
    overflow-wrap: anywhere;
    text-align: left;
    line-height: 1.4;
    font-size: 12px;
}
</style>
