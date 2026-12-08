<?php

namespace App\Http\Controllers;

use App\Models\TAjuanSidang;
use App\Models\Notification;
use App\Models\TProdi;
use App\Models\TUser;
use App\Models\TUserRole;
use App\Support\S3Tahapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $s3All = S3Tahapan::allTahapan();
        $seminarTahapans = array_merge(S3Tahapan::SK_TAHAPAN, S3Tahapan::PENELITIAN_TAHAPAN);

        $userStats = DB::table('t_user')->selectRaw("
            SUM(CASE WHEN JENIS_USER = 'Mahasiswa' THEN 1 ELSE 0 END) as totalMahasiswa,
            SUM(CASE WHEN JENIS_USER = 'Penguji' THEN 1 ELSE 0 END) as totalPenguji,
            SUM(CASE WHEN JENIS_USER = 'Mahasiswa' AND STATUS_AKTIF = 'AKTIF' THEN 1 ELSE 0 END) as mahasiswaAktif
        ")->first();

        $totalMahasiswa = (int) ($userStats->totalMahasiswa ?? 0);
        $totalPenguji   = (int) ($userStats->totalPenguji ?? 0);
        $mahasiswaAktif = (int) ($userStats->mahasiswaAktif ?? 0);

        $inList = fn (array $arr) => implode(',', array_map(fn ($v) => "'" . addslashes($v) . "'", $arr));
        $s3AllSql = $inList($s3All);
        $seminarSql = $inList($seminarTahapans);
        $proposalSql = $inList(['tahap II', 'Ujian Konfirmasi']);
        $akhirSql = $inList(['tahap IV', 'Sidang Doktor']);

        $ajuanStats = DB::table('t_ajuan_sidang')->selectRaw("
            SUM(CASE WHEN TAHAPAN_SIDANG IN ({$s3AllSql}) THEN 1 ELSE 0 END) as totalSidang,
            SUM(CASE WHEN TAHAPAN_SIDANG IN ({$seminarSql}) THEN 1 ELSE 0 END) as totalSeminar,
            SUM(CASE WHEN STATUS_LULUS IS NOT NULL THEN 1 ELSE 0 END) as sidangSelesai,
            SUM(CASE WHEN TAHAPAN_SIDANG IN ({$seminarSql}) AND STATUS_LULUS IS NULL AND STATUS_AJUKAN_PRODI = 'y' THEN 1 ELSE 0 END) as seminarBerjalan,
            SUM(CASE WHEN TAHAPAN_SIDANG = 'tahap I' THEN 1 ELSE 0 END) as t1_total,
            SUM(CASE WHEN TAHAPAN_SIDANG = 'tahap I' AND STATUS_LULUS IS NOT NULL THEN 1 ELSE 0 END) as t1_done,
            SUM(CASE WHEN TAHAPAN_SIDANG IN ({$proposalSql}) THEN 1 ELSE 0 END) as t2_total,
            SUM(CASE WHEN TAHAPAN_SIDANG IN ({$proposalSql}) AND STATUS_LULUS IS NOT NULL THEN 1 ELSE 0 END) as t2_done,
            SUM(CASE WHEN TAHAPAN_SIDANG IN ({$seminarSql}) THEN 1 ELSE 0 END) as t3_total,
            SUM(CASE WHEN TAHAPAN_SIDANG IN ({$seminarSql}) AND STATUS_LULUS IS NOT NULL THEN 1 ELSE 0 END) as t3_done,
            SUM(CASE WHEN TAHAPAN_SIDANG IN ({$akhirSql}) THEN 1 ELSE 0 END) as t4_total,
            SUM(CASE WHEN TAHAPAN_SIDANG IN ({$akhirSql}) AND STATUS_LULUS IS NOT NULL THEN 1 ELSE 0 END) as t4_done
        ")->first();

        $totalSidang     = (int) ($ajuanStats->totalSidang ?? 0);
        $totalSeminar    = (int) ($ajuanStats->totalSeminar ?? 0);
        $sidangSelesai   = (int) ($ajuanStats->sidangSelesai ?? 0);
        $seminarBerjalan = (int) ($ajuanStats->seminarBerjalan ?? 0);

        $progress = [
            ['label' => 'Ujian Kualifikasi',                  'total' => ((int) ($ajuanStats->t1_total ?? 0)) ?: 1, 'completed' => (int) ($ajuanStats->t1_done ?? 0)],
            ['label' => 'Ujian Proposal / Ujian Konfirmasi',  'total' => ((int) ($ajuanStats->t2_total ?? 0)) ?: 1, 'completed' => (int) ($ajuanStats->t2_done ?? 0)],
            ['label' => 'Tahap III (SK) / Penelitian',        'total' => ((int) ($ajuanStats->t3_total ?? 0)) ?: 1, 'completed' => (int) ($ajuanStats->t3_done ?? 0)],
            ['label' => 'Sidang Terbuka / Tertutup / Doktor', 'total' => ((int) ($ajuanStats->t4_total ?? 0)) ?: 1, 'completed' => (int) ($ajuanStats->t4_done ?? 0)],
        ];

        $notifications = Notification::orderBy('created_at', 'desc')->limit(5)->get();
        $recentActivities = $notifications->map(function ($n) {
            return [
                'user'     => $n->title,
                'activity' => $n->message ?? '',
                'time'     => $n->created_at->diffForHumans(),
            ];
        });

        $user = session('auth_user');
        $isTuProdi = ($user['role'] ?? '') === 'TU Prodi';
        $kodeProdi = $isTuProdi ? ($user['kode_prodi'] ?? 'none') : 'all';
        $currentYear = (int) now()->format('Y');

        $chartYears = [$currentYear - 2, $currentYear - 1, $currentYear];
        $chartQuery = DB::table('v_dashboard_s3')
            ->select('TAHUN')
            ->selectRaw('SUM(jum_tahap1) as tahap1')
            ->selectRaw('SUM(jum_tahap2) as tahap2')
            ->selectRaw('SUM(jum_tahap3) as tahap3')
            ->selectRaw('SUM(jum_tahap4) as tahap4')
            ->whereIn('TAHUN', $chartYears)
            ->groupBy('TAHUN')
            ->orderBy('TAHUN', 'asc');

        if ($isTuProdi) {
            $prodi = TProdi::where('KODE_PRODI', $user['kode_prodi'] ?? '')->first();
            if ($prodi) {
                $chartQuery->where('id_prodi', $prodi->id);
            }
        }

        $chartRows = $chartQuery->get();

        $chartYears = [];
        $chartTahapData = [
            'Ujian Kualifikasi' => [],
            'Ujian Proposal' => [],
            'Tahap III (SK)' => [],
            'Sidang Terbuka / Tertutup' => [],
        ];

        foreach ($chartRows as $row) {
            $chartYears[] = $row->TAHUN;
            $chartTahapData['Ujian Kualifikasi'][] = $row->tahap1;
            $chartTahapData['Ujian Proposal'][] = $row->tahap2;
            $chartTahapData['Tahap III (SK)'][] = $row->tahap3;
            $chartTahapData['Sidang Terbuka / Tertutup'][] = $row->tahap4;
        }

        return view('dashboard.index', compact(
            'totalMahasiswa', 'totalSidang', 'totalSeminar', 'totalPenguji',
            'mahasiswaAktif', 'sidangSelesai', 'seminarBerjalan',
            'progress', 'recentActivities',
            'chartYears', 'chartTahapData'
        ));
    }

    public function gantiRolePage()
    {
        return view('ganti-role');
    }

    public function gantiRole(Request $request)
    {
        $user = session('auth_user');
        $role = $request->input('role');

        if ($user && $role) {
            $hasRole = TUserRole::where('ID_USER', $user['id'])
                ->where('ROLE', $role)
                ->exists();

            if ($hasRole) {
                session(['auth_user.role' => $role]);
                session(['auth_user.default_role' => $role]);
                session()->flash('success', 'Role berhasil diganti menjadi ' . $role . '.');
            } else {
                session()->flash('error', 'Role tidak valid.');
            }
        }

        return redirect()->back();
    }
}
