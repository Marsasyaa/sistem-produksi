<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'unit_id',
        'deskripsi',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
