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
@if(!request()->ajax())
<link rel="stylesheet" href="{{ asset('css/sidang-tahap.css') }}?v={{ @filemtime(public_path('css/sidang-tahap.css')) }}">
@endif