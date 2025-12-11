<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Record extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'surah',
        'juz',
        'halaman_mulai',     // ← UBAH dari 'halaman'
        'halaman_selesai',   // ← TAMBAH
        'ayat_mulai',
        'ayat_selesai',
        'status',
        'catatan',
    ];
}
