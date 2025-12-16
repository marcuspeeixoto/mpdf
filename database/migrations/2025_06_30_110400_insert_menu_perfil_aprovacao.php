<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InsertMenuPerfilAprovacao extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $menuItemExists = DB::table('configuracoes.db_itensmenu')
                ->where('descricao', 'Perfis de Aprovação (Solicitação de Compras)')
                ->exists();

        if (!$menuItemExists) {
            DB::transaction(function () {

                $nextId = DB::table('configuracoes.db_itensmenu')->max('id_item') + 1;

                DB::table('configuracoes.db_itensmenu')->insert([
                    'id_item' => $nextId,
                    'descricao' => 'Perfis de Aprovação (Solicitação de Compras)',
                    'help' => 'Perfis de Aprovação (Solicitação de Compras)',
                    'funcao' => 'web/patrimonial/compras/cadastros/perfil-aprovacao-solicitacao-compras',
                    'itemativo' => 1,
                    'manutencao' => 1,
                    'desctec' => 'Perfis de Aprovação (Solicitação de Compras)',
                    'libcliente' => 't',
                ]);

                $moduleId = DB::table('configuracoes.db_modulos')
                    ->where('nome_modulo', 'Compras')
                    ->value('id_item');

                $parentMenuId = DB::table('configuracoes.db_menu AS m')
                    ->join('configuracoes.db_itensmenu AS i', 'm.id_item_filho', '=', 'i.id_item')
                    ->where('i.descricao', 'like', 'Cadastros')
                    ->where('modulo', '=', $moduleId)
                    ->value('i.id_item');

                if ($parentMenuId && $moduleId) {
                    DB::table('configuracoes.db_menu')->insert([
                        'id_item' => $parentMenuId,
                        'id_item_filho' => $nextId,
                        'menusequencia' => 1009,
                        'modulo' => $moduleId,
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
