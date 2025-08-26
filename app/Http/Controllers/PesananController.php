<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf; 
use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\TempatWisata;

class PesananController extends Controller
{
    public function create(?int $id = null)
    {
        // ambil harga juga
        $tempatWisatas = TempatWisata::select('id','nama','harga')->orderBy('nama')->get();

        // set selectedId hanya jika id valid
        $selectedId = ($id && $tempatWisatas->contains('id', $id)) ? $id : null;

        return view('form-pemesanan', compact('tempatWisatas', 'selectedId'));
    }



   public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tempat_wisata_id' => 'required|exists:tempat_wisatas,id',
            'nomor_identitas' => 'required|string',
            'no_hp' => 'required|numeric',
            'tanggal_kunjungan' => 'required|date',
            'pengunjung_dewasa' => 'required|integer|min:0',
            'pengunjung_anak' => 'required|integer|min:0',
            'harga_tiket' => 'required|numeric|min:0',
            'total_bayar' => 'required|numeric|min:0',
        ]);

        try {
            $tempatWisata = TempatWisata::findOrFail($request->tempat_wisata_id);

            // simpan pesanan — harga_tiket & total_bayar datang dari form (JS)
            $pesanan = Pesanan::create([
                'nama' => $request->nama,
                'tempat_wisata_id' => $request->tempat_wisata_id,
                'nomor_identitas' => $request->nomor_identitas,
                'no_hp' => $request->no_hp,
                'tempat_wisata' => $tempatWisata->nama,
                'tanggal_kunjungan' => $request->tanggal_kunjungan,
                'pengunjung_dewasa' => $request->pengunjung_dewasa,
                'pengunjung_anak' => $request->pengunjung_anak,
                'harga_tiket' => $request->harga_tiket,
                'total_bayar' => $request->total_bayar,
            ]);

            // redirect ke halaman sukses dengan id pesanan => memastikan view menerima $pesanan
            return redirect()->route('pesanan.sukses', $pesanan->id);
        } catch (\Throwable $e) {
            // optional: log error $e->getMessage()
            return redirect()->route('pesanan.gagal');
        }
    }

    /** show success page (menerima id pesanan) */
    public function sukses($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        return view('pesanan-sukses', compact('pesanan'));
    }

    /** generate/download invoice PDF */
    public function invoice($id)
    {
        $pesanan = Pesanan::findOrFail($id);

        // gunakan facade PDF yang sudah di-import (Barryvdh\DomPDF\Facade\Pdf)
        $pdf = Pdf::loadView('invoice', compact('pesanan'));

        // download langsung
        return $pdf->download('invoice-' . $pesanan->id . '.pdf');
    }

    public function gagal()
    {
        return view('pesanan-gagal');
    }

}
