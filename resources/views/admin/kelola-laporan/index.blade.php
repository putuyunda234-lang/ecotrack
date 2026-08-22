<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl text-ink tracking-tight">
            Kelola Laporan Lingkungan
        </h2>
    </x-slot>

    <div class="py-10 bg-sage min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 px-5 py-3 bg-leaf/15 text-forest-dark rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6 flex flex-wrap gap-2">
                <a href="{{ route('admin.kelola-laporan.index') }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ !request('status') ? 'bg-forest text-white' : 'bg-white text-ink/60 border border-ink/10 hover:bg-ink/5' }}">
                    Semua
                </a>
                <a href="{{ route('admin.kelola-laporan.index', ['status' => 'dilaporkan']) }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'dilaporkan' ? 'bg-forest text-white' : 'bg-white text-ink/60 border border-ink/10 hover:bg-ink/5' }}">
                    Dilaporkan
                </a>
                <a href="{{ route('admin.kelola-laporan.index', ['status' => 'diproses']) }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'diproses' ? 'bg-forest text-white' : 'bg-white text-ink/60 border border-ink/10 hover:bg-ink/5' }}">
                    Diproses
                </a>
                <a href="{{ route('admin.kelola-laporan.index', ['status' => 'selesai']) }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'selesai' ? 'bg-forest text-white' : 'bg-white text-ink/60 border border-ink/10 hover:bg-ink/5' }}">
                    Selesai
                </a>
            </div>

            <div class="space-y-4">
                @forelse ($laporan as $item)
                    <div class="bg-white rounded-xl shadow-sm border-l-4 {{ $item->status === 'selesai' ? 'border-forest-light' : ($item->status === 'diproses' ? 'border-gold' : 'border-ink/15') }} p-6">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h3 class="font-display text-lg text-ink">{{ $item->judul }}</h3>
                                <p class="text-sm text-ink/50">Oleh: {{ $item->user->name }} &middot; {{ $item->lokasi }}</p>
                                <p class="text-xs text-ink/35 font-mono mt-1">{{ $item->created_at->format('d M Y, H:i') }}</p>
                            </div>
                            @if ($item->status === 'selesai')
                                <span class="px-2.5 py-1 bg-leaf/15 text-forest-dark rounded-full text-xs font-medium">Selesai</span>
                            @elseif ($item->status === 'diproses')
                                <span class="px-2.5 py-1 bg-gold-light/40 text-gold rounded-full text-xs font-medium">Diproses</span>
                            @else
                                <span class="px-2.5 py-1 bg-ink/5 text-ink/60 rounded-full text-xs font-medium">Dilaporkan</span>
                            @endif
                        </div>

                        <p class="text-ink/70 text-sm mb-3 leading-relaxed">{{ $item->deskripsi }}</p>

                        @if ($item->foto)
                            <img src="{{ Storage::url($item->foto) }}" alt="Foto laporan"
                                 class="mb-4 rounded-lg max-h-48 object-cover">
                        @endif

                        <form action="{{ route('admin.kelola-laporan.update-status', $item->id) }}" method="POST"
                              class="flex gap-2 items-center">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="border-gray-300 rounded-lg shadow-sm text-sm focus:border-forest focus:ring-forest">
                                <option value="dilaporkan" {{ $item->status === 'dilaporkan' ? 'selected' : '' }}>Dilaporkan</option>
                                <option value="diproses" {{ $item->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $item->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            <button type="submit"
                                    class="px-4 py-1.5 bg-forest text-white rounded-full hover:bg-forest-dark transition text-sm font-medium">
                                Update Status
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="bg-white rounded-xl shadow-sm p-8 text-center text-ink/40 text-sm">
                        Belum ada laporan masuk.
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
