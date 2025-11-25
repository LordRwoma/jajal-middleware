<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function details()
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }

    public function getBuktiUrlAttribute(): ?string
    {
        if (!$this->bukti) {
            return null;
        }

        if (Str::startsWith($this->bukti, ['http://', 'https://'])) {
            return $this->bukti;
        }

        $publicBase = config('filesystems.disks.s3.url');
        if ($publicBase) {
            return rtrim($publicBase, '/') . '/' . ltrim($this->bukti, '/');
        }

        try {
            $ttl = config('filesystems.r2_signed_url_ttl', 30);
            return Storage::disk('s3')->temporaryUrl(
                $this->bukti,
                now()->addMinutes($ttl)
            );
        } catch (\Throwable $th) {
            return null;
        }
    }

    // 🔥 Satu sumber kebenaran total
    public function getGrandTotalAttribute(): int
    {
        // 1️⃣ Kalau kolom 'total' di tabel orders sudah diisi, pakai itu
        if (!is_null($this->total)) {
            return (int) $this->total;
        }

        // 2️⃣ Kalau belum, hitung dari items + details
        $produkItems = $this->items ?? collect();
        $jasaItems   = $this->details ?? collect();
        $items       = $produkItems->concat($jasaItems);

        return $items->sum(function ($it) {
            // Prioritas: kolom total, lalu harga_satuan / harga, lalu harga varian/variasi
            $qty = (int) ($it->qty ?? 1);

            $hargaTotal = $it->harga_total ?? null;
            if (!is_null($hargaTotal)) {
                return (int) $hargaTotal;
            }

            $hargaSatuan =
                $it->harga_satuan
                ?? $it->harga
                ?? optional($it->varian)->harga
                ?? optional($it->variasi)->harga
                ?? 0;

            return $qty * (int) $hargaSatuan;
        });
    }

    protected $fillable = [
        'nama',
        'phone',
        'payment_method',
        'bukti',
        'order_code',
        'status',
        'total',
    ];
}
