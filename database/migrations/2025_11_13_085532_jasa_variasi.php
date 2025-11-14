<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('jasa_variasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jasa_id')->constrained('jasa')->onDelete('cascade');
            $table->string('nama_variasi');
            $table->integer('harga');
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('jasa_variasi');
    }
};
