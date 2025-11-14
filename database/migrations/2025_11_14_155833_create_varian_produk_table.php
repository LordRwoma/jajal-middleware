<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('varian_produk', function (Blueprint $table) {
            $table->id('id_varian');
            $table->unsignedBigInteger('produk_id');
            $table->string('nama_varian');
            $table->decimal('harga', 15, 2)->default(0);
            $table->timestamps();

            // Relasi ke tabel produk
            $table->foreign('produk_id')
                ->references('id_produk')
                ->on('produk')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('varian_produk');
    }
};
