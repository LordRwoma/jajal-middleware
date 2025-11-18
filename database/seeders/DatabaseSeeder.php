<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            JasaSeeder::class,
            JasaVariasiSeeder::class,
            JasaBahanSeeder::class,
            JasaWarnaSeeder::class,
            ProdukSeeder::class,
            VarianProdukSeeder::class,
            UserSeeder::class,
            
        ]);

        $this->call([
        OrderSeeder::class,
        ]);
    }
}
