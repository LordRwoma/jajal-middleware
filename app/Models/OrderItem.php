<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'produk_id',
        'varian_id',
        'qty',
        'harga',
    ];

    // ==========================
    // RELASI
    // ==========================

    // 1 Order memiliki banyak OrderItem
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi ke Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'id_produk');
    }

    // Relasi ke Varian Produk
    public function varian()
    {
        return $this->belongsTo(VarianProduk::class, 'varian_id', 'id_varian');
    }
}
