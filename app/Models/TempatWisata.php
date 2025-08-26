<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempatWisata extends Model
{
    protected $fillable = ['nama', 'deskripsi', 'harga', 'gambar', 'rating','embed'];

}
