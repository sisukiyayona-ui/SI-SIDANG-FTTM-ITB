<?php

namespace App\Services\Tahap;

use App\Models\TAjuanSidang;
use App\Models\TCekPersyaratan;
use App\Models\TPenilaian;
use App\Models\TSyaratSidang;
use App\Models\TTimSidang;
use App\Services\KppsApproveGate;

abstract class BaseStrataTahapService
{
    abstract public function strata(): string;

    abstract public function viewName(bool $isStaffRole): string;

    abstract public function showKppsTab(): bool;

    public function kppsGate(int $idJudul, string $tahapan, ?string $mahasiswaProdi): array
    {
        return ['blocked' => false, 'total' => 0, 'approved' => 0, 'semua' => true];
    }

    public function timSidang(int $idJudul, string $tahapan)
    {
        $query = TTimSidang::where('id_judul', $idJudul)
            ->where('tahapan_sidang', $tahapan);

        $this->applyTimOrdering($query);

        return $query
            ->orderByRaw("CASE
                WHEN UPPER(STATUS_TIM_SIDANG) REGEXP 'III$' THEN 3
                WHEN UPPER(STATUS_TIM_SIDANG) REGEXP 'II$' THEN 2
                WHEN UPPER(STATUS_TIM_SIDANG) REGEXP 'I$' THEN 1
                ELSE 0 END")
            ->orderBy('URUTAN')
            ->get();
    }

    protected function applyTimOrdering($query): void
    {
        $query->orderByRaw("CASE
            WHEN UPPER(TRIM(STATUS_TIM_SIDANG)) = 'KETUA SIDANG' THEN 1
            WHEN UPPER(TRIM(STATUS_TIM_SIDANG)) = 'KETUA PEMBIMBING' THEN 2
            WHEN UPPER(TRIM(STATUS_TIM_SIDANG)) = 'PEMBIMBING I' THEN 3
            WHEN UPPER(TRIM(STATUS_TIM_SIDANG)) = 'PEMBIMBING II' THEN 4
            WHEN UPPER(TRIM(STATUS_TIM_SIDANG)) = 'PEMBIMBING III' THEN 5
            WHEN UPPER(TRIM(STATUS_TIM_SIDANG)) = 'KETUA PENGUJI' THEN 6
            WHEN UPPER(TRIM(STATUS_TIM_SIDANG)) = 'PENGUJI I' THEN 7
            WHEN UPPER(TRIM(STATUS_TIM_SIDANG)) = 'PENGUJI II' THEN 8
            WHEN UPPER(TRIM(STATUS_TIM_SIDANG)) = 'PENGUJI III' THEN 9
            WHEN UPPER(STATUS_TIM_SIDANG) LIKE '%KETUA SIDANG%' THEN 1
            WHEN UPPER(STATUS_TIM_SIDANG) LIKE '%KETUA PEMBIMBING%' THEN 2
            WHEN UPPER(STATUS_TIM_SIDANG) LIKE '%PEMBIMBING%' THEN 3
            WHEN UPPER(STATUS_TIM_SIDANG) LIKE '%KETUA PENGUJI%' THEN 6
            WHEN UPPER(STATUS_TIM_SIDANG) LIKE '%PENGUJI%' THEN 7
            ELSE 10 END");
    }

    public function persyaratan(int $idJudul, string $tahapan, ?int $prodiId, ?TAjuanSidang $ajuan): array
    {
        $masterQuery = TSyaratSidang::where('TAHAPAN_SIDANG', $tahapan)
            ->where('STRATA', $this->strata());
        if ($prodiId) {
            $masterQuery->where('ID_PRODI', $prodiId);
        }
        $masterList = $masterQuery->get();
        $syaratIds = $masterList->pluck('id');

        $cekQuery = TCekPersyaratan::where('ID_JUDUL', $idJudul)
            ->where('TAHAPAN_SIDANG', $tahapan);
        if ($this->shouldForceFilterSyaratIds() || $syaratIds->isNotEmpty()) {
            $cekQuery->whereIn('ID_SYARAT_SIDANG', $syaratIds);
        }
        $cekPersyaratan = $cekQuery->get();
        $persyaratan = $cekPersyaratan;

        $sudahSelesai = \App\Services\PenilaianSelesai::statusDitentukan($ajuan);
        if (! $sudahSelesai) {
            $tersimpan = $persyaratan->pluck('ID_SYARAT_SIDANG');
            $activeMaster = $masterList->filter(
                fn ($syarat) => strtoupper((string) $syarat->STATUS_AKTIF) === 'AKTIF'
            );
            $persyaratan = $persyaratan->concat(
                $activeMaster->reject(fn ($syarat) => $tersimpan->contains($syarat->id))
            )->values();
        }

        return [$cekPersyaratan, $persyaratan];
    }

    protected function shouldForceFilterSyaratIds(): bool
    {
        return false;
    }

    public function penilaian(int $idJudul, string $tahapan, ?TAjuanSidang $ajuan, array $user, bool $isKetuaSidangTim)
    {
        $query = TPenilaian::where('id_judul', $idJudul)
            ->where('tahapan_sidang', $tahapan);

        $this->scopePenilaianQuery($query, $ajuan);

        if (in_array($user['role'] ?? '', ['Pembimbing', 'Penguji'], true) && ! $isKetuaSidangTim) {
            $query->where('id_user_penilai', $user['id']);
        }

        return $query->get();
    }

    protected function scopePenilaianQuery($query, ?TAjuanSidang $ajuan): void
    {
        // Default (S1 & S3): tidak memfilter ID_AJUAN
    }
}
