<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuk';

    protected $fillable = [
    'barang_id',
    'jumlah',
    'created_at'
];

    public function barang()
{
    return $this->belongsTo(Barang::class);
}
}