<?php

namespace App\Http\Controllers;

use App\Models\Record;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    // Tampilkan semua data murajaah
    public function index()
    {
        $records = Record::orderBy('tanggal', 'desc')->get();
        return view('records.index', compact('records'));
    }

    // Form tambah murajaah
    public function create()
    {
        return view('records.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'surah' => 'required|string',
            'ayat_mulai' => 'nullable|integer',
            'ayat_selesai' => 'nullable|integer',
            'status' => 'required|in:selesai,skip',
            'catatan' => 'nullable|string',
        ]);

        Record::create($request->all());

        return redirect()->route('records.index')
            ->with('success', 'Catatan murajaah berhasil ditambahkan!');
    }

    // Form edit
    public function edit($id)
    {
        $record = Record::findOrFail($id);
        return view('records.edit', compact('record'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'surah' => 'required|string',
            'ayat_mulai' => 'nullable|integer',
            'ayat_selesai' => 'nullable|integer',
            'status' => 'required|in:selesai,skip',
            'catatan' => 'nullable|string',
        ]);

        Record::findOrFail($id)->update($request->all());

        return redirect()->route('records.index')
            ->with('success', 'Catatan murajaah berhasil diperbarui!');
    }

    // Hapus data
    public function destroy($id)
    {
        Record::findOrFail($id)->delete();

        return redirect()->route('records.index')
            ->with('success', 'Catatan murajaah berhasil dihapus!');
    }
}
