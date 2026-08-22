<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Setor Sampah Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('setoran-sampah.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Sampah</label>
                        <select name="jenis_sampah_id" class="w-full border-gray-300 rounded shadow-sm">
                            <option value="">-- Pilih Jenis Sampah --</option>
                            @foreach ($jenisSampah as $item)
                                <option value="{{ $item->id }}" {{ old('jenis_sampah_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_sampah }} ({{ $item->poin_per_kg }} poin/kg)
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_sampah_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Berat (kg)</label>
                        <input type="number" step="0.1" name="berat_kg" value="{{ old('berat_kg') }}"
                               class="w-full border-gray-300 rounded shadow-sm">
                        @error('berat_kg')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Setor</label>
                        <input type="date" name="tanggal_setor" value="{{ old('tanggal_setor', date('Y-m-d')) }}"
                               class="w-full border-gray-300 rounded shadow-sm">
                        @error('tanggal_setor')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <p class="text-sm text-gray-500 mb-4">
                        Poin akan dihitung otomatis (berat × poin per kg) setelah setoran diverifikasi admin.
                    </p>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Kirim Setoran
                        </button>
                        <a href="{{ route('setoran-sampah.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
