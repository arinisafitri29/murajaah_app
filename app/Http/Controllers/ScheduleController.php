<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    // tampil data
    public function index()
    {
        $data = Schedule::all();
        return view('schedules.index', compact('data'));
    }

    // form tambah
    public function create()
    {
        return view('schedules.create');
    }

    // simpan data
    public function store(Request $request)
    {
        $request->validate([
            'waktu' => 'required',
            'durasi' => 'required|integer',
            'keterangan' => 'nullable|string',
        ]);

        Schedule::create($request->all());

        return redirect()->route('schedules.index')
                         ->with('success', 'Jadwal berhasil ditambahkan!');
    }

    // form edit
    public function edit($id)
    {
        $schedule = Schedule::findOrFail($id);
        return view('schedules.edit', compact('schedule'));
    }

    // update
    public function update(Request $request, $id)
    {
        $request->validate([
            'waktu' => 'required',
            'durasi' => 'required|integer',
            'keterangan' => 'nullable|string',
        ]);

        Schedule::findOrFail($id)->update($request->all());

        return redirect()->route('schedules.index')
                         ->with('success', 'Jadwal berhasil diupdate!');
    }

    // hapus
    public function destroy($id)
    {
        Schedule::findOrFail($id)->delete();

        return redirect()->route('schedules.index')
                         ->with('success', 'Jadwal berhasil dihapus!');
    }
}
