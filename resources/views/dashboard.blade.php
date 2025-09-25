<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 tracking-tight">
            {{ __(' Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-14">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Container --}}
            <div id="dashboard-grid" 
                 class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 opacity-0 translate-y-6 transition-all duration-700 ease-out">
                
                {{-- Barang --}}
                @foreach ($alat as $a)
                    <div class="group relative bg-gradient-to-br from-white via-white/90 to-gray-50 
                                dark:from-gray-900 dark:via-gray-800 dark:to-gray-900
                                rounded-2xl shadow-lg border border-gray-200/70 dark:border-gray-700/50
                                p-6 hover:scale-[1.02] hover:shadow-xl transition duration-300 ease-in-out">

                        {{-- Icon --}}
                        <div class="absolute top-4 right-4">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full
                                {{ $a->status_barang === 'Baik' 
                                    ? 'bg-green-100 text-green-700 dark:bg-green-700 dark:text-green-100'
                                    : 'bg-red-100 text-red-700 dark:bg-red-700 dark:text-red-100' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    @if($a->status_barang === 'Baik')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    @endif
                                </svg>
                            </span>
                        </div>

                        {{-- Nama Barang --}}
                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-2">
                            {{ $a->nama_barang }}
                        </h3>

                        {{-- Jumlah --}}
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                            Jumlah: <span class="font-semibold text-gray-800 dark:text-gray-200">{{ $a->jumlah_barang }}</span>
                        </p>

                        {{-- Status --}}
                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                            {{ $a->status_barang === 'Baik' 
                                ? 'bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100' 
                                : 'bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-100' }}">
                            {{ $a->status_barang }}
                        </span>
                    </div>
                @endforeach

                {{-- Peminjaman --}}
                @foreach ($pinjam as $p)
                    <div class="group relative bg-gradient-to-br from-indigo-50 via-white to-blue-50 
                                dark:from-gray-900 dark:via-gray-800 dark:to-gray-900
                                rounded-2xl shadow-lg border border-gray-200/70 dark:border-gray-700/50
                                p-6 hover:scale-[1.02] hover:shadow-xl transition duration-300 ease-in-out">

                        {{-- Nama Peminjam --}}
                        <h3 class="text-lg font-bold text-indigo-700 dark:text-indigo-400 mb-2">
                            {{ $p->nama_peminjam }}
                        </h3>

                        {{-- Barang --}}
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                            Pinjam: <span class="font-semibold text-gray-800 dark:text-gray-200">{{ $p->jumlah_barang }}</span>
                            ({{ $p->nama_barang }})
                        </p>

                        {{-- Tanggal --}}
                        <p class="text-xs text-gray-500 dark:text-gray-400 italic">
                            {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }} 
                            → {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}
                        </p>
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
