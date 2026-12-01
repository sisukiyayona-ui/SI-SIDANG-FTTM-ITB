<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Single source of truth for S3 tahapan definitions (Aturan Lama vs PER 43 2026)
 * and rule detection per mahasiswa/judul.
 */
class S3Tahapan
{
    public const ATURAN_LAMA_TAHAPAN = [
        'tahap I',
        'tahap II',
        'SK I',
        'SK II',
        'SK III',
        'SK IV',
        'tahap IV',
    ];

    public const PER_43_TAHAPAN = [
        'Ujian Konfirmasi',
        'Penelitian I',
        'Penelitian II',
        'Penelitian III',
        'Penelitian IV',
        'Sidang Doktor',
    ];

    public const PENELITIAN_TAHAPAN = [
        'Penelitian I',
        'Penelitian II',
        'Penelitian III',
        'Penelitian IV',
    ];

    public const SK_TAHAPAN = [
        'SK I',
        'SK II',
        'SK III',
        'SK IV',
    ];

    public const LABELS = [
        'tahap i'          => 'Ujian Kualifikasi',
        'tahap ii'         => 'Ujian Proposal',
        'tahap iii'        => 'Tahap III',
        'tahap iv'         => 'Sidang Terbuka / Tertutup',
        'sk i'             => 'SK I',
        'sk ii'            => 'SK II',
        'sk iii'           => 'SK III',
        'sk iv'            => 'SK IV',
        'ujian konfirmasi' => 'Ujian Konfirmasi',
        'penelitian i'     => 'Penelitian I',
        'penelitian ii'    => 'Penelitian II',
        'penelitian iii'   => 'Penelitian III',
        'penelitian iv'    => 'Penelitian IV',
        'sidang doktor'    => 'Sidang Doktor',
        'ta i'             => 'TA I',
        'ta ii'            => 'TA II',
        'tesis i'          => 'Tesis I',
        'tesis ii'         => 'Tesis II',
    ];

    /**
     * Stages config for tracking tables (Sidang S3 & Mahasiswa Dashboard).
     */
    public static function stages(bool $isPer43): array
    {
        if ($isPer43) {
            return [
                ['key' => 'bt1',   'tahapan' => 'Ujian Konfirmasi', 'label' => 'Ujian Konfirmasi'],
                ['key' => 'bt2p1', 'tahapan' => 'Penelitian I',     'label' => 'Penelitian I',   'group' => 'Tahap II'],
                ['key' => 'bt2p2', 'tahapan' => 'Penelitian II',    'label' => 'Penelitian II',  'group' => 'Tahap II'],
                ['key' => 'bt2p3', 'tahapan' => 'Penelitian III',   'label' => 'Penelitian III', 'group' => 'Tahap II'],
                ['key' => 'bt2p4', 'tahapan' => 'Penelitian IV',    'label' => 'Penelitian IV',  'group' => 'Tahap II'],
                ['key' => 'bt3',   'tahapan' => 'Sidang Doktor',    'label' => 'Sidang Doktor'],
            ];
        }

        return [
            ['key' => 'tahap1', 'tahapan' => 'tahap I',  'label' => 'Ujian Kualifikasi'],
            ['key' => 'tahap2', 'tahapan' => 'tahap II', 'label' => 'Ujian Proposal'],
            ['key' => 'sk1',    'tahapan' => 'SK I',     'label' => 'SK I',   'group' => 'Tahap III'],
            ['key' => 'sk2',    'tahapan' => 'SK II',    'label' => 'SK II',  'group' => 'Tahap III'],
            ['key' => 'sk3',    'tahapan' => 'SK III',   'label' => 'SK III', 'group' => 'Tahap III'],
            ['key' => 'sk4',    'tahapan' => 'SK IV',    'label' => 'SK IV',  'group' => 'Tahap III'],
            ['key' => 'tahap4', 'tahapan' => 'tahap IV', 'label' => 'Sidang Terbuka / Tertutup'],
        ];
    }

    public static function label(?string $tahapan): string
    {
        $raw = trim((string) $tahapan);
        if ($raw === '') {
            return '-';
        }
        return self::LABELS[strtolower($raw)] ?? $raw;
    }

    public static function initialTahapan(bool $isPer43): string
    {
        return $isPer43 ? 'Ujian Konfirmasi' : 'tahap I';
    }

    public static function allTahapan(): array
    {
        return array_merge(self::ATURAN_LAMA_TAHAPAN, self::PER_43_TAHAPAN);
    }

    /**
     * Determine whether a judul uses PER 43 2026.
     * Priority: existing ajuan tahapan -> angkatan >= 2026.
     */
    public static function isPer43ForJudul(int $idJudul, $thnAngkatan = null): bool
    {
        $existing = DB::table('t_ajuan_sidang')
            ->where('ID_JUDUL', $idJudul)
            ->pluck('TAHAPAN_SIDANG')
            ->all();

        foreach ($existing as $t) {
            if (in_array($t, self::PER_43_TAHAPAN, true)) {
                return true;
            }
        }
        foreach ($existing as $t) {
            if (in_array($t, self::ATURAN_LAMA_TAHAPAN, true)) {
                return false;
            }
        }

        if ($thnAngkatan === null) {
            $thnAngkatan = DB::table('t_judul as j')
                ->leftJoin('t_user as u', 'j.ID_USER_MHS', '=', 'u.id')
                ->where('j.id', $idJudul)
                ->value('u.THN_ANGKATAN');
        }

        return ((int) $thnAngkatan) >= 2026;
    }

    /**
     * Determine whether an S3 user uses PER 43 2026.
     */
    public static function isPer43ForUser(int $userId, $thnAngkatan = null): bool
    {
        $judulId = DB::table('t_judul')
            ->where('ID_USER_MHS', $userId)
            ->orderByDesc('id')
            ->value('id');

        if ($judulId) {
            return self::isPer43ForJudul((int) $judulId, $thnAngkatan);
        }

        if ($thnAngkatan === null) {
            $thnAngkatan = DB::table('t_user')->where('id', $userId)->value('THN_ANGKATAN');
        }

        return ((int) $thnAngkatan) >= 2026;
    }

    /**
     * SQL condition on judul alias `j` and user alias `u` to filter PER 43 2026 vs Aturan Lama.
     */
    public static function applyAturanScope($query, bool $isPer43, string $judulAlias = 'j', string $userAlias = 'u'): void
    {
        $per43List = "'" . implode("','", self::PER_43_TAHAPAN) . "'";
        $lamaList = "'" . implode("','", self::ATURAN_LAMA_TAHAPAN) . "'";

        $hasPer43Sql = "EXISTS (SELECT 1 FROM t_ajuan_sidang ap43 WHERE ap43.ID_JUDUL = {$judulAlias}.id AND ap43.TAHAPAN_SIDANG IN ({$per43List}))";
        $hasLamaSql = "EXISTS (SELECT 1 FROM t_ajuan_sidang apl WHERE apl.ID_JUDUL = {$judulAlias}.id AND apl.TAHAPAN_SIDANG IN ({$lamaList}))";

        if ($isPer43) {
            $query->whereRaw("({$hasPer43Sql} OR (NOT {$hasLamaSql} AND COALESCE({$userAlias}.THN_ANGKATAN, 0) >= 2026))");
        } else {
            $query->whereRaw("({$hasLamaSql} OR (NOT {$hasPer43Sql} AND COALESCE({$userAlias}.THN_ANGKATAN, 0) < 2026))");
        }
    }
}
