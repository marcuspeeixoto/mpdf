<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMenuAnularLicitacoes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $menuItemExists = DB::table('configuracoes.db_itensmenu')
                ->where('descricao', 'Anular Licitações')
                ->exists();

        if (!$menuItemExists) {
            DB::transaction(function () {

                $nextId = DB::table('configuracoes.db_itensmenu')->max('id_item') + 1;

                DB::table('configuracoes.db_itensmenu')->insert([
                    'id_item' => $nextId,
                    'descricao' => 'Anular Licitações',
                    'help' => 'Anular Licitações',
                    'funcao' => 'web/patrimonial/licitacoes/procedimentos/anular-licitacoes',
                    'itemativo' => 1,
                    'manutencao' => 1,
                    'desctec' => 'Anular Licitações',
                    'libcliente' => 't',
                ]);

                $moduloId = DB::table('configuracoes.db_modulos')
                    ->where('nome_modulo', 'Licitações')
                    ->value('id_item');

                $oMenuReferencia = DB::selectOne("
                        SELECT
                            m.id_item,
                            m.menusequencia,
                            m.modulo
                        FROM
                            configuracoes.db_menu AS m
                            INNER JOIN configuracoes.db_itensmenu AS i ON m.id_item_filho = i.id_item
                        WHERE
                            i.descricao like 'Anula Licita%'
                            AND (funcao IS NULL OR funcao = '')
                            AND modulo = $moduloId
                    ");

                if ($oMenuReferencia) {
                    DB::table('configuracoes.db_menu')->insert([
                        'id_item' => $oMenuReferencia->id_item,
                        'id_item_filho' => $nextId,
                        'menusequencia' => ($oMenuReferencia->menusequencia + 1),
                        'modulo' => $oMenuReferencia->modulo,
                    ]);
                }

                $oMenuAntigo = DB::selectOne("
                        SELECT
                            i.id_item
                        FROM
                            configuracoes.db_menu AS m
                            INNER JOIN configuracoes.db_itensmenu AS i ON m.id_item_filho = i.id_item
                        WHERE
                            i.descricao like 'Anula Licita%'
                            AND (funcao IS NULL OR funcao = '')
                            AND modulo = $moduloId
                    ");

                if($oMenuAntigo){
                    DB::table('configuracoes.db_itensmenu')
                        ->where('id_item', $oMenuAntigo->id_item)
                        ->update(['libcliente' => false]);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
