<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KebutuhanPanti extends Model
{
    protected $table = 'kebutuhan_pantis';

    protected $fillable = [
        'nama_kebutuhan',
        'kategori',
        'jumlah_dibutuhkan',
        'satuan',
        'status',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_dibutuhkan' => 'integer',
        ];
    }
}