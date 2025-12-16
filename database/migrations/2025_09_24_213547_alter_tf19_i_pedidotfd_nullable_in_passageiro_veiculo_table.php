<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTf19IPedidotfdNullableInPassageiroVeiculoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tfd.tfd_passageiroveiculo', function (Blueprint $table) {
            $table->integer('tf19_i_pedidotfd')->nullable()->change();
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
            $table->integer('tf19_i_pedidotfd')->nullable(false)->change();
        });
    }
}
