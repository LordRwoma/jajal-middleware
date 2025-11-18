<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OrderDetail extends Model
{
    protected $table = 'order_details';

    protected $fillable = [
        'order_id',
        'jasa_id',
        'variasi_id',
        'bahan_isi_id',
        'bahan_cover_id',
        'warna_id',
        'file_path',
        'qty',
        'harga_satuan',
        'harga_total',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function jasa()
    {
        return $this->belongsTo(Jasa::class, 'jasa_id');
    }

    public function variasi()
    {
        return $this->belongsTo(JasaVariasi::class, 'variasi_id');
    }

    public function bahanIsi()
    {
        return $this->belongsTo(JasaBahan::class, 'bahan_isi_id');
    }

    public function bahanCover()
    {
        return $this->belongsTo(JasaBahan::class, 'bahan_cover_id');
    }

    public function warna()
    {
        return $this->belongsTo(JasaWarna::class, 'warna_id');
    }

    /**
     * Generate accessible URL for stored document (similar to Keranjang file).
     */
    public function getFileUrlAttribute(): ?string
    {
        if (!$this->file_path) {
            return null;
        }

        // Already absolute URL
        if (Str::startsWith($this->file_path, ['http://', 'https://'])) {
            return $this->file_path;
        }

        // Public base from S3 config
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
