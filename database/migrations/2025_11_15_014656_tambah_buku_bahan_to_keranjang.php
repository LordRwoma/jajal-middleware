<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('keranjang', function (Blueprint $table) {

            $table->foreignId('bahan_isi_id')
                ->nullable()
                ->after('variasi_id')
                ->constrained('jasa_bahan')
                ->nullOnDelete();

            $table->foreignId('bahan_cover_id')
                ->nullable()
                ->after('bahan_isi_id')
                ->constrained('jasa_bahan')
                ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('keranjang', function (Blueprint $table) {
            $table->dropColumn(['bahan_isi_id', 'bahan_cover_id']);
        });
    }
};
