<?php

namespace App\Http\Controllers;

use App\Models\LaporanLingkungan;
use App\Models\SetoranSampah;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->dashboardAdmin();
        }

        return $this->dashboardWarga($user);
    }

    // Dashboard untuk warga: ringkasan poin & laporan miliknya sendiri
    private function dashboardWarga($user)
    {
        $totalPoin = SetoranSampah::where('user_id', $user->id)
            ->where('status', 'diverifikasi')
            ->sum('total_poin');

        $setoranPending = SetoranSampah::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $totalLaporan = LaporanLingkungan::where('user_id', $user->id)->count();

        $laporanSelesai = LaporanLingkungan::where('user_id', $user->id)
            ->where('status', 'selesai')
            ->count();

        $riwayatSetoranTerbaru = SetoranSampah::with('jenisSampah')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', [
            'role' => 'warga',
            'totalPoin' => $totalPoin,
            'setoranPending' => $setoranPending,
            'totalLaporan' => $totalLaporan,
            'laporanSelesai' => $laporanSelesai,
            'riwayatSetoranTerbaru' => $riwayatSetoranTerbaru,
        ]);
    }

    // Dashboard untuk admin: ringkasan statistik seluruh sistem
    private function dashboardAdmin()
    {
        $totalWarga = User::where('role', 'warga')->count();

        $setoranMenunggu = SetoranSampah::where('status', 'pending')->count();
        $setoranDiverifikasi = SetoranSampah::where('status', 'diverifikasi')->count();
        $totalPoinDibagikan = SetoranSampah::where('status', 'diverifikasi')->sum('total_poin');

        $laporanDilaporkan = LaporanLingkungan::where('status', 'dilaporkan')->count();
        $laporanDiproses = LaporanLingkungan::where('status', 'diproses')->count();
        $laporanSelesai = LaporanLingkungan::where('status', 'selesai')->count();

        $setoranTerbaru = SetoranSampah::with(['user', 'jenisSampah'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $laporanTerbaru = LaporanLingkungan::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', [
            'role' => 'admin',
            'totalWarga' => $totalWarga,
            'setoranMenunggu' => $setoranMenunggu,
            'setoranDiverifikasi' => $setoranDiverifikasi,
            'totalPoinDibagikan' => $totalPoinDibagikan,
            'laporanDilaporkan' => $laporanDilaporkan,
            'laporanDiproses' => $laporanDiproses,
            'laporanSelesai' => $laporanSelesai,
            'setoranTerbaru' => $setoranTerbaru,
            'laporanTerbaru' => $laporanTerbaru,
        ]);
    }
}
