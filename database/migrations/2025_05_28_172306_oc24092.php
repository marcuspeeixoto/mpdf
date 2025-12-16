<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class Oc24092 extends Migration
{
    public function up()
    {
        $this->criarItensMenu();
    }

    public function criarItensMenu()
    {
        DB::statement("SELECT setval('db_itensmenu_id_item_seq', (SELECT MAX(id_item) FROM db_itensmenu))");
        DB::table('db_itensmenu')->insert([
            [
                'id_item' => DB::raw('(SELECT MAX(id_item)+1 FROM db_itensmenu)'),
                'descricao' => 'Relatorio Servidores Por Sexo',
                'help' => 'Relatorio Servidores Por Sexo',
                'funcao' => 'pes2_relsexo001.php',
                'itemativo' => 1,
                'manutencao' => 1,
                'desctec' => 'Relatorio Servidores Por Sexo',
                'libcliente' => true
            ]
        ]);

        DB::table('db_menu')->insert([
            'id_item' => 5325,
            'id_item_filho' => DB::table('db_itensmenu')
                ->where('help', 'Relatorio Servidores Por Sexo')
                ->value('id_item'),
            'menusequencia' => DB::table('db_menu')
                ->where('id_item', 5325)
                ->max('menusequencia') + 1,
            'modulo' => 952
        ]);
    }

    public function down()
    {
        DB::table('db_menu')
            ->where('id_item_filho', DB::table('db_itensmenu')
                ->where('help', 'Relatorio Servidores Por Sexo')
                ->value('id_item'))
            ->delete();

        DB::table('db_itensmenu')
            ->where('help', 'Relatorio Servidores Por Sexo')
            ->delete();

        DB::statement("SELECT setval('db_itensmenu_id_item_seq', (SELECT MAX(id_item) FROM db_itensmenu))");
    }
}
