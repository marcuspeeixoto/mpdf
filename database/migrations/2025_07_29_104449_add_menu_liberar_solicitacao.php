<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMenuLiberarSolicitacao extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $menuItemExists = DB::table('configuracoes.db_itensmenu')
                ->where('descricao', 'Aprovação/Reprovação de Solicitação de Compras')
                ->exists();

        if (!$menuItemExists) {
            DB::transaction(function () {

                $nextId = DB::table('configuracoes.db_itensmenu')->max('id_item') + 1;

                DB::table('configuracoes.db_itensmenu')->insert([
                    'id_item' => $nextId,
                    'descricao' => 'Aprovação/Reprovação de Solicitação de Compras',
                    'help' => 'Aprovação/Reprovação de Solicitação de Compras',
                    'funcao' => 'web/patrimonial/compras/procedimentos/liberar-solicitacao-compras',
                    'itemativo' => 1,
                    'manutencao' => 1,
                    'desctec' => 'Aprovação/Reprovação de Solicitação de Compras',
                    'libcliente' => 't',
                ]);

                $moduloId = DB::table('configuracoes.db_modulos')
                    ->where('nome_modulo', 'Compras')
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
                            i.descricao like 'Solici% de Compras'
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
