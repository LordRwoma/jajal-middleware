<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'produk_id',
        'jasa_id',
        'varian_id',
        'variasi_id',
        'bahan_isi_id',
        'bahan_cover_id',
        'warna_id',
        'qty',
        'harga',
    ];

    // ==========================
    // RELASI
    // ==========================

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'id_produk');
    }

    public function jasa()
    {
        return $this->belongsTo(Jasa::class, 'jasa_id', 'id');
    }

    public function varian()
    {
        return $this->belongsTo(VarianProduk::class, 'varian_id', 'id_varian');
    }

    public function variasi()
    {
        return $this->belongsTo(JasaVariasi::class, 'variasi_id', 'id');
    }

    public function bahanIsi()
    {
        return $this->belongsTo(JasaBahan::class, 'bahan_isi_id', 'id');
    }

    public function bahanCover()
    {
        return $this->belongsTo(JasaBahan::class, 'bahan_cover_id', 'id');
    }

    public function warna()
    {
        return $this->belongsTo(JasaWarna::class, 'warna_id', 'id');
    }
}
