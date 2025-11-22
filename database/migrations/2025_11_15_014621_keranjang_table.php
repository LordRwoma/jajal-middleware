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

            // 🔥 CONNECT KE USER
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // 🔥 CONNECT KE PRODUK (sesuai PK id_produk)
            $table->foreignId('id_produk')
                  ->nullable()
                  ->constrained('produk', 'id_produk')
                  ->nullOnDelete();

            // 🔥 CONNECT KE VARIAN PRODUK
            $table->foreignId('varian_id')
                  ->nullable()
                  ->constrained('varian_produk', 'id_varian')
                  ->nullOnDelete();

            // 🔥 Jika masih pakai JASA
            $table->foreignId('jasa_id')
                  ->nullable()
                  ->constrained('jasa')
                  ->nullOnDelete();

            $table->foreignId('variasi_id')
                  ->nullable()
                  ->constrained('jasa_variasi')
                  ->nullOnDelete();

            $table->foreignId('warna_id')
                  ->nullable()
                  ->constrained('jasa_warna')
                  ->nullOnDelete();

            // FILE JIKA LAYANAN PRINT
            $table->string('file_path')->nullable();

            // QTY | HARGA
            $table->integer('qty')->default(1);
            $table->integer('harga_satuan')->default(0);
            $table->integer('harga_total')->default(0);

            $table->timestamps();
        });

        // FK tambahan untuk produk (kolom id_produk)
        Schema::table('keranjang', function (Blueprint $table) {
            $table->foreign('id_produk')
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
