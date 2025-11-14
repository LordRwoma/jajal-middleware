<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('jasa', function (Blueprint $table) {
            $table->string('gambar')->nullable();  // tambah kolom gambar
        });
    }

    public function down()
    {
        Schema::table('jasa', function (Blueprint $table) {
            $table->dropColumn('gambar');
        });
    }
};
