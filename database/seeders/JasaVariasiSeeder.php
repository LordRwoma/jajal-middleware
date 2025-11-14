<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JasaVariasiSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('jasa_variasi')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');


        $dokumen = DB::table('jasa')->where('nama', 'Cetak Dokumen')->first()->id;
        $banner  = DB::table('jasa')->where('nama', 'Cetak Banner')->first()->id;
        $kalender = DB::table('jasa')->where('nama', 'Cetak Kalender')->first()->id;
        $buku = DB::table('jasa')->where('nama', 'Cetak Buku')->first()->id;

        // Dokumen
        DB::table('jasa_variasi')->insert([
            ['jasa_id' => $dokumen, 'nama_variasi' => 'A4 (per lembar)', 'harga' => 500],
            ['jasa_id' => $dokumen, 'nama_variasi' => 'A5 (per lembar)', 'harga' => 400],
            ['jasa_id' => $dokumen, 'nama_variasi' => 'F4 (per lembar)', 'harga' => 500],
        ]);

        // Banner
        DB::table('jasa_variasi')->insert([
            ['jasa_id' => $banner, 'nama_variasi' => 'X Banner 60x160 cm', 'harga' => 25000],
            ['jasa_id' => $banner, 'nama_variasi' => 'X Banner 80x200 cm', 'harga' => 35000],
            ['jasa_id' => $banner, 'nama_variasi' => 'Y Banner 60x160 cm', 'harga' => 26000],
            ['jasa_id' => $banner, 'nama_variasi' => 'Y Banner 80x180 cm', 'harga' => 32000],
            ['jasa_id' => $banner, 'nama_variasi' => 'Spanduk 300x100 cm', 'harga' => 30000],
            ['jasa_id' => $banner, 'nama_variasi' => 'Spanduk 400x80 cm', 'harga' => 28000],
            ['jasa_id' => $banner, 'nama_variasi' => 'Spanduk 450x200 cm', 'harga' => 55000],
        ]);

        // Kalender
        DB::table('jasa_variasi')->insert([
            ['jasa_id' => $kalender, 'nama_variasi' => 'Kalender Meja (A5)', 'harga' => 15000],
            ['jasa_id' => $kalender, 'nama_variasi' => 'Kalender Dinding (A3)', 'harga' => 25000],
        ]);

        // Buku
        DB::table('jasa_variasi')->insert([
            ['jasa_id' => $buku, 'nama_variasi' => 'A5', 'harga' => 3000],
            ['jasa_id' => $buku, 'nama_variasi' => 'A4', 'harga' => 4000],
        ]);
    }
}
