<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {

            $table->id();

            // relasi ke orders
            $table->unsignedBigInteger('order_id');

            // produk & varian
            $table->unsignedBigInteger('produk_id');
            $table->unsignedBigInteger('varian_id')->nullable();

            $table->integer('qty')->default(1);

            // simpan harga saat order dibuat (immutable)
            $table->decimal('harga', 15, 2);

            $table->timestamps();

            // foreign keys
            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->onDelete('cascade');

            $table->foreign('produk_id')
                ->references('id_produk')
                ->on('produk')
                ->onDelete('cascade');

            $table->foreign('varian_id')
                ->references('id_varian')
                ->on('varian_produk')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
