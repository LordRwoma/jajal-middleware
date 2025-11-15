<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'produk';

    // Primary key
    protected $primaryKey = 'id_produk';

    // Kalau tabelmu TIDAK punya created_at & updated_at, aktifkan baris ini:
    // public $timestamps = false;

    // Kolom yang boleh diisi massal (create/update)
    protected $fillable = [
        'nama_produk',   // sesuaikan dengan nama kolom di DB
        'deskripsi',
        'kategori_id',
        'gambar',
        'tersedia',
        'harga',         // tambahin kalau memang ada kolom harga di tabel
    ];

    // Relasi ke varian
    public function varian()
    {
        return $this->hasMany(VarianProduk::class, 'produk_id', 'id_produk');
    }
}
