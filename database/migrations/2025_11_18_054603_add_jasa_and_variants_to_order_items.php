<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('order_items', function (Blueprint $table) {

            // Kolom untuk jasa
            $table->unsignedBigInteger('jasa_id')->nullable()->after('produk_id');

            // Variasi jasa
            $table->unsignedBigInteger('variasi_id')->nullable()->after('varian_id');

            // Bahan isi & cover jasa
            $table->unsignedBigInteger('bahan_isi_id')->nullable()->after('variasi_id');
            $table->unsignedBigInteger('bahan_cover_id')->nullable()->after('bahan_isi_id');

            // Warna jasa
            $table->unsignedBigInteger('warna_id')->nullable()->after('bahan_cover_id');

            $table->unsignedBigInteger('produk_id')->nullable()->change();
            // Foreign key relasi jasa
            $table->foreign('jasa_id')
                ->references('id')
                ->on('jasa')
                ->onDelete('cascade');

            // Variasi
            $table->foreign('variasi_id')
                ->references('id')
                ->on('jasa_variasi')
                ->onDelete('set null');

            // Bahan isi & cover
            $table->foreign('bahan_isi_id')
                ->references('id')
                ->on('jasa_bahan')   // sama tabel, filter tipe di level aplikasi
                ->onDelete('set null');

            $table->foreign('bahan_cover_id')
                ->references('id')
                ->on('jasa_bahan')   // sama tabel
                ->onDelete('set null');

            // Warna
            $table->foreign('warna_id')
                ->references('id')
                ->on('jasa_warna')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {

            $table->dropForeign(['jasa_id']);
            $table->dropForeign(['variasi_id']);
            $table->dropForeign(['bahan_isi_id']);
            $table->dropForeign(['bahan_cover_id']);
            $table->dropForeign(['warna_id']);

            $table->dropColumn([
                'jasa_id',
                'variasi_id',
                'bahan_isi_id',
                'bahan_cover_id',
                'warna_id'
            ]);
        });
    }
};
