<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('produk')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::table('produk')->insert([
            [
                'nama' => 'Pena Gel',
                'deskripsi' => 'Pena gel warna hitam, cocok untuk menulis.',
                'harga' => 6000
            ],
            [
                'nama' => 'Map Plastik',
                'deskripsi' => 'Map plastik ukuran A4.',
                'harga' => 2000
            ],
            [
                'nama' => 'Kertas HVS A4 (1 pak)',
                'deskripsi' => 'Kertas HVS 70gr isi 500 lembar.',
                'harga' => 28000
            ],
        ]);
    }
}
