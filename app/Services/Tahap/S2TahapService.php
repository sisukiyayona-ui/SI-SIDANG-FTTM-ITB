<?php

namespace App\Services\Tahap;

use App\Models\TAjuanSidang;

class S2TahapService extends BaseStrataTahapService
{
    public function strata(): string
    {
        return 'S2';
    }

    public function viewName(bool $isStaffRole): string
    {
        return $isStaffRole ? 'sidang.s2.tahap' : 'mahasiswa.tahap.s2';
    }

    public function showKppsTab(): bool
    {
        return false;
    }

    protected function shouldForceFilterSyaratIds(): bool
    {
        return true;
    }

    protected function scopePenilaianQuery($query, ?TAjuanSidang $ajuan): void
    {
        $query->where('ID_AJUAN', $ajuan?->id);
    }
}
