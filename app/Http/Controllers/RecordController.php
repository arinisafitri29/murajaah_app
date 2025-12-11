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

    // Simpan data murajaah baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'surah' => 'required|string|max:255',
            'juz' => 'required|integer|min:1|max:30',
            'halaman_mulai' => 'nullable|integer|min:1',
            'halaman_selesai' => 'nullable|integer|min:1|gte:halaman_mulai',
            'ayat_mulai' => 'nullable|integer|min:1',
            'ayat_selesai' => 'nullable|integer|min:1|gte:ayat_mulai',
            'status' => 'required|in:selesai,skip',
            'catatan' => 'nullable|string|max:1000',
        ]);

        Record::create($validated);

        return redirect()->route('records.index')
            ->with('success', 'Catatan murajaah berhasil ditambahkan!');
    }

    // Form edit murajaah
    public function edit($id)
    {
        $record = Record::findOrFail($id);
        return view('records.edit', compact('record'));
    }

    // Update data murajaah
    public function update(Request $request, $id)
    {
        $record = Record::findOrFail($id);

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'surah' => 'required|string|max:255',
            'juz' => 'required|integer|min:1|max:30',
            'halaman_mulai' => 'nullable|integer|min:1',
            'halaman_selesai' => 'nullable|integer|min:1|gte:halaman_mulai',
            'ayat_mulai' => 'nullable|integer|min:1',
            'ayat_selesai' => 'nullable|integer|min:1|gte:ayat_mulai',
            'status' => 'required|in:selesai,skip',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $record->update($validated);

        return redirect()->route('records.index')
            ->with('success', 'Catatan murajaah berhasil diperbarui!');
    }

    // Hapus data murajaah
    public function destroy($id)
    {
        Record::findOrFail($id)->delete();

        return redirect()->route('records.index')
            ->with('success', 'Catatan murajaah berhasil dihapus!');
    }
 
}


