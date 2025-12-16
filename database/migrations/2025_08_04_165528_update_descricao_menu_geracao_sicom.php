<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateDescricaoMenuGeracaoSicom extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("UPDATE db_itensmenu SET descricao = 'Editais e Licitações' WHERE funcao = 'lic1_gerararquivossicom.php'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("UPDATE db_itensmenu SET descricao = 'Geração de Arquivos' WHERE funcao = 'lic1_gerararquivossicom.php'");
    }
}
