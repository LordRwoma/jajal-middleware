<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JasaBahanSeeder extends Seeder
{
    public function run(): void
    {
        $buku = DB::table('jasa')->where('nama', 'Cetak Buku')->first()->id;
        $dokumen = DB::table('jasa')->where('nama', 'Cetak Dokumen')->first()->id;

        DB::table('jasa_bahan')->insert([

            // ======================
            // BUKU – Bahan Isi
            // ======================
            [
                'jasa_id' => $buku,
                'nama_bahan' => 'HVS 80gr (Isi Buku)',
                'harga_bahan' => 0,
                'tipe' => 'isi'
            ],
            [
                'jasa_id' => $buku,
                'nama_bahan' => 'Art Paper 150gr (Isi Buku)',
                'harga_bahan' => 500,
                'tipe' => 'isi'
            ],

            // ======================
            // BUKU – Bahan Cover
            // ======================
            [
                'jasa_id' => $buku,
                'nama_bahan' => 'Soft Cover',
                'harga_bahan' => 3000,
                'tipe' => 'cover'
            ],
            [
                'jasa_id' => $buku,
                'nama_bahan' => 'Hard Cover',
                'harga_bahan' => 6000,
                'tipe' => 'cover'
            ],

            // ======================
            // DOKUMEN
            // ======================
            [
                'jasa_id' => $dokumen,
                'nama_bahan' => 'HVS 80gr',
                'harga_bahan' => 0,
                'tipe' => 'isi'
            ],
            [
                'jasa_id' => $dokumen,
                'nama_bahan' => 'Art Paper 150gr',
                'harga_bahan' => 500,
                'tipe' => 'isi'
            ],
        ]);
    }
}
