<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterNameMenuImportacaoMaterialServicos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
            UPDATE configuracoes.db_itensmenu SET 
                descricao = 'Importar Materiais/Serviços',
                help = 'Importar Materiais/Serviços',
                desctec = 'Importar Materiais/Serviços'
            WHERE
                funcao = 'com1_pcmaterimportacao001.php'
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("
            UPDATE configuracoes.db_itensmenu SET 
                descricao = 'Importar',
                help = 'Importar',
                desctec = 'Importar'
            WHERE
                funcao = 'com1_pcmaterimportacao001.php'
        ");
    }
}
