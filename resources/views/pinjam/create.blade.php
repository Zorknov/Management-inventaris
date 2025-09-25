<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Peminjaman Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
</head>
<body>
    <div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-lg mt-10">
        <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white text-center">
            Form Peminjaman Barang
        </h2>

        <form action="{{ route('pinjam.store') }}" method="POST">
            @csrf

            {{-- Nama Peminjam --}}
            <div class="mb-4">
                <label for="nama_peminjam" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
                    Nama Peminjam
                </label>
                <input type="text" name="nama_peminjam" id="nama_peminjam"
                       value="{{ old('nama_peminjam') }}"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 
                              dark:bg-gray-700 dark:text-white" required>
                @error('nama_peminjam')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nama Barang / Produk --}}
            <div class="mb-4">
                <label for="nama_product" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
                    Nama Barang
                </label>
                <input type="text" name="nama_barang" id="nama_barang"
                       value="{{ old('nama_barang') }}"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 
                              dark:bg-gray-700 dark:text-white" required>
                @error('nama_product')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="nama_product" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
                    Jumlah Barang
                </label>
                <input type="text" name="jumlah_barang" id="jumlah_barang"
                       value="{{ old('jumlah_barang') }}"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 
                              dark:bg-gray-700 dark:text-white" required>
                @error('jumlah_barang')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal Pinjam --}}
            <div class="mb-4">
                <label for="tanggal_pinjam" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
                    Tanggal Pinjam
                </label>
                <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
                       value="{{ old('tanggal_pinjam') }}"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 
                              dark:bg-gray-700 dark:text-white" required>
                @error('tanggal_pinjam')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal Kembali --}}
            <div class="mb-4">
                <label for="tanggal_kembali" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
                    Tanggal Kembali
                </label>
                <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                       value="{{ old('tanggal_kembali') }}"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 
                              dark:bg-gray-700 dark:text-white" required>
                @error('tanggal_kembali')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Submit --}}
            <div class="flex justify-center">
                <button type="submit"
                        class="px-6 py-2 bg-indigo-600 text-white rounded-lg shadow-md 
                               hover:bg-indigo-700 transition">
                    Pinjam Sekarang
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>
</html>
