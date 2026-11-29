<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $indexes = [
        't_judul' => [
            'idx_t_judul_mhs' => ['ID_USER_MHS'],
            'idx_t_judul_nim' => ['NIM'],
        ],
        't_ajuan_sidang' => [
            'idx_t_ajuan_judul_tahapan' => ['ID_JUDUL', 'TAHAPAN_SIDANG'],
            'idx_t_ajuan_tahapan_lulus' => ['TAHAPAN_SIDANG', 'STATUS_LULUS'],
            'idx_t_ajuan_kode_prodi' => ['KODE_PRODI'],
            'idx_t_ajuan_strata' => ['STRATA'],
            'idx_t_ajuan_id_prodi' => ['ID_PRODI'],
        ],
        't_tim_sidang' => [
            'idx_t_tim_judul_tahapan' => ['ID_JUDUL', 'TAHAPAN_SIDANG'],
            'idx_t_tim_penilai' => ['ID_USER_PENILAI'],
        ],
        't_app_ajuan_sidang' => [
            'idx_t_app_ajuan_user' => ['ID_AJUAN_SIDANG', 'ID_USER'],
            'idx_t_app_status' => ['STATUS_APPROVE'],
        ],
        't_kpps' => [
            'idx_t_kpps_prodi_aktif' => ['KODE_PRODI', 'STATUS_AKTIF'],
            'idx_t_kpps_user' => ['ID_USER'],
        ],
        't_user' => [
            'idx_t_user_jenis_aktif' => ['JENIS_USER', 'STATUS_AKTIF'],
            'idx_t_user_username' => ['USERNAME'],
            'idx_t_user_akun_ina' => ['AKUN_INA'],
            'idx_t_user_kode_prodi' => ['KODE_PRODI'],
        ],
        't_user_role' => [
            'idx_t_user_role_user' => ['ID_USER'],
        ],
        't_cek_persyaratan' => [
            'idx_t_cek_judul_tahapan_syarat' => ['ID_JUDUL', 'TAHAPAN_SIDANG', 'ID_SYARAT_SIDANG'],
        ],
        't_penilaian' => [
            'idx_t_penilaian_judul_tahapan' => ['ID_JUDUL', 'TAHAPAN_SIDANG'],
            'idx_t_penilaian_tim' => ['ID_TIM_SIDANG'],
        ],
    ];

    public function up(): void
    {
        foreach ($this->indexes as $tableName => $tableIndexes) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            $existing = collect(DB::select("SHOW INDEX FROM `{$tableName}`"))
                ->pluck('Key_name')
                ->unique()
                ->all();

            foreach ($tableIndexes as $indexName => $columns) {
                if (in_array($indexName, $existing, true)) {
                    continue;
                }

                $allColumnsExist = collect($columns)->every(fn ($col) => Schema::hasColumn($tableName, $col));
                if (!$allColumnsExist) {
                    continue;
                }

                Schema::table($tableName, function (Blueprint $table) use ($columns, $indexName) {
                    $table->index($columns, $indexName);
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $tableName => $tableIndexes) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            $existing = collect(DB::select("SHOW INDEX FROM `{$tableName}`"))
                ->pluck('Key_name')
                ->unique()
                ->all();

            foreach (array_keys($tableIndexes) as $indexName) {
                if (in_array($indexName, $existing, true)) {
                    Schema::table($tableName, function (Blueprint $table) use ($indexName) {
                        $table->dropIndex($indexName);
                    });
                }
            }
        }
    }
};
