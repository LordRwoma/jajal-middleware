<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JasaWarnaSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('jasa_warna')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');


        $dokumen = DB::table('jasa')->where('nama', 'Cetak Dokumen')->first()->id;
        $kalender = DB::table('jasa')->where('nama', 'Cetak Kalender')->first()->id;
        $buku = DB::table('jasa')->where('nama', 'Cetak Buku')->first()->id;

        // Dokumen
        DB::table('jasa_warna')->insert([
            ['jasa_id' => $dokumen, 'nama_warna' => 'Hitam Putih', 'harga_tinta' => 0],
            ['jasa_id' => $dokumen, 'nama_warna' => 'Berwarna', 'harga_tinta' => 500],
        ]);

        // Kalender full color
        DB::table('jasa_warna')->insert([
            ['jasa_id' => $kalender, 'nama_warna' => 'Full Color', 'harga_tinta' => 0],
        ]);

        // Buku
        DB::table('jasa_warna')->insert([
            ['jasa_id' => $buku, 'nama_warna' => 'Hitam Putih', 'harga_tinta' => 0],
            ['jasa_id' => $buku, 'nama_warna' => 'Full Color', 'harga_tinta' => 300],
        ]);
    }
}
