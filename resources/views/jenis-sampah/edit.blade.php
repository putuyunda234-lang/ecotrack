<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl text-ink tracking-tight">
            Edit Jenis Sampah
        </h2>
    </x-slot>

    <div class="py-10 bg-sage min-h-screen">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm p-8">

                <form action="{{ route('jenis-sampah.update', $jenisSampah->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-ink/70 mb-1">Nama Sampah</label>
                        <input type="text" name="nama_sampah"
                               value="{{ old('nama_sampah', $jenisSampah->nama_sampah) }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:border-forest focus:ring-forest">
                        @error('nama_sampah')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-ink/70 mb-1">Poin per Kg</label>
                        <input type="number" name="poin_per_kg"
                               value="{{ old('poin_per_kg', $jenisSampah->poin_per_kg) }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:border-forest focus:ring-forest">
                        @error('poin_per_kg')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-5 py-2.5 bg-forest text-white rounded-full text-sm font-medium hover:bg-forest-dark transition">
                            Update
                        </button>
                        <a href="{{ route('jenis-sampah.index') }}"
                           class="px-5 py-2.5 bg-white text-ink/60 border border-ink/10 rounded-full text-sm font-medium hover:bg-ink/5 transition">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
