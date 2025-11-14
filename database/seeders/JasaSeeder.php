<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jasa;

class JasaSeeder extends Seeder
{
    public function run()
    {
        Jasa::create([
            'nama' => 'Cetak Dokumen',
            'deskripsi' => 'Cetak tugas, laporan, skripsi, dan dokumen lainnya.',
            'gambar' => 'cetakdokumen.png',
        ]);

        Jasa::create([
            'nama' => 'Cetak Banner',
            'deskripsi' => 'X Banner, Y Banner, dan spanduk berbagai ukuran.',
            'gambar' => 'cetakbanner.png',
        ]);

        Jasa::create([
            'nama' => 'Cetak Kalender',
            'deskripsi' => 'Kalender meja dan dinding.',
            'gambar' => 'cetakkalender.png',
        ]);

        Jasa::create([
            'nama' => 'Cetak Buku',
            'deskripsi' => 'Cetak buku berbagai ukuran dan jenis cover.',
            'gambar' => 'cetakbuku.png',
        ]);
    }
}
