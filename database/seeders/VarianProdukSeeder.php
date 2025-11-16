<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VarianProdukSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('varian_produk')->insert([

            // Varian untuk Produk ID 1
            [
                'id_varian'   => 1,
                'produk_id'   => 1,
                'nama_varian' => 'Hitam',
                'harga'       => 5000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'id_varian'   => 2,
                'produk_id'   => 1,
                'nama_varian' => 'Biru',
                'harga'       => 5000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],

            // Varian untuk Produk ID 2 
            [
                'id_varian'   => 3,
                'produk_id'   => 2,
                'nama_varian' => 'Standard',
                'harga'       => 3000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],

        ]);
    }
}
