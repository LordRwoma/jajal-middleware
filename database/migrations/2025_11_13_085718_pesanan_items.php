<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('pesanan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->onDelete('cascade');
            $table->foreignId('jasa_id')->nullable()->constrained('jasa')->onDelete('cascade');
            $table->foreignId('variasi_id')->nullable()->constrained('jasa_variasi')->onDelete('cascade');
            $table->foreignId('bahan_id')->nullable()->constrained('jasa_bahan')->onDelete('cascade');
            $table->foreignId('warna_id')->nullable()->constrained('jasa_warna')->onDelete('cascade');
            $table->integer('jumlah');
            $table->integer('harga_total');
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('pesanan_items');
    }
};
