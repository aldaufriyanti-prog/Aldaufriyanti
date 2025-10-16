<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'total_harga',
        'items',
    ];

    protected $casts = [
        'items' => 'array', // otomatis ubah JSON jadi array
    ];
}
