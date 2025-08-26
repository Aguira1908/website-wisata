<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $pesanan->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            background: #fff;
            font-size: 12px;
            color: #333;
        }

        .container {
            max-width: 700px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        h1 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 20px;
        }

        .info {
            margin-bottom: 20px;
        }

        .info p {
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        table,
        th,
        td {
            border: 1px solid #aaa;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }

        tfoot td {
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>🎟️ Invoice Pemesanan Tiket</h1>

        <div class="info">
            <p><strong>ID Pesanan:</strong> #{{ $pesanan->id }}</p>
            <p><strong>Nama Pemesan:</strong> {{ $pesanan->nama }}</p>
            <p><strong>Nomor Identitas:</strong> {{ $pesanan->nomor_identitas }}</p>
            <p><strong>No HP:</strong> {{ $pesanan->no_hp }}</p>
            <p><strong>Tempat Wisata:</strong> {{ $pesanan->tempat_wisata }}</p>
            <p><strong>Tanggal Kunjungan:</strong> {{ $pesanan->tanggal_kunjungan }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Tiket</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Dewasa</td>
                    <td style="text-align:center">{{ $pesanan->pengunjung_dewasa }}</td>
                    <td style="text-align:right">Rp {{ number_format($pesanan->harga_tiket, 0, ',', '.') }}</td>
                    <td style="text-align:right">Rp
                        {{ number_format($pesanan->pengunjung_dewasa * $pesanan->harga_tiket, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Anak</td>
                    <td style="text-align:center">{{ $pesanan->pengunjung_anak }}</td>
                    <td style="text-align:right">Rp {{ number_format($pesanan->harga_tiket / 2, 0, ',', '.') }}</td>
                    <td style="text-align:right">Rp
                        {{ number_format($pesanan->pengunjung_anak * ($pesanan->harga_tiket / 2), 0, ',', '.') }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align:right">Total Bayar</td>
                    <td style="text-align:right">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="footer">
            ✅ Terima kasih telah memesan tiket.<br>
            Selamat berwisata!
        </div>
    </div>
</body>

</html>
