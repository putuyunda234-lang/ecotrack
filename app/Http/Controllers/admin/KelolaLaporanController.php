<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanLingkungan;
use Illuminate\Http\Request;

class KelolaLaporanController extends Controller
{
    // Tampilkan semua laporan (bisa difilter berdasarkan status)
    public function index(Request $request)
    {
        $query = LaporanLingkungan::with('user')->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $laporan = $query->get();

        return view('admin.kelola-laporan.index', compact('laporan'));
    }

    // Tampilkan detail laporan
    public function show(LaporanLingkungan $laporanLingkungan)
    {
        return view('admin.kelola-laporan.show', compact('laporanLingkungan'));
    }

    // Update status laporan (diproses / selesai)
    public function updateStatus(Request $request, LaporanLingkungan $laporanLingkungan)
    {
        $validated = $request->validate([
            'status' => 'required|in:dilaporkan,diproses,selesai',
        ]);

        $laporanLingkungan->update(['status' => $validated['status']]);

        return redirect()->route('admin.kelola-laporan.index')
            ->with('success', 'Status laporan berhasil diperbarui.');
    }
}
