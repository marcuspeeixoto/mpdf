<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterRegisterPlanoDeContratacao extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("UPDATE db_itensmenu SET funcao = 'web/patrimonial/compras/procedimentos/plano-de-contratacao' WHERE funcao = 'com_planodecontratacao001.php'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("UPDATE db_itensmenu SET funcao = 'com_planodecontratacao001.php' WHERE funcao = 'web/patrimonial/compras/procedimentos/plano-de-contratacao'");
    }
}
