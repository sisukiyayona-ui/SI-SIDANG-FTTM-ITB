<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('t_ajuan_sidang') && !Schema::hasColumn('t_ajuan_sidang', 'STATUS_PENELAAHAN')) {
            Schema::table('t_ajuan_sidang', function (Blueprint $table) {
                $table->string('STATUS_PENELAAHAN', 250)->nullable()->after('NILAI_HURUF2');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('t_ajuan_sidang') && Schema::hasColumn('t_ajuan_sidang', 'STATUS_PENELAAHAN')) {
            Schema::table('t_ajuan_sidang', function (Blueprint $table) {
                $table->dropColumn('STATUS_PENELAAHAN');
            });
        }
    }
};
