<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Oc25222AddC218VariacaodemaisobrigacoesintegrantesdcToDadoscomplementareslrfTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dadoscomplementareslrf', function (Blueprint $table) {
            $table->float('c218_variacaodemaisobrigacoesintegrantesdc')
                  ->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dadoscomplementareslrf', function (Blueprint $table) {
            $table->dropColumn('c218_variacaodemaisobrigacoesintegrantesdc');
        });
    }
}
