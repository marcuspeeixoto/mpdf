<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAcompanhanteToTfdPassageiroveiculoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tfd.tfd_passageiroveiculo', function (Blueprint $table) {
            $table->integer('tf19_i_acompanhante')->nullable()->after('tf19_i_fica');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tfd.tfd_passageiroveiculo', function (Blueprint $table) {
            $table->dropColumn('tf19_i_acompanhante');
        });
    }
}
