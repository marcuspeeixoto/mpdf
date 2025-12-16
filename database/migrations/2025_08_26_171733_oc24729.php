<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Oc24729 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('orcamento.orcsuplementacaoparametro', function (Blueprint $table) {
            $table->float('o134_percentuallimitesuperavit', 2)->nullable();
            $table->float('o134_percentuallimiteexcesso', 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orcamento.orcsuplementacaoparametro', function (Blueprint $table) {
            $table->dropColumn('o134_percentuallimitesuperavit');
            $table->dropColumn('o134_percentuallimiteexcesso');
        });
    }
}
