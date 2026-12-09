<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('t_publikasi') && !Schema::hasColumn('t_publikasi', 'KEMAJUAN')) {
            Schema::table('t_publikasi', function (Blueprint $table) {
                $table->float('KEMAJUAN', 5, 2)->nullable()->after('TGL_UPDATE');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('t_publikasi') && Schema::hasColumn('t_publikasi', 'KEMAJUAN')) {
            Schema::table('t_publikasi', function (Blueprint $table) {
                $table->dropColumn('KEMAJUAN');
            });
        }
    }
};
