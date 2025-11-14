<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan')->unique();
            $table->string('nama_pelanggan');
            $table->string('nomor_hp');
            $table->string('status')->default('Menunggu Pembayaran');
            $table->string('metode_pembayaran')->nullable();
            $table->integer('total_harga')->default(0);
            $table->string('bukti_pembayaran')->nullable();
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('pesanan');
    }
};
