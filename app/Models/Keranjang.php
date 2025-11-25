<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    use HasFactory;

    // pakai tabel 'keranjang' (bukan 'keranjangs')
    protected $table = 'keranjang';

    protected $fillable = [
        'user_id',
        'session_id',      // ⬅️ penting biar ke-save

        'id_produk',
        'varian_id',
        'jasa_id',
        'variasi_id',
        'bahan_isi_id',
        'bahan_cover_id',
        'warna_id',
        'file_path',
        'page_count',      // kalau kolom ini ada di DB
        'qty',
        'harga_satuan',
        'harga_total',
    ];

    /* ================== RELASI ================== */

    // produk fisik (FK: id_produk → produk.id_produk)
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    // varian produk (FK: varian_id → varian_produk.id_varian)
    public function varian()
    {
        return $this->belongsTo(VarianProduk::class, 'varian_id', 'id_varian');
    }

    // jasa (FK: jasa_id → jasa.id)
    public function jasa()
    {
        return $this->belongsTo(Jasa::class, 'jasa_id');
    }

    // variasi jasa (ukuran kertas, dsb)
    public function variasi()
    {
        return $this->belongsTo(JasaVariasi::class, 'variasi_id');
    }

    // bahan isi (kertas isi)
    public function bahan_isi()
    {
        return $this->belongsTo(JasaBahan::class, 'bahan_isi_id');
    }

    // bahan cover (cover buku, dll)
    public function bahan_cover()
    {
        return $this->belongsTo(JasaBahan::class, 'bahan_cover_id');
    }

    // warna tinta
    public function warna()
    {
        return $this->belongsTo(JasaWarna::class, 'warna_id');
    }
}
