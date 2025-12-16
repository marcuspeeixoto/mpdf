<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateMenusLicitacao extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("UPDATE db_menu SET menusequencia = 1 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE funcao IN ('lic_licitacoes.php')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 2 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE funcao IN ('lic_dispensasinexigibilidades.php')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 3 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE descricao IN ('Cadastro de Edital')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 4 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE funcao IN ('lic1_fornec001.php')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 5 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE funcao IN ('lic1_lancavallic001.php')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 6 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE funcao IN ('lic1_liclicitacancjulg001.php')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 7 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE funcao IN ('lic_pareceres001.php')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 8 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE funcao IN ('lic1_habilitacaofornecedor.php')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 9 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE descricao IN ('Publicação Termo de Ratificação')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 10 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE descricao IN ('Adjudicação')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 11 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE descricao IN ('Homologação')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 12 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE funcao IN ('lic1_pccflicitanum002.php')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 13 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE descricao IN ('Ata de Registro de Preço')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 14 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE descricao IN ('Termo de Credenciamento')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 15 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE funcao IN ('con4_adesaoregistroprecos001.php')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 16 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE descricao IN ('PNCP')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 17 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE desctec IN ('Gerar SICOM')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 18 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE funcao IN ('lic1_importajulgamento001.php')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 19 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE descricao IN ('Julgamento por Lance')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 20 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE funcao IN ('lic4_geraaut001.php')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 21 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE funcao IN ('lic4_anulaaut001.php')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_menu SET menusequencia = 22 WHERE id_item_filho = (SELECT id_item FROM db_itensmenu WHERE funcao IN ('lic1_licitaparam002.php')) AND id_item = 1818 AND modulo = 381;");
        DB::statement("UPDATE db_itensmenu SET itemativo = 2 WHERE descricao = 'Edital';");
        DB::statement("UPDATE db_itensmenu SET itemativo = 2 WHERE descricao = 'Ata';");
        DB::statement("UPDATE db_itensmenu SET itemativo = 2 WHERE descricao = 'Cadastro de Parecer';");
        DB::statement("UPDATE db_itensmenu SET itemativo = 2 WHERE descricao = 'Adesão de registro de preço';");
        DB::statement("UPDATE db_menu SET id_item = (SELECT id_item FROM db_itensmenu WHERE descricao IN ('PNCP')) WHERE modulo = 381 AND id_item_filho = (SELECT id_item FROM db_itensmenu WHERE descricao IN ('Anexos Envio PNCP'));");
        DB::statement("UPDATE db_menu SET id_item = (SELECT id_item FROM db_itensmenu WHERE help IN ('Cadastro de Licitação')) WHERE modulo = 381 AND id_item_filho = (select db_itensmenu.id_item from db_itensmenu inner join db_menu on db_itensmenu.id_item = id_item_filho where descricao in ('Registro de Preço') and modulo = 381);");
        DB::statement("UPDATE db_menu SET id_item = (SELECT id_item FROM db_itensmenu WHERE help IN ('Cadastro de Licitação')) WHERE modulo = 381 AND id_item_filho = (SELECT id_item FROM db_itensmenu WHERE descricao IN ('Trocar Fornecedor'));");
        DB::statement("UPDATE db_menu SET id_item = (SELECT id_item FROM db_itensmenu WHERE help IN ('Cadastro de Licitação')) WHERE modulo = 381 AND id_item_filho = (SELECT id_item FROM db_itensmenu WHERE descricao IN ('Acessa Itens'));");
        DB::statement("UPDATE db_itensmenu SET descricao = 'Licitação Deserta' WHERE descricao = 'Deserta';");
        DB::statement("UPDATE db_itensmenu SET descricao = 'Revogar Licitação' WHERE descricao = 'Revoga Licitação'");
        DB::statement("UPDATE db_itensmenu SET descricao = 'Licitação Fracassada' WHERE descricao = 'Fracassada'");
        DB::statement("UPDATE db_itensmenu SET descricao = 'Importar Julgamento-Plataformas Externas' WHERE descricao = 'Importar Julgamento';");
        DB::statement("UPDATE db_itensmenu SET descricao = 'Gerar Autorização da Licitação' WHERE descricao = 'Gera Autorização';");
        DB::statement("UPDATE db_itensmenu SET descricao = 'Rotinas Administrativas' WHERE help = 'Cadastro de Licitação';");
        DB::statement("update db_menu set id_item = 1818,menusequencia = 150 where id_item_filho = (select id_item from db_itensmenu where descricao = 'Rotinas Administrativas') and modulo = 381 ;");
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
