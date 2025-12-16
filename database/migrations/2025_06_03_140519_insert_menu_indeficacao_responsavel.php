<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InsertMenuIndeficacaoResponsavel extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
        public function up()
    {

        $menuItemExists = DB::table('configuracoes.db_itensmenu')
                        ->where('descricao', 'Identificação de Responsáveis Licitação')
                        ->exists();

        if (!$menuItemExists) {
            DB::transaction(function () {

                $nextId = DB::table('configuracoes.db_itensmenu')->max('id_item') + 1;

                DB::table('configuracoes.db_itensmenu')->insert([
                    'id_item' => $nextId,
                    'descricao' => 'Identificação de Responsáveis Licitação',
                    'help' => 'Identificação de Responsáveis Licitação',
                    'funcao' => 'web/patrimonial/licitacoes/cadastros/identificacao-responsaveis-licitacao',
                    'itemativo' => 1,
                    'manutencao' => 1,
                    'desctec' => 'Identificação de Responsáveis Licitação',
                    'libcliente' => 't',
                ]);

                $parentMenuId = DB::table('configuracoes.db_menu AS m')
                    ->join('configuracoes.db_itensmenu AS i', 'm.id_item_filho', '=', 'i.id_item')
                    ->where('i.descricao', 'like', 'Cadastros')
                    ->where('modulo', '=', 381)
                    ->value('i.id_item');

                $moduleId = DB::table('configuracoes.db_modulos')
                    ->where('nome_modulo', 'Licitações')
                    ->value('id_item');

                if ($parentMenuId && $moduleId) {
                    DB::table('configuracoes.db_menu')->insert([
                        'id_item' => $parentMenuId,
                        'id_item_filho' => $nextId,
                        'menusequencia' => 212,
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
