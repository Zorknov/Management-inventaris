<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-rose-800 dark:text-rose-200 tracking-tight">
            {{ __(' Daftar Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Updated background to warm rose-cream gradient -->
            <div class="bg-gradient-to-br from-rose-50/90 via-cream-50/95 to-rose-100/80 
                        dark:from-rose-900/20 dark:via-rose-800/30 dark:to-rose-900/20
                        backdrop-blur-md shadow-2xl sm:rounded-3xl p-8 border border-rose-200/50 dark:border-rose-700/50">

                {{-- Alert sukses --}}
                @if(session('success'))
                    <!-- Updated success alert to warm green colors -->
                    <div class="mb-6 p-4 text-sm font-medium text-emerald-800 bg-emerald-100 rounded-xl 
                                dark:bg-emerald-800/60 dark:text-emerald-100 shadow-md border border-emerald-200">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                {{-- Header --}}
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
                    <div>
                        <!-- Updated header text color to warm rose -->
                        <h2 class="text-2xl font-bold text-rose-800 dark:text-rose-100">Daftar Alat Olahraga</h2>
                        <p class="text-rose-600 dark:text-rose-300 mt-1">Kelola inventaris peralatan olahraga</p>
                    </div>

                    {{-- Tombol tambah --}}
                    <!-- Updated button to warm emerald gradient with enhanced styling -->
                    <a href="{{ route('alat.create') }}"
                       class="relative overflow-hidden text-white font-semibold rounded-xl text-sm px-6 py-3
                              bg-gradient-to-r from-emerald-600 via-emerald-700 to-teal-600
                              shadow-lg hover:shadow-xl hover:scale-105 transition duration-300 ease-in-out
                              border border-emerald-500/20">
                       
                       <!-- Layer animasi shimmer emerald -->
                       <span class="absolute inset-0 bg-gradient-to-r from-emerald-400 via-teal-300 to-emerald-400 
                                    opacity-20 blur-md animate-pulse"></span>

                       <!-- Icon -->
                       <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-4 h-4 mr-2 inline-block relative z-10" 
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                 d="M12 4v16m8-8H4"/>
                       </svg>

                       <!-- Text -->
                       <span class="relative z-10">Tambah Barang</span>
                    </a>
                </div>

                {{-- Tabel --}}
                <!-- Updated table styling to warm rose theme -->
                <div class="overflow-x-auto rounded-xl border border-rose-200 dark:border-rose-700 shadow-md">
                    <table class="min-w-full text-sm">
                        <!-- Updated table header to warm rose gradient -->
                        <thead class="bg-gradient-to-r from-rose-100 to-rose-50 dark:from-rose-800 dark:to-rose-700 sticky top-0 z-10">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-rose-700 dark:text-rose-300">No</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-rose-700 dark:text-rose-300">Nama</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-rose-700 dark:text-rose-300">Jumlah</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-rose-700 dark:text-rose-300">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-rose-700 dark:text-rose-300">Gambar</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wide text-rose-700 dark:text-rose-300">Aksi</th>
                            </tr>
                        </thead>
                        <!-- Updated table body with warm hover effects -->
                        <tbody class="divide-y divide-rose-200 dark:divide-rose-700">
                            @forelse ($alat as $a)
                                <tr class="hover:bg-rose-50 dark:hover:bg-rose-800/20 transition duration-200">
                                    <td class="px-6 py-4 font-medium text-rose-900 dark:text-rose-100">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 font-medium text-rose-900 dark:text-rose-100">{{ $a->nama_barang }}</td>
                                    <td class="px-6 py-4 font-medium text-rose-900 dark:text-rose-100">{{ $a->jumlah_barang }}</td>
                                    <td class="px-6 py-4">
                                        @if($a->status_barang === 'Baik')
                                            <!-- Enhanced status badge with icon -->
                                            <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium text-emerald-800 bg-emerald-100 rounded-full 
                                                        dark:bg-emerald-900/70 dark:text-emerald-100 border border-emerald-200">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                Baik
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium text-red-700 bg-red-100 rounded-full 
                                                        dark:bg-red-900/70 dark:text-red-100 border border-red-200">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                                </svg>
                                                Rusak
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <!-- Enhanced image styling with warm border -->
                                        <img src="{{ asset('storage/'.$a->gambar) }}"
                                            class="w-16 h-16 object-cover rounded-lg shadow-md border-2 border-rose-200 dark:border-rose-700 hover:scale-110 transition duration-200">
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center gap-3">
                                            <!-- Updated action buttons to warm color scheme -->
                                            <a href="{{ route('alat.edit', $a->id) }}" 
                                               class="flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-emerald-700 border border-emerald-600 rounded-lg 
                                                      hover:bg-emerald-600 hover:text-white hover:scale-105 transition duration-200 shadow-sm">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                Edit
                                            </a>
                                            <form action="{{ route('alat.destroy', $a->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                    class="flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-red-600 border border-red-600 rounded-lg 
                                                           hover:bg-red-600 hover:text-white hover:scale-105 transition duration-200 shadow-sm">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <!-- Updated empty state styling -->
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <svg class="w-12 h-12 text-rose-300 dark:text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                            </svg>
                                            <p class="text-rose-400 dark:text-rose-500 font-medium">Tidak ada data barang</p>
                                            <p class="text-rose-300 dark:text-rose-600 text-sm">Mulai dengan menambahkan peralatan olahraga baru</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    <div class="flex justify-center">
                        {{ $alat->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
