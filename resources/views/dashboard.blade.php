<x-app-layout>

    <div class="py-10 bg-sage min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if ($role === 'warga')
                {{-- ================= DASHBOARD WARGA ================= --}}

                <p class="font-display text-3xl text-forest-dark mb-1">Halo, {{ auth()->user()->name }}</p>
                <p class="text-ink/60 mb-8">Ini ringkasan kontribusi kamu untuk lingkungan sejauh ini.</p>

                {{-- Stat cards bergaya "slip setoran" --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

                    <div class="bg-white rounded-xl shadow-sm border-l-4 border-forest p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink/50">Total Poin</span>
                            <svg class="w-5 h-5 text-forest" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .672-3 1.5S10.343 11 12 11s3 .672 3 1.5-1.343 1.5-3 1.5m0-6V6m0 8v1m0-9c1.11 0 2.08.402 2.599 1M9.401 16c.519.598 1.489 1 2.599 1m9-5a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="font-mono text-3xl font-semibold text-forest-dark">{{ $totalPoin }}</p>
                        <p class="text-xs text-ink/40 mt-1 border-t border-dashed border-ink/10 pt-2">poin terverifikasi</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border-l-4 border-gold p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink/50">Menunggu</span>
                            <svg class="w-5 h-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />
                            </svg>
                        </div>
                        <p class="font-mono text-3xl font-semibold text-ink">{{ $setoranPending }}</p>
                        <p class="text-xs text-ink/40 mt-1 border-t border-dashed border-ink/10 pt-2">setoran diproses</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border-l-4 border-leaf p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink/50">Laporan</span>
                            <svg class="w-5 h-5 text-leaf" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <p class="font-mono text-3xl font-semibold text-ink">{{ $totalLaporan }}</p>
                        <p class="text-xs text-ink/40 mt-1 border-t border-dashed border-ink/10 pt-2">laporan dibuat</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border-l-4 border-forest-light p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink/50">Selesai</span>
                            <svg class="w-5 h-5 text-forest-light" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="font-mono text-3xl font-semibold text-ink">{{ $laporanSelesai }}</p>
                        <p class="text-xs text-ink/40 mt-1 border-t border-dashed border-ink/10 pt-2">laporan ditindaklanjuti</p>
                    </div>
                </div>

                {{-- Aksi cepat --}}
                <div class="flex flex-wrap gap-3 mb-8">
                    <a href="{{ route('setoran-sampah.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-forest text-white rounded-full text-sm font-medium hover:bg-forest-dark transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                        Setor Sampah
                    </a>
                    <a href="{{ route('laporan-lingkungan.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-forest border border-forest/30 rounded-full text-sm font-medium hover:bg-forest/5 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                        Buat Laporan
                    </a>
                </div>

                {{-- Tabel setoran terbaru --}}
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-ink/5">
                        <h3 class="font-display text-lg text-ink">Setoran Terbaru</h3>
                    </div>
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-sage/60">
                                <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Tanggal</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Jenis</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Berat</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayatSetoranTerbaru as $item)
                                <tr class="border-t border-ink/5">
                                    <td class="px-6 py-3 text-sm text-ink/70">{{ \Carbon\Carbon::parse($item->tanggal_setor)->format('d M Y') }}</td>
                                    <td class="px-6 py-3 text-sm text-ink">{{ $item->jenisSampah->nama_sampah }}</td>
                                    <td class="px-6 py-3 text-sm font-mono text-ink/70">{{ $item->berat_kg }} kg</td>
                                    <td class="px-6 py-3 text-sm">
                                        @if ($item->status === 'diverifikasi')
                                            <span class="px-2.5 py-1 bg-leaf/15 text-forest-dark rounded-full text-xs font-medium">Diverifikasi</span>
                                        @elseif ($item->status === 'ditolak')
                                            <span class="px-2.5 py-1 bg-red-50 text-red-700 rounded-full text-xs font-medium">Ditolak</span>
                                        @else
                                            <span class="px-2.5 py-1 bg-gold-light/40 text-gold rounded-full text-xs font-medium">Menunggu</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-sm text-center text-ink/40">Belum ada setoran. Mulai setor sampah pertamamu.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="px-6 py-3 border-t border-ink/5">
                        <a href="{{ route('setoran-sampah.index') }}" class="text-forest text-sm font-medium hover:underline">
                            Lihat semua riwayat &rarr;
                        </a>
                    </div>
                </div>

            @else
                {{-- ================= DASHBOARD ADMIN ================= --}}

                <p class="font-display text-3xl text-forest-dark mb-1">Ringkasan Sistem</p>
                <p class="text-ink/60 mb-8">Pantau aktivitas warga dan tindak lanjuti yang perlu perhatian.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

                    <div class="bg-white rounded-xl shadow-sm border-l-4 border-forest p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink/50">Warga Terdaftar</span>
                            <svg class="w-5 h-5 text-forest" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 100-8 4 4 0 000 8zm6 0a4 4 0 10-1.13-7.87" />
                            </svg>
                        </div>
                        <p class="font-mono text-3xl font-semibold text-forest-dark">{{ $totalWarga }}</p>
                        <p class="text-xs text-ink/40 mt-1 border-t border-dashed border-ink/10 pt-2">akun warga aktif</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border-l-4 border-gold p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink/50">Perlu Verifikasi</span>
                            <svg class="w-5 h-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />
                            </svg>
                        </div>
                        <p class="font-mono text-3xl font-semibold text-ink">{{ $setoranMenunggu }}</p>
                        <p class="text-xs text-ink/40 mt-1 border-t border-dashed border-ink/10 pt-2">setoran menunggu</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border-l-4 border-leaf p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink/50">Poin Dibagikan</span>
                            <svg class="w-5 h-5 text-leaf" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .672-3 1.5S10.343 11 12 11s3 .672 3 1.5-1.343 1.5-3 1.5m0-6V6m0 8v1m0-9c1.11 0 2.08.402 2.599 1M9.401 16c.519.598 1.489 1 2.599 1m9-5a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="font-mono text-3xl font-semibold text-ink">{{ $totalPoinDibagikan }}</p>
                        <p class="text-xs text-ink/40 mt-1 border-t border-dashed border-ink/10 pt-2">total poin terverifikasi</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border-l-4 border-red-400 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-ink/50">Laporan Baru</span>
                            <svg class="w-5 h-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <p class="font-mono text-3xl font-semibold text-ink">{{ $laporanDilaporkan }}</p>
                        <p class="text-xs text-ink/40 mt-1 border-t border-dashed border-ink/10 pt-2">belum ditindaklanjuti</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 mb-8">
                    <a href="{{ route('admin.verifikasi-setoran.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-forest text-white rounded-full text-sm font-medium hover:bg-forest-dark transition">
                        Verifikasi Setoran
                    </a>
                    <a href="{{ route('admin.kelola-laporan.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-forest border border-forest/30 rounded-full text-sm font-medium hover:bg-forest/5 transition">
                        Kelola Laporan
                    </a>
                    <a href="{{ route('jenis-sampah.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-ink/70 border border-ink/10 rounded-full text-sm font-medium hover:bg-ink/5 transition">
                        Kelola Jenis Sampah
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-ink/5">
                            <h3 class="font-display text-lg text-ink">Setoran Terbaru</h3>
                        </div>
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="bg-sage/60">
                                    <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Warga</th>
                                    <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Jenis</th>
                                    <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($setoranTerbaru as $item)
                                    <tr class="border-t border-ink/5">
                                        <td class="px-6 py-3 text-sm text-ink">{{ $item->user->name }}</td>
                                        <td class="px-6 py-3 text-sm text-ink/70">{{ $item->jenisSampah->nama_sampah }}</td>
                                        <td class="px-6 py-3 text-sm">
                                            @if ($item->status === 'diverifikasi')
                                                <span class="px-2.5 py-1 bg-leaf/15 text-forest-dark rounded-full text-xs font-medium">Diverifikasi</span>
                                            @elseif ($item->status === 'ditolak')
                                                <span class="px-2.5 py-1 bg-red-50 text-red-700 rounded-full text-xs font-medium">Ditolak</span>
                                            @else
                                                <span class="px-2.5 py-1 bg-gold-light/40 text-gold rounded-full text-xs font-medium">Menunggu</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-8 text-sm text-center text-ink/40">Belum ada setoran.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-ink/5">
                            <h3 class="font-display text-lg text-ink">Laporan Terbaru</h3>
                        </div>
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="bg-sage/60">
                                    <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Warga</th>
                                    <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Judul</th>
                                    <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($laporanTerbaru as $item)
                                    <tr class="border-t border-ink/5">
                                        <td class="px-6 py-3 text-sm text-ink">{{ $item->user->name }}</td>
                                        <td class="px-6 py-3 text-sm text-ink/70">{{ Str::limit($item->judul, 25) }}</td>
                                        <td class="px-6 py-3 text-sm">
                                            @if ($item->status === 'selesai')
                                                <span class="px-2.5 py-1 bg-leaf/15 text-forest-dark rounded-full text-xs font-medium">Selesai</span>
                                            @elseif ($item->status === 'diproses')
                                                <span class="px-2.5 py-1 bg-gold-light/40 text-gold rounded-full text-xs font-medium">Diproses</span>
                                            @else
                                                <span class="px-2.5 py-1 bg-ink/5 text-ink/60 rounded-full text-xs font-medium">Dilaporkan</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-8 text-sm text-center text-ink/40">Belum ada laporan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            @endif

        </div>
    </div>
</x-app-layout>
