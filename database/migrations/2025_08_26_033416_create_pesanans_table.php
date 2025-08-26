<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string("nama");
            $table->foreignId("tempat_wisata_id")->constrained()->onDelete('cascade'); 
            $table->longText("nomor_identitas");
            $table->integer("no_hp");
            $table->string("tempat_wisata");
            $table->string("tanggal_kunjungan");
            $table->integer("pengunjung_dewasa");
            $table->integer("pengunjung_anak");
            $table->integer("harga_tiket");
            $table->integer("total_bayar");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
