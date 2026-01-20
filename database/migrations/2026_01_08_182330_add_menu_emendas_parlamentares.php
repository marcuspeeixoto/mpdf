<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Support\Database\InsertMenu;

class AddMenuEmendasParlamentares extends Migration
{
     use InsertMenu;

    private const NOVO_MENU_DESC = 'Emendas Parlamentares';
    private const NOVO_MENU_HELPER = 'Emendas Parlamentares no modulo Contabilidade';
    private const DESCR_MENU_PAI = 'Cadastros';
    private const NOME_MODULO = 'Contabilidade';

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $linkMenu = 'con1_emendasparlamentares001.php';

        $this->insertItemMenu(self::NOVO_MENU_DESC, $linkMenu, self::NOVO_MENU_HELPER);
        $this->insertMenu(self::DESCR_MENU_PAI, self::NOME_MODULO);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $subQuery = DB::table('configuracoes.db_itensmenu')
            ->select('id_item')
            ->where('descricao', self::NOVO_MENU_DESC)
            ->where('help', self::NOVO_MENU_HELPER);

        DB::table('configuracoes.db_menu')
            ->whereIn('id_item_filho', $subQuery)
            ->delete();

        DB::table('configuracoes.db_itensmenu')
            ->where('descricao', self::NOVO_MENU_DESC)
            ->where('help', self::NOVO_MENU_HELPER)
            ->delete();
    }
}
