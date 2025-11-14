<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('keranjang', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jasa_id')->nullable()->constrained('jasa')->onDelete('cascade');
            $table->foreignId('variasi_id')->nullable()->constrained('jasa_variasi')->onDelete('cascade');
            $table->foreignId('bahan_id')->nullable()->constrained('jasa_bahan')->onDelete('cascade');
            $table->foreignId('warna_id')->nullable()->constrained('jasa_warna')->onDelete('cascade');

            $table->integer('jumlah')->default(1);
            $table->string('file_path')->nullable();
            $table->integer('total_harga')->default(0);

            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('keranjang');
    }
};
