<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pemesanan Sukses</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white shadow-lg rounded-2xl p-8 max-w-lg w-full">
        @if (isset($pesanan))
            <h1 class="text-2xl font-bold text-green-600 mb-4">✅ Pemesanan Berhasil!</h1>
            <p class="text-gray-700 mb-4">
                Terima kasih <span class="font-semibold">{{ $pesanan->nama }}</span> sudah memesan tiket ke
                <span class="font-semibold">{{ $pesanan->tempat_wisata }}</span>.
            </p>

            <div class="bg-gray-50 rounded-lg p-4 text-left mb-6">
                <p><strong>Tanggal Kunjungan:</strong> {{ $pesanan->tanggal_kunjungan }}</p>
                <p><strong>Dewasa:</strong> {{ $pesanan->pengunjung_dewasa }} orang</p>
                <p><strong>Anak-anak:</strong> {{ $pesanan->pengunjung_anak }} orang</p>
                <p><strong>Total Bayar:</strong> Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</p>
            </div>

            <div class="flex justify-center gap-4">
                <a href="{{ route('pesanan.create') }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                    Pesan Lagi
                </a>
                <a href="{{ route('pesanan.invoice', $pesanan->id) }}"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
                    📄 Download Invoice
                </a>
            </div>
        @else
            <h1 class="text-xl font-semibold mb-4">Info Pemesanan</h1>
            <p class="mb-4">Data pemesanan tidak ditemukan. Mungkin sesi sudah habis. Silakan cek riwayat atau pesan
                lagi.</p>
            <a href="{{ route('pesanan.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                Kembali ke Form Pemesanan
            </a>
        @endif
    </div>
</body>

</html>
