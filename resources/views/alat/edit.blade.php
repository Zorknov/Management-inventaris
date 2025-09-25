<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            ✏️ Edit Barang
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-lg sm:rounded-2xl p-8">

                {{-- Alert error --}}
                @if ($errors->any())
                    <div class="mb-6 p-4 text-sm text-red-700 bg-red-100 rounded-xl dark:bg-red-900 dark:text-red-100">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Nama Barang --}}
                    <div>
                        <label for="nama_barang" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                            Nama Barang
                        </label>
                        <input type="text" name="nama_barang" id="nama_barang"
                               value="{{ old('nama_barang', $alat->nama_barang) }}"
                               class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white 
                                      focus:ring-indigo-500 focus:border-indigo-500 transition"
                               required>
                    </div>

                    <div>
                        <label for="jumlah_barang" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                            Jumlah Barang
                        </label>
                        <input type="text" name="jumlah_barang" id="jumlah_barang"
                               value="{{ old('jumlah_barang', $alat->jumlah_barang) }}"
                               class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white 
                                      focus:ring-indigo-500 focus:border-indigo-500 transition"
                               required>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label for="status" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                            Status
                        </label>
                        <select name="status_barang" id="status_barang"
                                class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white 
                                       focus:ring-indigo-500 focus:border-indigo-500 transition" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Baik" {{ old('status', $alat->status) == 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Rusak" {{ old('status', $alat->status) == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                    </div>

                    {{-- Gambar --}}
                    <div>
                        <label for="gambar" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                            Upload Gambar
                        </label>
                        <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png,.gif,.svg"
                               class="block w-full text-sm text-gray-900 border border-gray-300 rounded-xl cursor-pointer bg-gray-50 
                                      dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-100 focus:outline-none">
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Biarkan kosong jika tidak ingin mengganti.</p>

                        @if($alat->gambar)
                            <div class="mt-3">
                                <img src="{{ asset('storage/'.$alat->gambar) }}" alt="Gambar Barang"
                                     class="w-24 h-24 object-cover rounded-lg shadow border border-gray-200 dark:border-gray-600">
                            </div>
                        @endif
                    </div>

                    {{-- Tombol --}}
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('alat.index') }}" 
                           class="px-5 py-2.5 text-sm font-medium text-gray-600 bg-gray-200 rounded-xl hover:bg-gray-300 
                                  dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="relative overflow-hidden text-white font-semibold rounded-xl text-sm px-6 py-3
          bg-gradient-to-r from-blue-600 via-indigo-600 to-cyan-500
          shadow-lg hover:shadow-xl hover:scale-105 transition duration-300 ease-in-out
          animate-gradient">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
