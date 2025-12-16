<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddMenuLiquidacaoPorLote extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        $menuItemExists = DB::table('configuracoes.db_itensmenu')
                        ->where('descricao', 'Liquidação por Lote')
                        ->exists();            

        if (!$menuItemExists) {
            DB::transaction(function () {

                $nextId = DB::table('configuracoes.db_itensmenu')->max('id_item') + 1;

                DB::table('configuracoes.db_itensmenu')->insert([
                    'id_item' => $nextId,
                    'descricao' => 'Liquidação por Lote',
                    'help' => 'Liquidação por Lote',
                    'funcao' => 'emp1_liquidacaolote001.php',
                    'itemativo' => 1, 
                    'manutencao' => 1,
                    'desctec' => 'Liquidação por Lote',
                    'libcliente' => 't',
                ]);

                $parentMenuId = DB::table('configuracoes.db_menu AS m')
                    ->join('configuracoes.db_itensmenu AS i', 'm.id_item_filho', '=', 'i.id_item')
                    ->where('i.descricao', 'like', 'Liquidar Empenho')
                    ->value('m.id_item');

                $moduleId = DB::table('configuracoes.db_modulos')
                    ->where('nome_modulo', 'Empenho')
                    ->value('id_item');
                
                if ($parentMenuId && $moduleId) {
                    DB::table('configuracoes.db_menu')->insert([
                        'id_item' => $parentMenuId,
                        'id_item_filho' => $nextId,
                        'menusequencia' => 12,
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
