<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Buat Laporan Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('laporan-lingkungan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Laporan</label>
                        <input type="text" name="judul" value="{{ old('judul') }}"
                               placeholder="Contoh: Tumpukan sampah di pinggir jalan"
                               class="w-full border-gray-300 rounded shadow-sm">
                        @error('judul')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" rows="4"
                                  placeholder="Jelaskan kondisi yang kamu temukan..."
                                  class="w-full border-gray-300 rounded shadow-sm">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi</label>
                        <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                               placeholder="Contoh: Jl. Merdeka No. 12, dekat pasar"
                               class="w-full border-gray-300 rounded shadow-sm">
                        @error('lokasi')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto (opsional)</label>
                        <input type="file" name="foto" accept="image/*"
                               class="w-full border-gray-300 rounded shadow-sm">
                        <p class="text-sm text-gray-400 mt-1">Maksimal 2MB, format gambar (JPG/PNG).</p>
                        @error('foto')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Kirim Laporan
                        </button>
                        <a href="{{ route('laporan-lingkungan.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
