<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    use HasFactory;
    protected $fillable = [
    'nama_barang',
    'jenis',
    'jumlah',
    'total_harga',
    'tanggal',
];
}
