<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Gagal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white shadow-lg rounded-2xl p-8 max-w-lg w-full text-center">
        <!-- Icon gagal -->
        <div class="flex justify-center">
            <div class="bg-red-100 p-4 rounded-full">
                <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.664 1.732-3L13.732 4c-.77-1.336-2.694-1.336-3.464 0L4.34 16c-.77 1.336.192 3 1.732 3z">
                    </path>
                </svg>
            </div>
        </div>

        <!-- Judul -->
        <h1 class="text-2xl font-bold text-red-600 mt-4">❌ Pemesanan Gagal</h1>
        <p class="text-gray-600 mt-2">
            Terjadi kesalahan saat memproses pesanan Anda.
            Silakan coba lagi atau hubungi admin jika masalah berlanjut.
        </p>

        <!-- Tombol aksi -->
        <div class="mt-6 flex justify-center space-x-4">
            <a href="{{ route('pesanan.create', 1) }}"
                class="px-6 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                Coba Lagi
            </a>
            <a href="/"
                class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg shadow hover:bg-gray-300 transition">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</body>

</html>
