<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // ============================
        // PESANAN BARU
        // ============================
        $order1 = Order::create([
            'order_code'     => 'ORD-000001',
            'nama'           => 'Acaca',
            'phone'          => '082335897112',
            'payment_method' => 'cash',
            'status'         => 'baru',
        ]);

        OrderItem::create([
            'order_id'  => $order1->id,
            'produk_id' => 1,       // sesuaikan dengan data produk kamu
            'varian_id' => 1,       // sesuaikan dengan data varian kamu
            'qty'       => 1,
            'harga'     => 11000,
        ]);

        // ============================
        // PESANAN DIPROSES
        // ============================
        $order2 = Order::create([
            'order_code'     => 'ORD-000002',
            'nama'           => 'Budi',
            'phone'          => '085233918222',
            'payment_method' => 'qris',
            'status'         => 'proses',
        ]);

        OrderItem::create([
            'order_id'  => $order2->id,
            'produk_id' => 1,
            'varian_id' => 1,
            'qty'       => 2,
            'harga'     => 12500,
        ]);

        // ============================
        // PESANAN SIAP DIAMBIL
        // ============================
        $order3 = Order::create([
            'order_code'     => 'ORD-000003',
            'nama'           => 'Citra',
            'phone'          => '082332233888',
            'payment_method' => 'cash',
            'status'         => 'siap',
        ]);

        OrderItem::create([
            'order_id'  => $order3->id,
            'produk_id' => 1,
            'varian_id' => 1,
            'qty'       => 3,
            'harga'     => 14000,
        ]);

        // ============================
        // PESANAN SELESAI
        // ============================
        $order4 = Order::create([
            'order_code'     => 'ORD-000004',
            'nama'           => 'Eko',
            'phone'          => '085123456789',
            'payment_method' => 'cash',
            'status'         => 'selesai',
        ]);

        OrderItem::create([
            'order_id'  => $order4->id,
            'produk_id' => 1,
            'varian_id' => null, // jika produk tidak punya varian tertentu
            'qty'       => 2,
            'harga'     => 25000,
        ]);
    }
}
