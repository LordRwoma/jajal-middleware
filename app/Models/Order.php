<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    protected $fillable = [
        'nama',
        'phone',
        'payment_method',
        'bukti',
        'order_code',
        'status',
    ];
}
