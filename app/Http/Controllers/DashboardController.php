<?php

namespace App\Http\Controllers;

use App\Models\Record;
use App\Models\Schedule;

class DashboardController extends Controller
{
    public function index()
    {
        $total_murajaah = Record::where('status', 'selesai')->count();
        $total_skip = Record::where('status', 'skip')->count();
        $total_jadwal = Schedule::count();

        $rekap_harian = Record::orderBy('tanggal', 'desc')->take(5)->get();

        return view('dashboard', compact('total_murajaah', 'total_skip', 'total_jadwal', 'rekap_harian'));
    }
}
