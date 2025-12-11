<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('records', function (Blueprint $table) {
            // Cuma ganti halaman jadi range, juz udah ada
            if (Schema::hasColumn('records', 'halaman')) {
                $table->dropColumn('halaman');
            }
            $table->integer('halaman_mulai')->nullable()->after('juz');
            $table->integer('halaman_selesai')->nullable()->after('halaman_mulai');
            $table->integer('ayat_mulai')->nullable()->after('halaman_selesai');
            $table->integer('ayat_selesai')->nullable()->after('ayat_mulai');
        });
    }

    public function down(): void
    {
        Schema::table('records', function (Blueprint $table) {
            $table->dropColumn(['halaman_mulai', 'halaman_selesai', 'ayat_mulai', 'ayat_selesai']);
            // Kembalikan halaman jika ada
            $table->integer('halaman')->nullable()->after('juz');
        });
    }
};
