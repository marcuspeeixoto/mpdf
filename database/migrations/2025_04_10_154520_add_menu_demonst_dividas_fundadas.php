<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddMenuDemonstDividasFundadas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE configuracoes.db_menu DISABLE TRIGGER ALL");
        DB::statement("ALTER TABLE configuracoes.db_itensmenu DISABLE TRIGGER ALL");

        $menuItemExists = DB::table('configuracoes.db_itensmenu')
                        ->where('descricao', 'DEMONST DÍVIDAS FUNDADAS')
                        ->exists();

        if (!$menuItemExists) {
            DB::transaction(function () {

                $nextId = DB::table('configuracoes.db_itensmenu')->max('id_item') + 1;

                DB::table('configuracoes.db_itensmenu')->insert([
                    'id_item' => $nextId,
                    'descricao' => 'DEMONST DÍVIDAS FUNDADAS',
                    'help' => 'DEMONST DÍVIDAS FUNDADAS',
                    'funcao' => 'con2_ddc001.php',
                    'itemativo' => 1, 
                    'manutencao' => 1,
                    'desctec' => 'DEMONST DÍVIDAS FUNDADAS',
                    'libcliente' => 't',
                ]);

                $parentMenuId = DB::table('configuracoes.db_menu AS m')
                    ->join('configuracoes.db_itensmenu AS i', 'm.id_item_filho', '=', 'i.id_item')
                    ->where('i.descricao', 'like', 'Receita Ensino (Anexo II)')
                    ->value('m.id_item');

                $moduleId = DB::table('configuracoes.db_modulos')
                    ->where('nome_modulo', 'Contabilidade')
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

        DB::statement("ALTER TABLE configuracoes.db_menu ENABLE TRIGGER ALL");
        DB::statement("ALTER TABLE configuracoes.db_itensmenu ENABLE TRIGGER ALL");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
