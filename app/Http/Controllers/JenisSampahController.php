<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use Illuminate\Http\Request;

class JenisSampahController extends Controller
{
    // Tampilkan semua data jenis sampah
    public function index()
    {
        $jenisSampah = JenisSampah::orderBy('nama_sampah')->get();

        return view('jenis-sampah.index', compact('jenisSampah'));
    }

    // Tampilkan form tambah data
    public function create()
    {
        return view('jenis-sampah.create');
    }

    // Simpan data baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sampah' => 'required|string|max:50',
            'poin_per_kg' => 'required|integer|min:1',
        ]);

        JenisSampah::create($validated);

        return redirect()->route('jenis-sampah.index')
            ->with('success', 'Jenis sampah berhasil ditambahkan.');
    }

    // Tampilkan form edit data
    public function edit(JenisSampah $jenisSampah)
    {
        return view('jenis-sampah.edit', compact('jenisSampah'));
    }

    // Update data yang sudah ada
    public function update(Request $request, JenisSampah $jenisSampah)
    {
        $validated = $request->validate([
            'nama_sampah' => 'required|string|max:50',
            'poin_per_kg' => 'required|integer|min:1',
        ]);

        $jenisSampah->update($validated);

        return redirect()->route('jenis-sampah.index')
            ->with('success', 'Jenis sampah berhasil diperbarui.');
    }

    // Hapus data
    public function destroy(JenisSampah $jenisSampah)
    {
        $jenisSampah->delete();

        return redirect()->route('jenis-sampah.index')
            ->with('success', 'Jenis sampah berhasil dihapus.');
    }
}
