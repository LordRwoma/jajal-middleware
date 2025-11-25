<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('keranjang', function (Blueprint $table) {
            // 🧺 keranjang boleh dimiliki guest (user_id nullable)
            $table->unsignedBigInteger('user_id')->nullable()->change();

            // 🧺 untuk identitas guest (per browser/session)
            $table->string('session_id')->nullable()->after('user_id');
        });
    }

    public function down()
    {
        Schema::table('keranjang', function (Blueprint $table) {
            $table->dropColumn('session_id');
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }

};
