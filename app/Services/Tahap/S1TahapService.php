<?php

namespace App\Services\Tahap;

class S1TahapService extends BaseStrataTahapService
{
    public function strata(): string
    {
        return 'S1';
    }

    public function viewName(bool $isStaffRole): string
    {
        return $isStaffRole ? 'sidang.s1.tahap' : 'mahasiswa.tahap.s1';
    }

    public function showKppsTab(): bool
    {
        return false;
    }
}
