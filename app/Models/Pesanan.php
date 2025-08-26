<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'tempat_wisata_id',
        'nomor_identitas',
        'no_hp',
        'tempat_wisata',
        'tanggal_kunjungan',
        'pengunjung_dewasa',
        'pengunjung_anak',
        'harga_tiket',
        'total_bayar',
    ];

    public function tempatWisata()
    {
        return $this->belongsTo(TempatWisata::class);
    }
}
