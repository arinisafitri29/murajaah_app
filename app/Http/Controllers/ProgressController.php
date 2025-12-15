<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; // ✅ WAJIB ADA
use App\Models\Record;
use Illuminate\Support\Facades\DB;

class ProgressController extends Controller
{
    public function index()
    {
        // Ambil total halaman murajaah per tanggal
        $progress = Record::select(
                'tanggal',
                DB::raw('SUM(halaman_selesai - halaman_mulai + 1) as total_halaman')
            )
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('progress.index', compact('progress'));
    }
}
