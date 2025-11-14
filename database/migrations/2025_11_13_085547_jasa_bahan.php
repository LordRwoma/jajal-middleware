<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jasa_bahan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jasa_id')->constrained('jasa')->onDelete('cascade');
            $table->string('nama_bahan');
            $table->integer('harga_bahan')->default(0);
            $table->enum('tipe', ['isi', 'cover'])->default('isi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jasa_bahan');
    }
};
