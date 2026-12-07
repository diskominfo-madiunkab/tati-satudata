<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('data') && !Schema::hasColumn('data', 'nama_standar')) {
            Schema::table('data', function (Blueprint $table) {
                $col = $table->string('nama_standar', 500)->nullable();
                if (Schema::hasColumn('data', 'kode_standar_data')) {
                    $col->after('kode_standar_data');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('data') && Schema::hasColumn('data', 'nama_standar')) {
            Schema::table('data', function (Blueprint $table) {
                $table->dropColumn('nama_standar');
            });
        }
    }
};
