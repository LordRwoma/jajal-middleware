<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
        public function up()
    {
        Schema::table('jasa', function (Blueprint $table) {
            $table->boolean('tersedia')->default(1);
        });
    }

    public function down()
    {
        Schema::table('jasa', function (Blueprint $table) {
            $table->dropColumn('tersedia');
        });
    }

};
