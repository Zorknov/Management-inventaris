<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 dark:bg-gray-900 dark:text-gray-100">

    <!-- Navbar -->
    <header class="fixed w-full z-50 bg-white/80 dark:bg-gray-800/80 backdrop-blur-md shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-xl font-bold text-indigo-600 dark:text-indigo-400">
                🏋️ Alat Olahraga
            </a>
            <a href="#produk" 
               class="hidden md:inline-flex px-4 py-2 text-sm font-semibold rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 text-white hover:opacity-90 transition">
                Lihat Produk
            </a>
        </div>
    </header>

    <!-- Hero -->
    <section class="h-screen flex items-center justify-center text-center bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-700 text-white px-6">
        <div class="max-w-2xl">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4 leading-tight">
                Pinjam Alat Olahraga <span class="text-yellow-300">Mudah</span>
            </h1>
            <p class="text-lg mb-6 opacity-90">Temukan koleksi alat olahraga terbaik tanpa harus membeli, langsung pinjam kapan saja ✨</p>
            <a href="#produk" class="px-6 py-3 rounded-lg bg-white text-indigo-700 font-semibold shadow-md hover:shadow-lg hover:scale-105 transition">
                🚀 Mulai Pinjam
            </a>
        </div>
    </section>

    <!-- Produk -->
    <section id="produk" class="py-20 max-w-7xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-14 text-gray-800 dark:text-gray-100">Koleksi Produk</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @forelse($alat as $a)
                <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-md hover:shadow-xl transition transform hover:-translate-y-2 duration-300 overflow-hidden">
                    @if($a->gambar)
                        <img src="{{ asset('storage/'.$a->gambar) }}" 
                             alt="{{ $a->nama_barang }}" 
                             class="w-full h-44 object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <div class="w-full h-44 flex items-center justify-center bg-gray-200 dark:bg-gray-700 text-gray-500">
                            No Image
                        </div>
                    @endif
                    <div class="p-5">
                        <h3 class="font-bold text-lg text-gray-800 dark:text-gray-100">{{ $a->nama_barang }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Jumlah: {{ $a->jumlah_barang }}</p>
                        <a href="{{ route('pinjam.create') }}" 
                           class="block w-full text-center py-2.5 rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold hover:opacity-90 transition">
                            Pinjam Sekarang
                        </a>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-gray-500 dark:text-gray-400">Belum ada produk tersedia 🙏</p>
            @endforelse
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-6 border-t border-gray-200 dark:border-gray-700 bg-white/70 dark:bg-gray-800/70 backdrop-blur-md text-center text-sm text-gray-600 dark:text-gray-400">
        &copy; {{ date('Y') }} Rafif Hazel. All rights reserved.
    </footer>

</body>
</html>
