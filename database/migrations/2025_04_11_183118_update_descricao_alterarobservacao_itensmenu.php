<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateDescricaoAlterarobservacaoItensmenu extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("UPDATE db_itensmenu SET descricao = 'Alterações Pontuais' WHERE descricao = 'Alterar Observação'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("UPDATE db_itensmenu SET descricao = 'Alterar Observação' WHERE descricao = 'Alterações Pontuais'");
    }
}
