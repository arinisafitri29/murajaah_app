<?php

namespace App\Http\Controllers;

use App\Models\Hafalan;  // ✅ GANTI DARI Record
use Illuminate\Http\Request;

class HafalanController extends Controller
{
    // Tampilkan semua data hafalan
    public function index()
    {
        $hafalan = Hafalan::orderBy('tanggal', 'desc')->take(10)->get();  // ✅ GANTI
        return view('hafalan.index', compact('hafalan'));
    }

    // Form tambah hafalan
    public function create()
    {
        return view('hafalan.create');
    }

    // Simpan data hafalan baru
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

        Hafalan::create($validated);  // ✅ GANTI

        return redirect()->route('hafalan.index')
            ->with('success', 'Catatan hafalan berhasil ditambahkan!');
    }

    // Form edit hafalan
    public function edit($id)
    {
        $hafalan = Hafalan::findOrFail($id);  // ✅ GANTI
        return view('hafalan.edit', compact('hafalan'));
    }

    // Update data hafalan
    public function update(Request $request, $id)
    {
        $hafalan = Hafalan::findOrFail($id);  // ✅ GANTI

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

        $hafalan->update($validated);

        return redirect()->route('hafalan.index')
            ->with('success', 'Catatan hafalan berhasil diperbarui!');
    }

    // Hapus data hafalan
    public function destroy($id)
    {
        Hafalan::findOrFail($id)->delete();  // ✅ GANTI

        return redirect()->route('hafalan.index')
            ->with('success', 'Catatan hafalan berhasil dihapus!');
    }
}
