<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Keranjang extends Model
{
    protected $table = 'keranjang';

    protected $fillable = [
        'user_id',
        'varian_id',
        'qty',
        'id_produk',
        'jasa_id',
        'variasi_id',

        // bahan final
        'bahan_isi_id',
        'bahan_cover_id',

        'warna_id',
        'file_path',
        'harga_satuan',
        'harga_total'
    ];

    // ===============================
    // RELASI
    // ===============================

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }


    public function varian()
    {
        return $this->belongsTo(VarianProduk::class, 'varian_id', 'id_varian');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jasa()
    {
        return $this->belongsTo(Jasa::class);
    }

    public function variasi()
    {
        return $this->belongsTo(JasaVariasi::class, 'variasi_id');
    }

    // bahan isi (semua jasa)
    public function bahan_isi()
    {
        return $this->belongsTo(JasaBahan::class, 'bahan_isi_id');
    }

    // bahan cover (khusus buku)
    public function bahan_cover()
    {
        return $this->belongsTo(JasaBahan::class, 'bahan_cover_id');
    }

    public function warna()
    {
        return $this->belongsTo(JasaWarna::class, 'warna_id');
    }
}
