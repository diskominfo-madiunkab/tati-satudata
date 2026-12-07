<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('data')) {
            Schema::table('data', function (Blueprint $table) {
                if (!Schema::hasColumn('data', 'kode_ddd')) {
                    $table->string('kode_ddd', 255)->nullable();
                }
                if (!Schema::hasColumn('data', 'kode_ddp')) {
                    $table->string('kode_ddp', 255)->nullable();
                }
                if (!Schema::hasColumn('data', 'klasifikasi_data')) {
                    $table->string('klasifikasi_data', 255)->nullable()->default('Non-Prioritas');
                }
                if (!Schema::hasColumn('data', 'kode_standar_data')) {
                    $table->string('kode_standar_data', 255)->nullable();
                }
                if (!Schema::hasColumn('data', 'nama_standar')) {
                    $table->string('nama_standar', 500)->nullable();
                }
                if (!Schema::hasColumn('data', 'konsep')) {
                    $table->text('konsep')->nullable();
                }
                if (!Schema::hasColumn('data', 'definisi')) {
                    $table->text('definisi')->nullable();
                }
                if (!Schema::hasColumn('data', 'ukuran')) {
                    $table->string('ukuran', 255)->nullable();
                }
                if (!Schema::hasColumn('data', 'satuan')) {
                    $table->string('satuan', 255)->nullable();
                }
                if (!Schema::hasColumn('data', 'klasifikasi_penyajian')) {
                    $table->string('klasifikasi_penyajian', 255)->nullable();
                }
                if (!Schema::hasColumn('data', 'kategori_rad')) {
                    $table->string('kategori_rad', 255)->nullable();
                }
                if (!Schema::hasColumn('data', 'views_count')) {
                    $table->unsignedBigInteger('views_count')->default(0);
                }
                if (!Schema::hasColumn('data', 'downloads_count')) {
                    $table->unsignedBigInteger('downloads_count')->default(0);
                }
            });
        }

        if (Schema::hasTable('publikasi_guests')) {
            Schema::table('publikasi_guests', function (Blueprint $table) {
                if (!Schema::hasColumn('publikasi_guests', 'opd_id')) {
                    $table->unsignedBigInteger('opd_id')->nullable();
                }
                if (!Schema::hasColumn('publikasi_guests', 'instansi')) {
                    $table->string('instansi', 255)->nullable();
                }
                if (!Schema::hasColumn('publikasi_guests', 'tahun')) {
                    $table->string('tahun', 10)->nullable();
                }
                if (!Schema::hasColumn('publikasi_guests', 'jadwal_rencana_terbit')) {
                    $table->string('jadwal_rencana_terbit', 255)->nullable();
                }
                if (!Schema::hasColumn('publikasi_guests', 'jadwal_terbit')) {
                    $table->string('jadwal_terbit', 255)->nullable();
                }
                if (!Schema::hasColumn('publikasi_guests', 'status')) {
                    $table->string('status', 30)->default('Terbit');
                }
                if (!Schema::hasColumn('publikasi_guests', 'frekuensi')) {
                    $table->string('frekuensi', 50)->nullable()->default('Tahunan');
                }
            });
        }
    }

    public function down(): void
    {
        // Intentionally non-destructive to protect production data
    }
};
