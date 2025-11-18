<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('keranjang', function (Blueprint $table) {

            $table->id();
            $table->string('session_id')->index();

            $table->unsignedBigInteger('produk_id')->nullable();

            $table->foreignId('jasa_id')
                  ->nullable()
                  ->constrained('jasa')
                  ->nullOnDelete();

            $table->foreignId('variasi_id')
                  ->nullable()
                  ->constrained('jasa_variasi')
                  ->nullOnDelete();

            // Akan ditambahkan lewat migration kedua
            // $table->foreignId('bahan_id')->nullable();

            $table->foreignId('warna_id')
                  ->nullable()
                  ->constrained('jasa_warna')
                  ->nullOnDelete();

            $table->string('file_path')->nullable();
            $table->integer('qty')->default(1);

            $table->integer('harga_satuan')->default(0);
            $table->integer('harga_total')->default(0);

            $table->timestamps();
        });

        Schema::table('keranjang', function (Blueprint $table) {
            // Sesuaikan dengan PK produk: id_produk
            $table->foreign('produk_id')
                  ->references('id_produk')
                  ->on('produk')
                  ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('keranjang');
    }
};
