<?php

namespace App\Services\Tahap;

use App\Services\KppsApproveGate;

class S3TahapService extends BaseStrataTahapService
{
    public function strata(): string
    {
        return 'S3';
    }

    public function viewName(bool $isStaffRole): string
    {
        return $isStaffRole ? 'sidang.tahap.s3' : 'mahasiswa.tahap.s3';
    }

    public function showKppsTab(): bool
    {
        return true;
    }

    public function kppsGate(int $idJudul, string $tahapan, ?string $mahasiswaProdi): array
    {
        return KppsApproveGate::cek($idJudul, $tahapan, $mahasiswaProdi);
    }

    protected function applyTimOrdering($query): void
    {
        $query->orderByRaw("CASE
            WHEN UPPER(STATUS_TIM_SIDANG) LIKE '%KETUA SIDANG%' THEN 5
            WHEN UPPER(STATUS_TIM_SIDANG) LIKE '%KETUA PEMBIMBING%' THEN 1
            WHEN UPPER(STATUS_TIM_SIDANG) LIKE '%PEMBIMBING%' THEN 2
            WHEN UPPER(STATUS_TIM_SIDANG) LIKE '%PENGUJI%' THEN 3
            ELSE 4 END");
    }
}
