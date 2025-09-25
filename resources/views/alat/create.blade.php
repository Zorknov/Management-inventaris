<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-indigo-600 dark:text-indigo-400 tracking-tight">
             Tambah Barang Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/70 dark:bg-gray-900/70 backdrop-blur-lg shadow-2xl sm:rounded-3xl p-10 border border-gray-200/50 dark:border-gray-700/50">
                
                <form action="{{ route('alat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
                    @csrf

                    <!-- Nama Barang -->
                    <div class="relative">
                         <label for="nama_barang"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                             Nama Barang
                        </label>
                        <input type="text" name="nama_barang" id="nama_barang" placeholder=" "
                            class="peer w-full rounded-2xl border border-gray-300 dark:border-gray-600 
                                   bg-transparent px-4 pt-3 pb-2 text-gray-900 dark:text-gray-100 
                                   placeholder-transparent focus:border-indigo-500 focus:ring-2 focus:ring-indigo-400
                                   focus:outline-none shadow-sm" required>
                       
                    </div>

                    <!-- Jumlah Barang -->
                    <div class="relative">
                        <label for="jumlah_barang"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                             Jumlah Barang
                        </label>
                        <input type="number" min="1" name="jumlah_barang" id="jumlah_barang" placeholder=" "
                            class="peer w-full rounded-2xl border border-gray-300 dark:border-gray-600 
                                   bg-transparent px-4 pt-3 pb-2 text-gray-900 dark:text-gray-100 
                                   placeholder-transparent focus:border-indigo-500 focus:ring-2 focus:ring-indigo-400
                                   shadow-sm" required>
                    </div>

                    <!-- Status -->
                    <div class="relative">
                        <label for="status_barang"
        class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">
        Status Barang
    </label>
    <select name="status_barang" id="status_barang"
        class="peer w-full rounded-2xl border border-gray-300 dark:border-gray-600 
               bg-white dark:bg-gray-800 px-4 pt-3 pb-2 
               text-gray-900 dark:text-gray-100
               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-400 shadow-sm" required>
        <option value="" disabled selected hidden>-- Pilih Status --</option>
        <option value="Baik" class="bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100"> Baik</option>
        <option value="Rusak" class="bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100"> Rusak</option>
    </select>
    
</div>

                    <!-- Upload Gambar -->
                    <div class="relative">
                        <input type="file" name="gambar" id="gambar" accept=".jpg, .jpeg, .png, .gif, .svg"
                            class="block w-full text-sm text-gray-900 dark:text-gray-100 
                                   border border-gray-300 dark:border-gray-600 rounded-2xl cursor-pointer
                                   bg-white/80 dark:bg-gray-800/80 shadow-sm 
                                   focus:border-indigo-500 focus:ring-2 focus:ring-indigo-400">
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Format: JPG, PNG, GIF | Max 2MB</p>
                    </div>

                    <!-- Tombol -->
                    <div class="flex justify-between">
                        <a href="{{ route('alat.index') }}" 
                            class="px-6 py-3 text-sm font-semibold text-gray-700 bg-gray-200 rounded-2xl 
                                   hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-100 dark:hover:bg-gray-600
                                   transition transform hover:scale-105">
                             Batal
                        </a>
                        <button type="submit"
    class="px-8 py-3 text-sm font-bold text-white rounded-2xl 
           bg-gradient-to-r from-blue-400 via-blue-600 to-blue-800 
           shadow-lg hover:shadow-blue-500/50 
           focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800
           transition transform hover:-translate-y-1 hover:scale-105">
    Simpan Produk
</button>

                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
