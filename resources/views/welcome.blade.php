<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
     <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'rose-cream': '#fdf2f8',
                        'warm-pink': '#fce7f3',
                        'soft-rose': '#f9a8d4',
                        'deep-green': '#065f46',
                        'forest-green': '#047857',
                        'sage-green': '#10b981',
                        'cream': '#fefcfb',
                        'warm-gray': '#78716c'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-rose-cream text-gray-800 font-sans">

    <header class="fixed w-full z-50 bg-cream/90 backdrop-blur-lg shadow-sm border-b border-warm-pink">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-2xl font-bold text-deep-green flex items-center gap-2">
                <div class="w-8 h-8 bg-gradient-to-br from-forest-green to-sage-green rounded-full flex items-center justify-center">
                    <span class="text-white text-sm font-bold">S</span>
                </div>
                SportRent
            </a>
            <nav class="hidden md:flex items-center gap-8">
                <a href="#tentang" class="text-warm-gray hover:text-deep-green transition-colors font-medium">Tentang</a>
                <a href="#produk" class="text-warm-gray hover:text-deep-green transition-colors font-medium">Produk</a>
                <a href="#kontak" class="text-warm-gray hover:text-deep-green transition-colors font-medium">Kontak</a>
                <a href="#produk" 
                   class="px-6 py-2.5 bg-gradient-to-r from-forest-green to-sage-green text-white font-semibold rounded-full hover:shadow-lg hover:scale-105 transition-all duration-300">
                    Mulai Pinjam
                </a>
            </nav>
        </div>
    </header>

    <section class="min-h-screen flex items-center justify-center relative overflow-hidden"> 
        <div class="absolute inset-0 bg-gradient-to-br from-rose-cream via-warm-pink to-soft-rose opacity-60"></div>
        <div class="absolute top-20 left-10 w-32 h-32 bg-sage-green/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-40 h-40 bg-forest-green/10 rounded-full blur-3xl"></div>
        
        <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
            <div class="mb-8">
                <span class="inline-block px-4 py-2 bg-white/80 text-deep-green font-semibold rounded-full text-sm mb-6 shadow-sm">
                    🏃‍♂️ Platform Pinjam Alat Olahraga Terpercaya
                </span>
            </div>
            <h1 class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
                <span class="text-deep-green">Olahraga</span>
                <span class="text-forest-green block">Tanpa Batas</span>
            </h1>
            <p class="text-xl md:text-2xl text-warm-gray mb-8 max-w-2xl mx-auto leading-relaxed">
                Akses ribuan peralatan olahraga berkualitas tinggi kapan saja, di mana saja. Mulai dari fitness hingga olahraga ekstrem.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="#produk" 
                   class="px-8 py-4 bg-gradient-to-r from-forest-green to-sage-green text-white font-bold rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center gap-2">
                    <span>Jelajahi Produk</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
                <a href="#tentang" 
                   class="px-8 py-4 bg-white/80 text-deep-green font-bold rounded-full shadow-md hover:shadow-lg hover:scale-105 transition-all duration-300 border border-warm-pink">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold text-deep-green mb-2">500+</div>
                    <div class="text-warm-gray font-medium">Alat Tersedia</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold text-forest-green mb-2">1000+</div>
                    <div class="text-warm-gray font-medium">Pengguna Aktif</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold text-sage-green mb-2">24/7</div>
                    <div class="text-warm-gray font-medium">Layanan</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold text-deep-green mb-2">98%</div>
                    <div class="text-warm-gray font-medium">Kepuasan</div>
                </div>
            </div>
        </div>
    </section>

    <section id="produk" class="py-20 bg-gradient-to-b from-white to-rose-cream">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-deep-green mb-4">Koleksi Peralatan</h2>
                <p class="text-xl text-warm-gray max-w-2xl mx-auto">Temukan berbagai peralatan olahraga berkualitas tinggi untuk mendukung aktivitas sehat Anda</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($alat as $a)
                    <div class="group bg-white rounded-3xl shadow-sm hover:shadow-xl transition-all duration-500 overflow-hidden border border-warm-pink/20 hover:border-sage-green/30">
                        @if($a->gambar)
                            <div class="relative overflow-hidden">
                                <img src="{{ asset('storage/'.$a->gambar) }}" 
                                     alt="{{ $a->nama_barang }}" 
                                     class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>
                        @else
                            <div class="w-full h-48 flex items-center justify-center bg-gradient-to-br from-warm-pink to-soft-rose text-deep-green">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        @endif
                        
                        <div class="p-6">
                            <h3 class="font-bold text-lg text-deep-green mb-2 group-hover:text-forest-green transition-colors">
                                {{ $a->nama_barang }}
                            </h3>
                            <div class="flex items-center gap-2 mb-4">
                                <span class="text-sm text-warm-gray">Tersedia:</span>
                                <span class="px-2 py-1 bg-sage-green/10 text-sage-green text-sm font-semibold rounded-full">
                                    {{ $a->jumlah_barang }} unit
                                </span>
                            </div>
                            <a href="{{ route('pinjam.create') }}" 
                               class="block w-full text-center py-3 bg-gradient-to-r from-forest-green to-sage-green text-white font-semibold rounded-2xl hover:shadow-lg hover:scale-105 transition-all duration-300">
                                Pinjam Sekarang
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16">
                        <div class="w-24 h-24 bg-warm-pink rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-12 h-12 text-deep-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                        </div>
                        <p class="text-xl text-warm-gray">Produk sedang dalam persiapan</p>
                        <p class="text-warm-gray mt-2">Segera hadir dengan koleksi lengkap!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="tentang" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl md:text-5xl font-bold text-deep-green mb-6">
                        Mengapa Memilih SportRent?
                    </h2>
                    <p class="text-xl text-warm-gray mb-8 leading-relaxed">
                        Kami memahami bahwa olahraga adalah investasi untuk kesehatan. Dengan SportRent, Anda dapat mengakses peralatan berkualitas tanpa harus mengeluarkan biaya besar untuk membeli.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-6 h-6 bg-sage-green rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-deep-green mb-1">Kualitas Terjamin</h3>
                                <p class="text-warm-gray">Semua peralatan melalui inspeksi ketat dan perawatan berkala</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-6 h-6 bg-sage-green rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-deep-green mb-1">Fleksibel & Mudah</h3>
                                <p class="text-warm-gray">Sistem peminjaman yang mudah dengan durasi fleksibel</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-6 h-6 bg-sage-green rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-deep-green mb-1">Harga Terjangkau</h3>
                                <p class="text-warm-gray">Nikmati olahraga premium dengan biaya yang ramah di kantong</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-sage-green/20 to-forest-green/20 rounded-3xl transform rotate-3"></div>
                    <div class="relative bg-white rounded-3xl p-8 shadow-xl border border-warm-pink/20">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-forest-green to-sage-green rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-deep-green mb-4">Siap Memulai?</h3>
                            <p class="text-warm-gray mb-6">Bergabunglah dengan ribuan pengguna yang sudah merasakan kemudahan SportRent</p>
                            <a href="#produk" 
                               class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-forest-green to-sage-green text-white font-semibold rounded-full hover:shadow-lg hover:scale-105 transition-all duration-300">
                                Mulai Sekarang
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer id="kontak" class="py-12 bg-deep-green text-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-gradient-to-br from-sage-green to-forest-green rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-bold">S</span>
                        </div>
                        <span class="text-xl font-bold">SportRent</span>
                    </div>
                    <p class="text-green-100 leading-relaxed">
                        Platform terpercaya untuk menyewa peralatan olahraga berkualitas tinggi dengan harga terjangkau.
                    </p>
                </div>
                <div>
                    <h3 class="font-semibold mb-4">Layanan</h3>
                    <ul class="space-y-2 text-green-100">
                        <li><a href="#" class="hover:text-white transition-colors">Pinjam Alat</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Konsultasi</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Perawatan</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Bantuan</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold mb-4">Kontak</h3>
                    <ul class="space-y-2 text-green-100">
                        <li>📧 info@sportrent.com</li>
                        <li>📱 +62 812-3456-7890</li>
                        <li>📍 Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-green-800 pt-8 text-center text-green-100">
                <p>&copy; {{ date('Y') }} SportRent. Semua hak dilindungi undang-undang.</p>
            </div>
        </div>
    </footer>

</body>
</html>
