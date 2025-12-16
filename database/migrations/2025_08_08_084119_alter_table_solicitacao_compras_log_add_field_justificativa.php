<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableSolicitacaoComprasLogAddFieldJustificativa extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('compras.solicitacaocompraslog', function(Blueprint $table){
            $table->text('pc99_justificativa')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('compras.solicitacaocompraslog', function(Blueprint $table){
            $table->dropColumn('pc99_justificativa');
        });
    }
}
