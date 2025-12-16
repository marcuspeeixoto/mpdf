<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateDescricaoMenuRelatorioUsuarios extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("UPDATE db_itensmenu SET descricao = 'Relatório de Usuários Ativos e Inativos' WHERE funcao = 'sys1_relatoriodeusuarios.php'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("UPDATE db_itensmenu SET descricao = 'Relatório de Usuários' WHERE funcao = 'sys1_relatoriodeusuarios.php'");
    }
}
