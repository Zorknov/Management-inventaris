<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 tracking-tight">
            {{ __(' Daftar Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-white/80 via-white/90 to-white/70 
                        dark:from-gray-900/70 dark:via-gray-800/80 dark:to-gray-900/70
                        backdrop-blur-md shadow-2xl sm:rounded-3xl p-8 border border-gray-200/50 dark:border-gray-700/50">

                {{-- Alert sukses --}}
                @if(session('success'))
                    <div class="mb-6 p-4 text-sm font-medium text-green-800 bg-green-100 rounded-xl 
                                dark:bg-green-800/60 dark:text-green-100 shadow-md">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                {{-- Header --}}
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Daftar Alat Olahraga</h2>
                    </div>

                    {{-- Tombol tambah --}}
                   <a href="{{ route('alat.create') }}"
   class="relative overflow-hidden text-white font-semibold rounded-xl text-sm px-6 py-3
          bg-gradient-to-r from-blue-600 via-indigo-600 to-cyan-500
          shadow-lg hover:shadow-xl hover:scale-105 transition duration-300 ease-in-out
          animate-gradient">
   
   <!-- Layer animasi shimmer biru -->
   <span class="absolute inset-0 bg-gradient-to-r from-cyan-400 via-blue-300 to-cyan-400 
                opacity-20 blur-md animate-shimmer"></span>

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
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-md">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gradient-to-r from-gray-100 to-gray-50 dark:from-gray-800 dark:to-gray-700 sticky top-0 z-10">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">No</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Nama</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Jumlah</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Gambar</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($alat as $a)
                                <tr class="hover:bg-violet-50 dark:hover:bg-gray-800/70 transition">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">{{ $a->nama_barang }}</td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">{{ $a->jumlah_barang }}</td>
                                    <td class="px-6 py-4">
                                        @if($a->status_barang === 'Baik')
                                            <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full 
                                                        dark:bg-green-900/70 dark:text-green-100">
                                                 Baik
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-red-700 bg-red-100 rounded-full 
                                                        dark:bg-red-900/70 dark:text-red-100">
                                                 Rusak
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <img src="{{ asset('storage/'.$a->gambar) }}"
                                            class="w-16 h-16 object-cover rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center gap-3">
                                            <a href="{{ route('alat.edit', $a->id) }}" 
                                               class="flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-indigo-600 border border-indigo-600 rounded-lg 
                                                      hover:bg-indigo-600 hover:text-white hover:scale-105 transition">
                                                 Edit
                                            </a>
                                            <form action="{{ route('alat.destroy', $a->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                    class="flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-red-600 border border-red-600 rounded-lg 
                                                           hover:bg-red-600 hover:text-white hover:scale-105 transition">
                                                     Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-400 dark:text-gray-500">
                                        Tidak ada data barang.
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
