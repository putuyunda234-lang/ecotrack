<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl text-ink tracking-tight">
            Verifikasi Setoran Sampah
        </h2>
    </x-slot>

    <div class="py-10 bg-sage min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 px-5 py-3 bg-leaf/15 text-forest-dark rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6 flex flex-wrap gap-2">
                <a href="{{ route('admin.verifikasi-setoran.index') }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ !request('status') ? 'bg-forest text-white' : 'bg-white text-ink/60 border border-ink/10 hover:bg-ink/5' }}">
                    Semua
                </a>
                <a href="{{ route('admin.verifikasi-setoran.index', ['status' => 'pending']) }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'pending' ? 'bg-forest text-white' : 'bg-white text-ink/60 border border-ink/10 hover:bg-ink/5' }}">
                    Menunggu
                </a>
                <a href="{{ route('admin.verifikasi-setoran.index', ['status' => 'diverifikasi']) }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'diverifikasi' ? 'bg-forest text-white' : 'bg-white text-ink/60 border border-ink/10 hover:bg-ink/5' }}">
                    Diverifikasi
                </a>
                <a href="{{ route('admin.verifikasi-setoran.index', ['status' => 'ditolak']) }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'ditolak' ? 'bg-forest text-white' : 'bg-white text-ink/60 border border-ink/10 hover:bg-ink/5' }}">
                    Ditolak
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-sage/60">
                            <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Warga</th>
                            <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Tanggal</th>
                            <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Jenis</th>
                            <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Berat</th>
                            <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Poin</th>
                            <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Status</th>
                            <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($setoran as $item)
                            <tr class="border-t border-ink/5 hover:bg-sage/30 transition">
                                <td class="px-6 py-3 text-sm text-ink">{{ $item->user->name }}</td>
                                <td class="px-6 py-3 text-sm text-ink/60">{{ \Carbon\Carbon::parse($item->tanggal_setor)->format('d M Y') }}</td>
                                <td class="px-6 py-3 text-sm text-ink/70">{{ $item->jenisSampah->nama_sampah }}</td>
                                <td class="px-6 py-3 text-sm font-mono text-ink/70">{{ $item->berat_kg }} kg</td>
                                <td class="px-6 py-3 text-sm font-mono text-forest-dark font-semibold">{{ $item->total_poin }}</td>
                                <td class="px-6 py-3 text-sm">
                                    @if ($item->status === 'diverifikasi')
                                        <span class="px-2.5 py-1 bg-leaf/15 text-forest-dark rounded-full text-xs font-medium">Diverifikasi</span>
                                    @elseif ($item->status === 'ditolak')
                                        <span class="px-2.5 py-1 bg-red-50 text-red-700 rounded-full text-xs font-medium">Ditolak</span>
                                    @else
                                        <span class="px-2.5 py-1 bg-gold-light/40 text-gold rounded-full text-xs font-medium">Menunggu</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-sm space-x-3">
                                    @if ($item->status === 'pending')
                                        <form action="{{ route('admin.verifikasi-setoran.verifikasi', $item->id) }}"
                                              method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-forest font-medium hover:underline">Verifikasi</button>
                                        </form>
                                        <form action="{{ route('admin.verifikasi-setoran.tolak', $item->id) }}"
                                              method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-red-500 font-medium hover:underline">Tolak</button>
                                        </form>
                                    @else
                                        <span class="text-ink/30">&mdash;</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-sm text-center text-ink/40">
                                    Belum ada data setoran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
