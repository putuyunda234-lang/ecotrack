<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl text-ink tracking-tight">
            Kelola Jenis Sampah
        </h2>
    </x-slot>

    <div class="py-10 bg-sage min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 px-5 py-3 bg-leaf/15 text-forest-dark rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex items-center justify-between mb-6">
                <p class="text-ink/60 text-sm">Atur daftar jenis sampah beserta poin per kilogramnya.</p>
                <a href="{{ route('jenis-sampah.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-forest text-white rounded-full text-sm font-medium hover:bg-forest-dark transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    Tambah Jenis Sampah
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-sage/60">
                            <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Nama Sampah</th>
                            <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Poin per Kg</th>
                            <th class="text-left px-6 py-3 text-xs font-semibold uppercase tracking-wider text-ink/50">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jenisSampah as $item)
                            <tr class="border-t border-ink/5 hover:bg-sage/30 transition">
                                <td class="px-6 py-3 text-sm text-ink">{{ $item->nama_sampah }}</td>
                                <td class="px-6 py-3 text-sm font-mono text-ink/70">{{ $item->poin_per_kg }}</td>
                                <td class="px-6 py-3 text-sm space-x-3">
                                    <a href="{{ route('jenis-sampah.edit', $item->id) }}"
                                       class="text-forest font-medium hover:underline">Edit</a>
                                    <form action="{{ route('jenis-sampah.destroy', $item->id) }}"
                                          method="POST" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus {{ $item->nama_sampah }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 font-medium hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-sm text-center text-ink/40">
                                    Belum ada data jenis sampah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
