<?php

use App\Support\Database\InsertMenu;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Oc24429 extends Migration
{
    use InsertMenu;

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('emp102025', function (Blueprint $table) {
            $table->string('si106_especificacaoempenho', 2000)->change();
            $table->string('si106_nrosequencialtermoaditivo', 3)->change();
        });

        Schema::table('emp302025', function (Blueprint $table) {
            $table->string('si206_nrosequencialtermoaditivo', 3)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
