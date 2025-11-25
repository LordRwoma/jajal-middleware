<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
      public function up()
      {
            Schema::create('keranjang', function (Blueprint $table) {

                  $table->id();

                  // 🔥 FK ke users
                  $table->foreignId('user_id')
                        ->constrained('users')
                        ->onDelete('cascade');

                  // 🔥 FK ke produk (PK = id_produk)
                  $table->foreignId('id_produk')
                        ->nullable()
                        ->constrained('produk', 'id_produk')
                        ->nullOnDelete();

                  // 🔥 FK ke varian produk
                  $table->foreignId('varian_id')
                        ->nullable()
                        ->constrained('varian_produk', 'id_varian')
                        ->nullOnDelete();

                  // 🔥 FK ke jasa
                  $table->foreignId('jasa_id')
                        ->nullable()
                        ->constrained('jasa')
                        ->nullOnDelete();

                  // 🔥 FK ke jasa variasi
                  $table->foreignId('variasi_id')
                        ->nullable()
                        ->constrained('jasa_variasi')
                        ->nullOnDelete();

                  // 🔥 FK ke jasa warna
                  $table->foreignId('warna_id')
                        ->nullable()
                        ->constrained('jasa_warna')
                        ->nullOnDelete();

                  // FILE (opsional)
                  $table->string('file_path')->nullable();

                  // QTY & HARGA
                  $table->integer('qty')->default(1);
                  $table->integer('harga_satuan')->default(0);
                  $table->integer('harga_total')->default(0);

                  $table->timestamps();
            });
      }

      public function down()
      {
            Schema::dropIfExists('keranjang');
      }
};
