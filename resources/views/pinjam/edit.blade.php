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

                <form action="{{ route('pinjam.update', $pinjam->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Nama Barang --}}
                    <div>
                        <label for="nama_peminjam" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                            Nama Peminjam
                        </label>
                        <input type="text" name="nama_peminjam" id="nama_peminjam"
                               value="{{ old('nama_peminjam', $pinjam->nama_peminjam) }}"
                               class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white 
                                      focus:ring-indigo-500 focus:border-indigo-500 transition"
                               required>
                    </div>

                    <div>
                        <label for="jumlah_barang" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                            Jumlah Barang
                        </label>
                        <input type="text" name="jumlah_barang" id="jumlah_barang"
                               value="{{ old('jumlah_barang', $pinjam->jumlah_barang) }}"
                               class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white 
                                      focus:ring-indigo-500 focus:border-indigo-500 transition"
                               required>
                    </div>

                    <div class="mb-4">
                <label for="tanggal_pinjam" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
                    Tanggal Pinjam
                </label>
                <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
                       value="{{ old('tanggal_pinjam', $pinjam->tanggal_pinjam) }}"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 
                              dark:bg-gray-700 dark:text-white" required>
                @error('tanggal_pinjam')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal Kembali --}}
            <div class="mb-4">
                <label for="tanggal_kembali" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
                    Tanggal Kembali
                </label>
                <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                       value="{{ old('tanggal_kembali', $pinjam->tanggal_kembali) }}"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 
                              dark:bg-gray-700 dark:text-white" required>
                @error('tanggal_kembali')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
                    {{-- Tombol --}}
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('alat.index') }}" 
                           class="px-5 py-2.5 text-sm font-medium text-gray-600 bg-gray-200 rounded-xl hover:bg-gray-300 
                                  dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-indigo-500 
                                       rounded-xl shadow hover:opacity-90 transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
