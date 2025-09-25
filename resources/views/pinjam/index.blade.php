<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-white/80 via-white/90 to-white/70 
                        dark:from-gray-900/70 dark:via-gray-800/80 dark:to-gray-900/70
                        backdrop-blur-md shadow-2xl sm:rounded-3xl p-8 border border-gray-200/50 dark:border-gray-700/50">

                {{-- Alert sukses --}}
                @if(session('success'))
                    <div class="mb-6 flex items-center p-4 text-sm font-medium text-green-800 bg-green-100 rounded-xl dark:bg-green-800 dark:text-green-100 animate-fade-in">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                {{-- Header --}}
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 tracking-tight flex items-center gap-2">
                             Daftar Pinjam
                        </h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Kelola semua barang laboratorium dengan mudah dan teratur.
                        </p>
                    </div>
                </div>

                {{-- Tabel --}}
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-lg">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="bg-gradient-to-r from-indigo-100 to-blue-100 dark:from-gray-800 dark:to-gray-900">
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-indigo-700 dark:text-gray-300">No</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-indigo-700 dark:text-gray-300">Nama Peminjaman</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-indigo-700 dark:text-gray-300">Nama Barang</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-indigo-700 dark:text-gray-300">Jumlah</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-indigo-700 dark:text-gray-300">Tanggal Pinjam</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-indigo-700 dark:text-gray-300">Tanggal Kembali</th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider text-indigo-700 dark:text-gray-300">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($pinjam as $p)
                                <tr class="hover:bg-blue-50 dark:hover:bg-gray-800 transition duration-300 ease-in-out hover:scale-[1.01] animate-fade-in-up">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 text-gray-800 dark:text-gray-200">{{ $p->nama_peminjam }}</td>
                                    <td class="px-6 py-4 text-gray-800 dark:text-gray-200">{{ $p->nama_barang }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                     bg-indigo-100 text-indigo-700 dark:bg-indigo-800 dark:text-indigo-200">
                                            {{ $p->jumlah_barang }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-800 dark:text-gray-200">{{ $p->tanggal_pinjam }}</td>
                                    <td class="px-6 py-4 text-gray-800 dark:text-gray-200">{{ $p->tanggal_kembali }}</td>
                                    <td class="px-6 py-4 flex gap-2 justify-center">
                                        {{-- Approve --}}
                                        <form action="#" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 text-xs font-semibold rounded-lg bg-green-500 text-white hover:bg-green-600 transition">
                                                 Approve
                                            </button>
                                        </form>
                                        {{-- Decline --}}
                                        <form action="#" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 text-xs font-semibold rounded-lg bg-red-500 text-white hover:bg-red-600 transition">
                                                 Decline
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-400 dark:text-gray-500 italic">
                                        Tidak ada data barang 📭
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $pinjam->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Animasi --}}
    <style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fade-in-up {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.5s ease-out;
    }
    .animate-fade-in-up {
        animation: fade-in-up 0.4s ease-out;
    }
    </style>
</x-app-layout>
