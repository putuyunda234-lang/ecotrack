<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SetoranSampah;
use Illuminate\Http\Request;

class VerifikasiSetoranController extends Controller
{
    // Tampilkan semua setoran (bisa difilter berdasarkan status)
    public function index(Request $request)
    {
        $query = SetoranSampah::with(['user', 'jenisSampah'])
            ->orderBy('tanggal_setor', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $setoran = $query->get();

        return view('admin.verifikasi-setoran.index', compact('setoran'));
    }

    // Setujui / verifikasi setoran
    public function verifikasi(SetoranSampah $setoranSampah)
    {
        $setoranSampah->update(['status' => 'diverifikasi']);

        return redirect()->route('admin.verifikasi-setoran.index')
            ->with('success', 'Setoran berhasil diverifikasi.');
    }

    // Tolak setoran
    public function tolak(SetoranSampah $setoranSampah)
    {
        $setoranSampah->update(['status' => 'ditolak']);

        return redirect()->route('admin.verifikasi-setoran.index')
            ->with('success', 'Setoran ditolak.');
    }
}
