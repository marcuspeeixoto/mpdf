<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use \App\Support\Database\InsertMenu;

class AddmenuCgs extends Migration
{
    use InsertMenu;

    private const NOVO_MENU_DESC = 'Lista de CGS';
    private const ID_MENU_PAI = 8324;
    private const ID_MODULO = 8322;
    private const FUNCAO = 'web/regulacao/cgs/lista';

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::transaction(function () {
            // 1. Encontra o próximo ID disponível e insere um novo item de menu
            $nextIdItem = DB::table('configuracoes.db_itensmenu')->max('id_item') + 1;

            DB::table('configuracoes.db_itensmenu')->insert([
                'id_item'     => $nextIdItem,
                'descricao'   => self::NOVO_MENU_DESC,
                'help'        => self::NOVO_MENU_DESC,
                'funcao'      => self::FUNCAO,
                'itemativo'   => '1',
                'manutencao'  => '1',
                'desctec'     => self::NOVO_MENU_DESC,
                'libcliente'  => 'true',
            ]);

            // 2. Encontra o próximo número de sequência e insere o item no menu pai
            $nextSequencia = DB::table('configuracoes.db_menu')
                    ->where('id_item', self::ID_MENU_PAI)
                    ->max('menusequencia') + 1;

            DB::table('configuracoes.db_menu')->insert([
                'id_item'       => self::ID_MENU_PAI,
                'id_item_filho' => $nextIdItem,
                'menusequencia' => $nextSequencia,
                'modulo'        => self::ID_MODULO,
            ]);
        });
    }


    public function down()
    {
        $subQuery = DB::table('configuracoes.db_itensmenu')
            ->select('id_item')
            ->where('descricao', self::NOVO_MENU_DESC);

        DB::table('configuracoes.db_menu')
            ->whereIn('id_item_filho', $subQuery)
            ->delete();

        DB::table('configuracoes.db_itensmenu')
            ->where('descricao', self::NOVO_MENU_DESC)
            ->delete();
    }
}
