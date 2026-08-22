<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Riwayat Setoran Sampah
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

                <div class="mb-4 p-4 bg-blue-50 rounded flex justify-between items-center">
                    <span class="text-gray-700">Total Poin Terkumpul (terverifikasi):</span>
                    <span class="text-2xl font-bold text-blue-700">{{ $totalPoin }}</span>
                </div>

                <a href="{{ route('setoran-sampah.create') }}"
                   class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    + Setor Sampah Baru
                </a>

                <table class="w-full border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50">
                            <th class="text-left p-3">Tanggal</th>
                            <th class="text-left p-3">Jenis Sampah</th>
                            <th class="text-left p-3">Berat (kg)</th>
                            <th class="text-left p-3">Poin</th>
                            <th class="text-left p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($setoran as $item)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3">{{ \Carbon\Carbon::parse($item->tanggal_setor)->format('d M Y') }}</td>
                                <td class="p-3">{{ $item->jenisSampah->nama_sampah }}</td>
                                <td class="p-3">{{ $item->berat_kg }}</td>
                                <td class="p-3">{{ $item->total_poin }}</td>
                                <td class="p-3">
                                    @if ($item->status === 'diverifikasi')
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">Diverifikasi</span>
                                    @elseif ($item->status === 'ditolak')
                                        <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-sm">Ditolak</span>
                                    @else
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-sm">Menunggu</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-3 text-center text-gray-500">
                                    Belum ada riwayat setoran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
