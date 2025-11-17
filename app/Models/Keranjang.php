<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Keranjang extends Model
{
    protected $table = 'keranjang';

    protected $fillable = [
        'session_id',
        'produk_id',
        'jasa_id',
        'variasi_id',

        // bahan final
        'bahan_isi_id',
        'bahan_cover_id',

        'warna_id',
        'file_path',
        'page_count',
        'qty',
        'harga_satuan',
        'harga_total'
    ];

    // ===============================
    // RELASI
    // ===============================

    public function produk()
    {
        return $this->belongsTo(Produk::class);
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

    /**
     * Build an accessible URL for the stored document.
     */
    public function getFileUrlAttribute(): ?string
    {
        if (!$this->file_path) {
            return null;
        }

        if (Str::startsWith($this->file_path, ['http://', 'https://'])) {
            return $this->file_path;
        }

        $publicBase = config('filesystems.disks.s3.url');
        if ($publicBase) {
            return rtrim($publicBase, '/') . '/' . ltrim($this->file_path, '/');
        }

        try {
            $ttl = config('filesystems.r2_signed_url_ttl', 30);
            return Storage::disk('s3')->temporaryUrl(
                $this->file_path,
                now()->addMinutes($ttl)
            );
        } catch (\Throwable $th) {
            return null;
        }
    }
}
