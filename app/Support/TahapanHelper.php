<?php

namespace App\Support;

class TahapanHelper
{
    public const S1_TAHAPAN = [
        'TA I',
        'TA II',
    ];

    public const S2_TAHAPAN = [
        'Tesis I',
        'Tesis II',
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

    public static function label(?string $tahapan): string
    {
        $raw = trim((string) $tahapan);
        if ($raw === '') {
            return '-';
        }

        return self::LABELS[strtolower($raw)] ?? $raw;
    }

    public static function detectStrata($ajuan = null, $judul = null, ?string $sessionStrata = null, ?string $tahapan = null): string
    {
        $t = strtolower(trim((string) $tahapan));
        if (in_array($t, ['ta i', 'ta ii'], true)) {
            return 'S1';
        }
        if (in_array($t, ['tesis i', 'tesis ii'], true)) {
            return 'S2';
        }

        foreach ([$ajuan->STRATA ?? $ajuan->strata ?? null, $judul?->user?->STRATA ?? null, $sessionStrata] as $candidate) {
            $val = strtoupper(trim((string) $candidate));
            if (in_array($val, ['S1', 'S2', 'S3'], true)) {
                return $val;
            }
        }

        return 'S3';
    }
}
