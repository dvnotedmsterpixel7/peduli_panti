<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('donasi_barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique();
            $table->string('nama_barang',100);
            $table->text('deskripsi_barang')->nullable();
            $table->integer('jumlah_barang');
            $table->enum('kondisi_barang', ['Baik', 'Rusak_Ringan', 'Rusak_Berat']);
            $table->string('kategori_barang',50);
            $table->date('tanggal_donasi');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('donasi_barangs');
    }
};
