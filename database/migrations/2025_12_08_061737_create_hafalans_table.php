<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hafalans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('surah');
            $table->integer('juz');
            $table->integer('halaman_mulai')->nullable();
            $table->integer('halaman_selesai')->nullable();
            $table->integer('ayat_mulai')->nullable();
            $table->integer('ayat_selesai')->nullable();
            $table->enum('status', ['selesai', 'skip']);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hafalans');
    }
};
