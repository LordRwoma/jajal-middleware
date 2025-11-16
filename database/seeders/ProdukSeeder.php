<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('produk')->insert([
            [
                'id_produk'   => 1,
                'nama_produk' => 'Pena Gel',
                'deskripsi'   => 'Pena gel halus untuk menulis.',
                'kategori'    => 'Alat Tulis',
                'gambar'      => null,
                'tersedia'    => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'id_produk'   => 2,
                'nama_produk' => 'Penghapus Karet',
                'deskripsi'   => 'Penghapus lembut tidak merusak kertas.',
                'kategori'    => 'Alat Tulis',
                'gambar'      => null,
                'tersedia'    => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
