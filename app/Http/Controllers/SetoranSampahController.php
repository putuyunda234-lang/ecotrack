<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use App\Models\SetoranSampah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SetoranSampahController extends Controller
{
    // Tampilkan riwayat setoran milik user yang sedang login
    public function index()
    {
        $setoran = SetoranSampah::with('jenisSampah')
            ->where('user_id', Auth::id())
            ->orderBy('tanggal_setor', 'desc')
            ->get();

        $totalPoin = $setoran->where('status', 'diverifikasi')->sum('total_poin');

        return view('setoran-sampah.index', compact('setoran', 'totalPoin'));
    }

    // Tampilkan form setor sampah baru
    public function create()
    {
        $jenisSampah = JenisSampah::orderBy('nama_sampah')->get();

        return view('setoran-sampah.create', compact('jenisSampah'));
    }

    // Simpan data setoran baru (status otomatis 'pending')
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_sampah_id' => 'required|exists:jenis_sampah,id',
            'berat_kg' => 'required|numeric|min:0.1',
            'tanggal_setor' => 'required|date',
        ]);

        $jenisSampah = JenisSampah::findOrFail($validated['jenis_sampah_id']);
        $totalPoin = SetoranSampah::hitungPoin($validated['berat_kg'], $jenisSampah->poin_per_kg);

        SetoranSampah::create([
            'user_id' => Auth::id(),
            'jenis_sampah_id' => $validated['jenis_sampah_id'],
            'berat_kg' => $validated['berat_kg'],
            'total_poin' => $totalPoin,
            'status' => 'pending',
            'tanggal_setor' => $validated['tanggal_setor'],
        ]);

        return redirect()->route('setoran-sampah.index')
            ->with('success', 'Setoran sampah berhasil dikirim, menunggu verifikasi admin.');
    }
}
