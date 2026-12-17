<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'nominal',
        'payment_method',
        'donated_at'
    ];

    protected $casts = [
        'donated_at' => 'date',
    ];
}