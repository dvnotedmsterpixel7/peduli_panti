<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonasiBarang extends Model
{
    // 1. Menentukan kolom mana yang boleh diisi secara massal (Mass Assignment)
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'deskripsi_barang',
        'jumlah_barang',
        'kondisi_barang',
        'kategori_barang',
        'tanggal_donasi',
    ];

    // 2. Mengatur tipe data khusus agar Laravel tahu cara menanganinya
    protected $casts = [
        'jumlah_barang' => 'integer',
        'tanggal_donasi' => 'date',
    ];
}