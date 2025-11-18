<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();

            $table->foreignId('jasa_id')->nullable()->constrained('jasa')->nullOnDelete();
            $table->foreignId('variasi_id')->nullable()->constrained('jasa_variasi')->nullOnDelete();
            $table->foreignId('bahan_isi_id')->nullable()->constrained('jasa_bahan')->nullOnDelete();
            $table->foreignId('bahan_cover_id')->nullable()->constrained('jasa_bahan')->nullOnDelete();
            $table->foreignId('warna_id')->nullable()->constrained('jasa_warna')->nullOnDelete();

            $table->string('file_path')->nullable();
            $table->integer('qty')->default(1);
            $table->integer('harga_satuan')->default(0);
            $table->integer('harga_total')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
