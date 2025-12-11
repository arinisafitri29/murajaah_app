<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('records', function (Blueprint $table) {
            // HANYA kolom yang BELUM ADA
            if (!Schema::hasColumn('records', 'halaman_mulai')) {
                $table->renameColumn('halaman', 'halaman_mulai');
            }
            if (!Schema::hasColumn('records', 'halaman_selesai')) {
                $table->integer('halaman_selesai')->nullable()->after('halaman_mulai');
            }
            // ayat_mulai & ayat_selesai SKIP karena sudah ada
        });
    }

    public function down(): void
    {
        Schema::table('records', function (Blueprint $table) {
            if (Schema::hasColumn('records', 'halaman_selesai')) {
                $table->dropColumn('halaman_selesai');
            }
            $table->renameColumn('halaman_mulai', 'halaman');
        });
    }
};
