<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan Lingkungan Saya
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <a href="{{ route('laporan-lingkungan.create') }}"
                   class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    + Buat Laporan Baru
                </a>

                <div class="space-y-4">
                    @forelse ($laporan as $item)
                        <div class="border rounded p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-lg">{{ $item->judul }}</h3>
                                    <p class="text-sm text-gray-500">{{ $item->lokasi }}</p>
                                    <p class="text-sm text-gray-400">
                                        {{ $item->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>
                                <div>
                                    @if ($item->status === 'selesai')
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">Selesai</span>
                                    @elseif ($item->status === 'diproses')
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-sm">Diproses</span>
                                    @else
                                        <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded text-sm">Dilaporkan</span>
                                    @endif
                                </div>
                            </div>
                            <p class="text-gray-700 mt-2">{{ Str::limit($item->deskripsi, 150) }}</p>
                            @if ($item->foto)
                                <img src="{{ Storage::url($item->foto) }}" alt="Foto laporan"
                                     class="mt-3 rounded max-h-48 object-cover">
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">Belum ada laporan yang kamu buat.</p>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
