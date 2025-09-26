<x-app-layout>
    <x-slot name="header">
        <div class="relative overflow-hidden bg-gradient-to-r from-rose-100 via-pink-50 to-orange-50 dark:from-gray-800 dark:via-gray-700 dark:to-gray-800 rounded-2xl p-6 shadow-lg">
            <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/10 to-teal-500/10 rounded-2xl"></div>
            <div class="relative flex items-center space-x-3">
                <div class="p-2 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-xl shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <h2 class="font-bold text-2xl bg-gradient-to-r from-emerald-700 to-teal-600 bg-clip-text text-transparent">
                    Edit Barang
                </h2>
            </div>
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-gradient-to-br from-rose-200/30 to-pink-200/30 rounded-full blur-xl"></div>
            <div class="absolute -bottom-2 -left-2 w-16 h-16 bg-gradient-to-br from-emerald-200/30 to-teal-200/30 rounded-full blur-lg"></div>
        </div>
    </x-slot>

    <div class="py-12 min-h-screen bg-gradient-to-br from-rose-50 via-pink-25 to-orange-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="relative overflow-hidden bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm shadow-2xl sm:rounded-3xl border border-rose-100/50 dark:border-gray-700/50">
                <div class="absolute inset-0 bg-gradient-to-br from-rose-50/50 via-transparent to-emerald-50/30 dark:from-gray-800/50 dark:to-gray-700/30"></div>
                
                <div class="relative p-8">
                    {{-- Alert error --}}
                    @if ($errors->any())
                        <div class="mb-8 p-6 text-sm bg-gradient-to-r from-red-50 to-rose-50 border border-red-200 rounded-2xl shadow-lg dark:from-red-900/20 dark:to-rose-900/20 dark:border-red-800">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <svg class="w-5 h-5 text-red-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-red-800 dark:text-red-200 mb-2">Terdapat kesalahan:</h4>
                                    <ul class="list-disc list-inside space-y-1 text-red-700 dark:text-red-300">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf
                        @method('PUT')

                        {{-- Nama Barang --}}
                        <div class="group">
                            <label for="nama_barang" class="flex items-center space-x-2 mb-3 text-sm font-semibold text-gray-700 dark:text-gray-200">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <span>Nama Barang</span>
                            </label>
                            <div class="relative">
                                <input type="text" name="nama_barang" id="nama_barang"
                                       value="{{ old('nama_barang', $alat->nama_barang) }}"
                                       class="w-full px-4 py-4 text-gray-900 dark:text-white bg-white/70 dark:bg-gray-700/70 border border-rose-200 dark:border-gray-600 rounded-2xl shadow-lg backdrop-blur-sm
                                              focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 dark:focus:border-emerald-400 
                                              transition-all duration-300 group-hover:shadow-xl placeholder-gray-400"
                                       placeholder="Masukkan nama barang..."
                                       required>
                                <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/5 to-teal-500/5 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
                            </div>
                        </div>

                        {{-- Jumlah Barang --}}
                        <div class="group">
                            <label for="jumlah_barang" class="flex items-center space-x-2 mb-3 text-sm font-semibold text-gray-700 dark:text-gray-200">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                </svg>
                                <span>Jumlah Barang</span>
                            </label>
                            <div class="relative">
                                <input type="number" name="jumlah_barang" id="jumlah_barang"
                                       value="{{ old('jumlah_barang', $alat->jumlah_barang) }}"
                                       class="w-full px-4 py-4 text-gray-900 dark:text-white bg-white/70 dark:bg-gray-700/70 border border-rose-200 dark:border-gray-600 rounded-2xl shadow-lg backdrop-blur-sm
                                              focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 dark:focus:border-emerald-400 
                                              transition-all duration-300 group-hover:shadow-xl placeholder-gray-400"
                                       placeholder="Masukkan jumlah barang..."
                                       min="1"
                                       required>
                                <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/5 to-teal-500/5 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="group">
                            <label for="status_barang" class="flex items-center space-x-2 mb-3 text-sm font-semibold text-gray-700 dark:text-gray-200">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>Status Barang</span>
                            </label>
                            <div class="relative">
                                <select name="status_barang" id="status_barang"
                                        class="w-full px-4 py-4 text-gray-900 dark:text-white bg-white/70 dark:bg-gray-700/70 border border-rose-200 dark:border-gray-600 rounded-2xl shadow-lg backdrop-blur-sm
                                               focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 dark:focus:border-emerald-400 
                                               transition-all duration-300 group-hover:shadow-xl appearance-none cursor-pointer" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Baik" {{ old('status_barang', $alat->status_barang) == 'Baik' ? 'selected' : '' }}>✅ Baik</option>
                                    <option value="Rusak" {{ old('status_barang', $alat->status_barang) == 'Rusak' ? 'selected' : '' }}>❌ Rusak</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/5 to-teal-500/5 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
                            </div>
                        </div>

                        {{-- Gambar --}}
                        <div class="group">
                            <label for="gambar" class="flex items-center space-x-2 mb-3 text-sm font-semibold text-gray-700 dark:text-gray-200">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span>Upload Gambar</span>
                            </label>
                            
                            <div class="relative border-2 border-dashed border-rose-200 dark:border-gray-600 rounded-2xl p-6 bg-gradient-to-br from-rose-25 to-pink-25 dark:from-gray-800/50 dark:to-gray-700/50 hover:border-emerald-300 dark:hover:border-emerald-500 transition-all duration-300 group-hover:shadow-lg">
                                <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png,.gif,.svg"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                
                                <div class="text-center">
                                    <svg class="mx-auto h-12 w-12 text-emerald-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">
                                        <span class="font-semibold text-emerald-600">Klik untuk upload</span> atau drag & drop
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF, SVG hingga 10MB</p>
                                    <p class="text-xs text-amber-600 dark:text-amber-400 mt-2 font-medium">Biarkan kosong jika tidak ingin mengganti gambar</p>
                                </div>
                            </div>

                            @if($alat->gambar)
                                <div class="mt-6 p-4 bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-emerald-900/20 dark:to-teal-900/20 rounded-2xl border border-emerald-200 dark:border-emerald-800">
                                    <p class="text-sm font-semibold text-emerald-700 dark:text-emerald-300 mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        Gambar Saat Ini:
                                    </p>
                                    <div class="relative inline-block">
                                        <img src="{{ asset('storage/'.$alat->gambar) }}" alt="Gambar Barang"
                                             class="w-32 h-32 object-cover rounded-2xl shadow-lg border-2 border-white dark:border-gray-600 hover:scale-105 transition-transform duration-300">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent rounded-2xl"></div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Tombol --}}
                        <div class="flex flex-col sm:flex-row justify-end gap-4 pt-6 border-t border-rose-100 dark:border-gray-700">
                            <a href="{{ route('alat.index') }}" 
                               class="group relative overflow-hidden px-8 py-4 text-sm font-semibold text-gray-700 dark:text-gray-200 
                                      bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-600 
                                      rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 
                                      border border-gray-200 dark:border-gray-600 text-center">
                                <div class="absolute inset-0 bg-gradient-to-r from-gray-200 to-gray-300 dark:from-gray-600 dark:to-gray-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                <span class="relative flex items-center justify-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    <span>Batal</span>
                                </span>
                            </a>
                            
                            <button type="submit"
                                    class="group relative overflow-hidden px-8 py-4 text-sm font-bold text-white 
                                           bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 
                                           rounded-2xl shadow-lg hover:shadow-2xl transform hover:scale-105 
                                           transition-all duration-300 border border-emerald-500/20">
                                <div class="absolute inset-0 bg-gradient-to-r from-emerald-500 via-teal-500 to-cyan-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                <div class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                <span class="relative flex items-center justify-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span>Simpan Perubahan</span>
                                </span>
                                <div class="absolute -top-1 -right-1 w-3 h-3 bg-yellow-400 rounded-full animate-ping"></div>
                                <div class="absolute -top-1 -right-1 w-3 h-3 bg-yellow-500 rounded-full"></div>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Decorative elements --}}
                <div class="absolute -top-6 -right-6 w-32 h-32 bg-gradient-to-br from-rose-200/20 to-pink-200/20 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-4 -left-4 w-24 h-24 bg-gradient-to-br from-emerald-200/20 to-teal-200/20 rounded-full blur-xl"></div>
            </div>
        </div>
    </div>
</x-app-layout>
