<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMenuRevogarLicitacoes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $menuItemExists = DB::table('configuracoes.db_itensmenu')
                ->where('descricao', 'Revogar Licitações')
                ->exists();

        if (!$menuItemExists) {
            DB::transaction(function () {

                $nextId = DB::table('configuracoes.db_itensmenu')->max('id_item') + 1;

                DB::table('configuracoes.db_itensmenu')->insert([
                    'id_item' => $nextId,
                    'descricao' => 'Revogar Licitações',
                    'help' => 'Revogar Licitações',
                    'funcao' => 'web/patrimonial/licitacoes/procedimentos/revogar-licitacoes',
                    'itemativo' => 1,
                    'manutencao' => 1,
                    'desctec' => 'Revogar Licitações',
                    'libcliente' => 't',
                ]);

                $moduloId = DB::table('configuracoes.db_modulos')
                    ->where('nome_modulo', 'Licitações')
                    ->value('id_item');

                $oSolicitacaoCompra = DB::selectOne("
                        SELECT
                            m.id_item,
                            m.menusequencia,
                            m.modulo
                        FROM
                            configuracoes.db_menu AS m
                            INNER JOIN configuracoes.db_itensmenu AS i ON m.id_item_filho = i.id_item
                        WHERE
                            i.descricao like 'Revogar Licita%'
                            AND (funcao IS NULL OR funcao = '')
                            AND modulo = $moduloId
                    ");

                if ($oSolicitacaoCompra) {
                    DB::table('configuracoes.db_menu')->insert([
                        'id_item' => $oSolicitacaoCompra->id_item,
                        'id_item_filho' => $nextId,
                        'menusequencia' => ($oSolicitacaoCompra->menusequencia + 1),
                        'modulo' => $oSolicitacaoCompra->modulo,
                    ]);
                }

                $oMenuAntigo = DB::selectOne("
                        SELECT
                            i.id_item
                        FROM
                            configuracoes.db_menu AS m
                            INNER JOIN configuracoes.db_itensmenu AS i ON m.id_item_filho = i.id_item
                        WHERE
                            i.descricao like 'Revogar Licita%'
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
