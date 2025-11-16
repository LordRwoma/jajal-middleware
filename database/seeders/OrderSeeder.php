<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Produk;
use App\Models\VarianProduk;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // PRODUK & VARIAN SESUAI DATABASEMU
        $items = [
            1 => [1, 2],   // Produk ID 1 -> varian ID 1 & 2
            2 => [3],      // Produk ID 2 -> varian ID 3
        ];

        // ===== ORDER 1 =====
        $order1 = Order::create([
            'order_code'     => 'ORD-200001',
            'nama'           => 'Acaca',
            'phone'          => '082335897112',
            'payment_method' => 'cash',
            'status'         => 'baru',
        ]);
        $this->addItems($order1->id, $items);

        // ===== ORDER 2 =====
        $order2 = Order::create([
            'order_code'     => 'ORD-200002',
            'nama'           => 'Budi Santoso',
            'phone'          => '085233918222',
            'payment_method' => 'qris',
            'status'         => 'proses',
        ]);
        $this->addItems($order2->id, $items);

        // ===== ORDER 3 =====
        $order3 = Order::create([
            'order_code'     => 'ORD-200003',
            'nama'           => 'Citra Dewi',
            'phone'          => '082332233888',
            'payment_method' => 'cash',
            'status'         => 'siap',
        ]);
        $this->addItems($order3->id, $items);

        // ===== ORDER 4 =====
        $order4 = Order::create([
            'order_code'     => 'ORD-200004',
            'nama'           => 'Eko Prasetyo',
            'phone'          => '085123456789',
            'payment_method' => 'cash',
            'status'         => 'selesai',
        ]);
        $this->addItems($order4->id, $items);
    }


    private function addItems($orderId, $items)
    {
        $jumlahItem = rand(2, 4); // 2–4 item per order

        for ($i = 0; $i < $jumlahItem; $i++) {

            // pilih produk valid (1 atau 2)
            $produk_id = array_rand($items);

            // pilih varian valid
            $varian_id = $items[$produk_id][array_rand($items[$produk_id])];

            // ===============================
            // Harga → diambil dari data asli
            // ===============================
            if (!is_null($varian_id)) {
                // harga dari varian
                $harga = VarianProduk::find($varian_id)?->harga ?? 0;
            } else {
                // harga dari produk
                $harga = Produk::find($produk_id)?->harga ?? 0;
            }

            OrderItem::create([
                'order_id'  => $orderId,
                'produk_id' => $produk_id,
                'varian_id' => $varian_id,
                'qty'       => rand(1, 4),
                'harga'     => $harga,
            ]);
        }
    }
}
