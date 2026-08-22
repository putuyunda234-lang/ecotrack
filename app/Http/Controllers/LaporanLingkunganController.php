<?php

namespace App\Http\Controllers;

use App\Models\LaporanLingkungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanLingkunganController extends Controller
{
    // Tampilkan daftar laporan milik user yang sedang login
    public function index()
    {
        $laporan = LaporanLingkungan::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('laporan-lingkungan.index', compact('laporan'));
    }

    // Tampilkan form buat laporan baru
    public function create()
    {
        return view('laporan-lingkungan.create');
    }

    // Simpan laporan baru (status otomatis 'dilaporkan')
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'foto' => 'nullable|image|max:2048', // maksimal 2MB
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('laporan-lingkungan', 'public');
        }

        LaporanLingkungan::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'lokasi' => $validated['lokasi'],
            'foto' => $fotoPath,
            'status' => 'dilaporkan',
        ]);

        return redirect()->route('laporan-lingkungan.index')
            ->with('success', 'Laporan berhasil dikirim.');
    }

    // Tampilkan detail satu laporan
    public function show(LaporanLingkungan $laporanLingkungan)
    {
        // Pastikan warga hanya bisa lihat laporan miliknya sendiri
        if ($laporanLingkungan->user_id !== Auth::id()) {
            abort(403);
        }

        return view('laporan-lingkungan.show', compact('laporanLingkungan'));
    }
}
