<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;


class InsertDeclaracaoEnvioSicomMenu extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
            INSERT INTO configuracoes.db_itensmenu VALUES (
                (select max(id_item)+1 from configuracoes.db_itensmenu),
                'Declaração de Envio - SICOM',
                'Declaração de Envio - SICOM',
                'lic2_declaracaosicom001.php',
                1,
                1,
                'Declaração de Envio - SICOM',
                't'
            );
        ");

        DB::statement("
            INSERT INTO configuracoes.db_menu
            VALUES (
                    1797,
                (
                    SELECT MAX(id_item)
                    FROM db_itensmenu
                ),
                (
                    SELECT MAX(menusequencia) + 1
                    FROM db_menu
                    WHERE id_item = 1797
                    AND modulo = 381
                ),
                381
            );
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
            DELETE FROM configuracoes.db_menu 
            WHERE id_item_filho = (
                SELECT id_item FROM db_itensmenu WHERE descricao = 'Declaração de Envio - SICOM'
            );
        ");

        DB::statement("
            DELETE FROM configuracoes.db_itensmenu WHERE descricao = 'Declaração de Envio - SICOM';
        ");
    }
}
