<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OC24634AddDb21DatalimiteportalToDbConfigTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('configuracoes.db_config', function (Blueprint $table) {
            $table->date('db21_datalimiteportal')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('configuracoes.db_config', function (Blueprint $table) {
            $table->dropColumn('db21_datalimiteportal');
        });
    }
}
