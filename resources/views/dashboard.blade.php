<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-rose-800 dark:text-rose-200 tracking-tight">
            {{ __(' Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-14 bg-gradient-to-br from-rose-50 via-cream-50 to-orange-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Container --}}
            <div id="dashboard-grid" 
                 class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 opacity-0 translate-y-6 transition-all duration-700 ease-out">
                
                {{-- Barang --}}
                @foreach ($alat as $a)
                    <div class="group relative bg-gradient-to-br from-rose-50 via-cream-50 to-orange-50 
                                dark:from-gray-900 dark:via-gray-800 dark:to-gray-900
                                rounded-2xl shadow-lg border border-rose-200/70 dark:border-gray-700/50
                                p-6 hover:scale-[1.02] hover:shadow-xl transition duration-300 ease-in-out
                                backdrop-blur-sm">

                        {{-- Decorative Element --}}
                        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-rose-200/20 to-orange-200/20 rounded-bl-full"></div>

                        {{-- Icon --}}
                        <div class="absolute top-4 right-4 z-10">
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full shadow-md
                                {{ $a->status_barang === 'Baik' 
                                    ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-700 dark:text-emerald-100 border-2 border-emerald-200'
                                    : 'bg-rose-100 text-rose-700 dark:bg-rose-700 dark:text-rose-100 border-2 border-rose-200' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    @if($a->status_barang === 'Baik')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    @endif
                                </svg>
                            </span>
                        </div>

                        {{-- Equipment Icon --}}
                        <div class="mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-rose-200 to-orange-200 rounded-xl flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-rose-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Nama Barang --}}
                        <h3 class="text-lg font-bold text-rose-800 dark:text-rose-200 mb-2 relative z-10">
                            {{ $a->nama_barang }}
                        </h3>

                        {{-- Jumlah --}}
                        <p class="text-sm text-rose-600 dark:text-rose-400 mb-4 relative z-10">
                            Jumlah: <span class="font-semibold text-rose-800 dark:text-rose-200">{{ $a->jumlah_barang }}</span>
                        </p>

                        {{-- Status --}}
                        <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full relative z-10
                            {{ $a->status_barang === 'Baik' 
                                ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-700 dark:text-emerald-100 border border-emerald-200' 
                                : 'bg-rose-100 text-rose-800 dark:bg-rose-700 dark:text-rose-100 border border-rose-200' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                @if($a->status_barang === 'Baik')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/>
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"/>
                                @endif
                            </svg>
                            {{ $a->status_barang }}
                        </span>
                    </div>
                @endforeach

                {{-- Peminjaman --}}
                @foreach ($pinjam as $p)
                    <div class="group relative bg-gradient-to-br from-emerald-50 via-teal-50 to-green-50 
                                dark:from-gray-900 dark:via-gray-800 dark:to-gray-900
                                rounded-2xl shadow-lg border border-emerald-200/70 dark:border-gray-700/50
                                p-6 hover:scale-[1.02] hover:shadow-xl transition duration-300 ease-in-out
                                backdrop-blur-sm">

                        {{-- Decorative Element --}}
                        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-emerald-200/20 to-teal-200/20 rounded-bl-full"></div>

                        {{-- Borrower Icon --}}
                        <div class="mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-emerald-200 to-teal-200 rounded-xl flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Nama Peminjam --}}
                        <h3 class="text-lg font-bold text-emerald-700 dark:text-emerald-400 mb-2 relative z-10">
                            {{ $p->nama_peminjam }}
                        </h3>

                        {{-- Barang --}}
                        <p class="text-sm text-emerald-600 dark:text-emerald-400 mb-2 relative z-10">
                            Pinjam: <span class="font-semibold text-emerald-800 dark:text-emerald-200">{{ $p->jumlah_barang }}</span>
                            ({{ $p->nama_barang }})
                        </p>

                        {{-- Tanggal --}}
                        <div class="flex items-center text-xs text-emerald-500 dark:text-emerald-400 relative z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="italic">
                                {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }} 
                                → {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Animasi masuk --}}
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            setTimeout(() => {
                document.querySelector("#dashboard-grid")
                    .classList.remove("opacity-0", "translate-y-6");
            }, 200);
        });
    </script>
</x-app-layout>
