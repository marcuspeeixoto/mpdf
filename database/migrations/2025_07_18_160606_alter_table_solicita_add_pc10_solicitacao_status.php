<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableSolicitaAddPc10SolicitacaoStatus extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('compras.solicita', function(Blueprint $table){
            $table->bigInteger('pc10_solicitacaostatus')->nullable();
            $table
                ->foreign('pc10_solicitacaostatus')
                ->references('pc98_codigo')
                ->on('compras.solicitacaostatus');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('compras.solicita', function(Blueprint $table){
            $table->dropForeign(['pc10_solicitacaostatus']);
            $table->dropColumn('pc10_solicitacaostatus');
        });
    }
}
