<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-emerald-700 dark:text-emerald-400 tracking-tight">
            Tambah Barang Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-rose-50/90 to-orange-50/90 dark:from-gray-900/90 dark:to-gray-800/90 backdrop-blur-lg shadow-2xl sm:rounded-3xl p-10 border border-rose-200/50 dark:border-gray-700/50 relative overflow-hidden">
                
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-emerald-200/20 to-teal-200/20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-gradient-to-tr from-rose-200/20 to-pink-200/20 rounded-full blur-2xl"></div>
                
                <form action="{{ route('alat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8 relative z-10">
                    @csrf

                    <div class="relative group">
                        <label for="nama_barang"
                            class="block mb-3 text-sm font-semibold text-emerald-800 dark:text-emerald-300 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            Nama Barang
                        </label>
                         Updated input styling with warm focus colors and enhanced design 
                        <input type="text" name="nama_barang" id="nama_barang" placeholder="Masukkan nama barang..."
                            class="peer w-full rounded-2xl border-2 border-rose-200 dark:border-gray-600 
                                   bg-white/80 dark:bg-gray-800/80 px-5 py-4 text-gray-900 dark:text-gray-100 
                                   placeholder-gray-500 dark:placeholder-gray-400
                                   focus:border-emerald-500 focus:ring-4 focus:ring-emerald-200/50 dark:focus:ring-emerald-800/50
                                   focus:outline-none shadow-lg transition-all duration-300
                                   group-hover:shadow-xl group-hover:border-emerald-300" required>
                    </div>
                    <div class="relative group">
                        <label for="jumlah_barang"
                            class="block mb-3 text-sm font-semibold text-emerald-800 dark:text-emerald-300 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                            </svg>
                            Jumlah Barang
                        </label>
                        <input type="number" min="1" name="jumlah_barang" id="jumlah_barang" placeholder="0"
                            class="peer w-full rounded-2xl border-2 border-rose-200 dark:border-gray-600 
                                   bg-white/80 dark:bg-gray-800/80 px-5 py-4 text-gray-900 dark:text-gray-100 
                                   placeholder-gray-500 dark:placeholder-gray-400
                                   focus:border-emerald-500 focus:ring-4 focus:ring-emerald-200/50 dark:focus:ring-emerald-800/50
                                   shadow-lg transition-all duration-300
                                   group-hover:shadow-xl group-hover:border-emerald-300" required>
                    </div>

                    <div class="relative group">
                        <label for="status_barang"
                            class="block mb-3 text-sm font-semibold text-emerald-800 dark:text-emerald-300 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Status Barang
                        </label>     
                        <select name="status_barang" id="status_barang"
                            class="peer w-full rounded-2xl border-2 border-rose-200 dark:border-gray-600 
                                   bg-white/80 dark:bg-gray-800/80 px-5 py-4 
                                   text-gray-900 dark:text-gray-100
                                   focus:border-emerald-500 focus:ring-4 focus:ring-emerald-200/50 dark:focus:ring-emerald-800/50
                                   shadow-lg transition-all duration-300 cursor-pointer
                                   group-hover:shadow-xl group-hover:border-emerald-300" required>
                            <option value="" disabled selected hidden class="text-gray-500">-- Pilih Status --</option>
                            <option value="Baik" class="bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100">✅ Baik</option>
                            <option value="Rusak" class="bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100">⚠️ Rusak</option>
                        </select>
                    </div>

                    <div class="relative group">
                        <label for="gambar"
                            class="block mb-3 text-sm font-semibold text-emerald-800 dark:text-emerald-300 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Upload Gambar
                        </label>
                        <div class="relative">
                            <input type="file" name="gambar" id="gambar" accept=".jpg, .jpeg, .png, .gif, .svg"
                                class="block w-full text-sm text-gray-700 dark:text-gray-300 
                                       border-2 border-dashed border-rose-300 dark:border-gray-600 rounded-2xl cursor-pointer
                                       bg-rose-50/50 dark:bg-gray-800/50 p-6 shadow-lg
                                       hover:border-emerald-400 hover:bg-emerald-50/30 dark:hover:bg-emerald-900/20
                                       focus:border-emerald-500 focus:ring-4 focus:ring-emerald-200/50
                                       transition-all duration-300 group-hover:shadow-xl
                                       file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0
                                       file:text-sm file:font-semibold file:bg-emerald-600 file:text-white
                                       hover:file:bg-emerald-700 file:cursor-pointer">
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <div class="text-center">
                                    <svg class="mx-auto h-8 w-8 text-rose-400 dark:text-gray-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">Klik atau drag file ke sini</p>
                                </div>
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-gray-600 dark:text-gray-400 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Format: JPG, PNG, GIF, SVG | Maksimal 2MB
                        </p>
                    </div>
 
                    <div class="flex flex-col sm:flex-row gap-4 pt-6">
                        <a href="{{ route('alat.index') }}" 
                            class="flex-1 px-6 py-4 text-sm font-semibold text-gray-700 dark:text-gray-300
                                   bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-600
                                   rounded-2xl border-2 border-gray-300 dark:border-gray-600
                                   hover:from-gray-200 hover:to-gray-300 dark:hover:from-gray-600 dark:hover:to-gray-500
                                   transition-all duration-300 transform hover:scale-105 hover:shadow-lg
                                   text-center flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Batal
                        </a>
                        <button type="submit"
                            class="flex-1 px-8 py-4 text-sm font-bold text-white rounded-2xl 
                                   bg-gradient-to-r from-emerald-500 via-emerald-600 to-teal-600 
                                   shadow-xl hover:shadow-emerald-500/50 dark:shadow-emerald-800/50
                                   focus:ring-4 focus:ring-emerald-300 dark:focus:ring-emerald-800
                                   transition-all duration-300 transform hover:-translate-y-1 hover:scale-105
                                   hover:from-emerald-600 hover:via-emerald-700 hover:to-teal-700
                                   flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
