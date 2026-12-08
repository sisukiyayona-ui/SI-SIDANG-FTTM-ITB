<?php

namespace App\Services;

/**
 * Aturan input nilai per prodi (khusus strata S1).
 *
 * - 123 (Teknik Geofisika S1): nilai huruf A, AB, B, BC, C, D + status per baris.
 * - 125 (Teknik Metalurgi S1): angka 1 - 100.
 * - Prodi lain (termasuk S2/S3): angka 1 - 5.
 */
class NilaiSidang
{
    public const HURUF = ['A', 'AB', 'B', 'BC', 'C', 'D'];
    public const SKALA_121 = [
        '4'   => '4',
        '3.5' => '3,5',
        '3'   => '3',
        '2.5' => '2,5',
        '2'   => '2',
    ];

    public const MODE_HURUF = 'huruf';
    public const MODE_100 = '100';
    public const MODE_121 = 'skala_121';
    public const MODE_5 = '5';

    public static function mode($kodeProdi): string
    {
        $kode = trim((string) $kodeProdi);

        if ($kode === '123') {
            return self::MODE_HURUF;
        }

        if ($kode === '121' || $kode === '226') {
            return self::MODE_121;
        }

        if ($kode === '124' || $kode === '125') {
            return self::MODE_100;
        }

        return self::MODE_5;
    }

    public static function isHuruf($kodeProdi): bool
    {
        return self::mode($kodeProdi) === self::MODE_HURUF;
    }

    /** Batas atas nilai numerik. */
    public static function max($kodeProdi, ?string $tahapan = null): int
    {
        $mode = self::mode($kodeProdi);
        if ($mode === self::MODE_100) {
            return 100;
        }
        if ($mode === self::MODE_121 || strtolower(trim((string) $tahapan)) === 'ujian konfirmasi') {
            return 4;
        }
        return 5;
    }

    /** Aturan validasi untuk satu sel nilai. */
    public static function rule($kodeProdi, bool $required = false, ?string $tahapan = null): string
    {
        if (self::isHuruf($kodeProdi)) {
            return ($required ? 'required' : 'nullable') . '|in:' . implode(',', self::HURUF);
        }

        if (self::mode($kodeProdi) === self::MODE_121) {
            return ($required ? 'required' : 'nullable') . '|in:' . implode(',', array_keys(self::SKALA_121));
        }

        return ($required ? 'required' : 'nullable') . '|numeric|min:1|max:' . self::max($kodeProdi, $tahapan);
    }

    public static function message($kodeProdi, ?string $tahapan = null): string
    {
        if (self::isHuruf($kodeProdi)) {
            return 'Nilai huruf harus salah satu: A, AB, B, BC, C, D.';
        }

        if (self::mode($kodeProdi) === self::MODE_121) {
            return 'Nilai harus salah satu: 4, 3,5, 3, 2,5, 2.';
        }

        return 'Nilai harus berupa angka antara 1 dan ' . self::max($kodeProdi, $tahapan) . '.';
    }

    public static function normalize($nilai): ?string
    {
        if ($nilai === null) {
            return null;
        }

        $value = trim((string) $nilai);

        return $value === '' ? null : $value;
    }

    public static function isValid($kodeProdi, $nilai, ?string $tahapan = null): bool
    {
        $value = self::normalize($nilai);
        if ($value === null) {
            return false;
        }

        if (self::isHuruf($kodeProdi)) {
            return in_array(strtoupper($value), self::HURUF, true);
        }

        if (! is_numeric($value)) {
            return false;
        }

        if (self::mode($kodeProdi) === self::MODE_121) {
            return in_array((string) (float) str_replace(',', '.', $value), array_map('strval', array_keys(self::SKALA_121)), true);
        }

        return (float) $value >= 1 && (float) $value <= self::max($kodeProdi, $tahapan);
    }

    /**
     * Kelengkapan satu baris nilai: angka/huruf valid, atau catatan bila
     * parameter mewajibkan catatan (STATUS_CATATAN = 'y').
     */
    public static function isComplete($kodeProdi, $nilai, $nilaiHuruf, $catatan, $statusCatatan): bool
    {
        if (strtolower(trim((string) $statusCatatan)) === 'y') {
            return trim((string) $catatan) !== '';
        }

        $value = self::isHuruf($kodeProdi) ? $nilaiHuruf : $nilai;

        return self::isValid($kodeProdi, $value);
    }
}
