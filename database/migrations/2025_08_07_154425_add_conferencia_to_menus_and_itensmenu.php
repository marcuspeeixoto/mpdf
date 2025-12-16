<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddConferenciaToMenusAndItensMenu extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE configuracoes.db_menu DISABLE TRIGGER ALL");
        DB::statement("ALTER TABLE configuracoes.db_itensmenu DISABLE TRIGGER ALL");

        $name = mb_convert_encoding('Conferência', 'UTF-8', 'ISO-8859-1');

        // Insert 'Conferência' item into configuracoes.db_itensmenu
        DB::table('configuracoes.db_itensmenu')->insert([
            'id_item' => DB::raw('(select max(id_item)+1 from configuracoes.db_itensmenu)'),
            'descricao' => $name,
            'help' => $name,
            'funcao' => '',
            'itemativo' => 1,
            'manutencao' => 1,
            'desctec' => $name,
            'libcliente' => 't',
        ]);

        // Insert 'Conferência' into configuracoes.db_menu
        DB::table('configuracoes.db_menu')->insert([
            'id_item' => '1797',
            'id_item_filho' => DB::raw('(select max(id_item) from configuracoes.db_itensmenu)'),
            'id_item_filho' => DB::table('configuracoes.db_itensmenu')->where('descricao', $name)->orderByDesc('id_item')->limit(1)->value('id_item'),
            'menusequencia' => 1,
            'modulo' => 381,
        ]);

        DB::statement("ALTER TABLE configuracoes.db_menu ENABLE TRIGGER ALL");
        DB::statement("ALTER TABLE configuracoes.db_itensmenu ENABLE TRIGGER ALL");
    }

    public function down()
    {
        DB::statement("ALTER TABLE configuracoes.db_menu DISABLE TRIGGER ALL");
        DB::statement("ALTER TABLE configuracoes.db_itensmenu DISABLE TRIGGER ALL");

        $descriptions = [mb_convert_encoding('Conferência', 'UTF-8', 'ISO-8859-1')];

        foreach ($descriptions as $description) {

            $result = DB::table('configuracoes.db_menu')
                ->where('id_item_filho', function($query) use ($description) {
                    $query->select('id_item_filho')
                        ->from('configuracoes.db_menu')
                        ->where('id_item_filho', function($subQuery) use ($description) {
                            $subQuery->select(DB::raw('max(id_item)'))
                                ->from('configuracoes.db_itensmenu')
                                ->where('descricao', $description);
                        })
                        ->limit(1);
                })
                ->orderBy('id_item', 'desc')
                ->first();

            if ($result) {
                DB::table('configuracoes.db_itensmenu')->where('descricao', $description)->delete();
                DB::table('configuracoes.db_menu')->where('id_item_filho', $result->id_item_filho)->delete();
            }
            
        }

        DB::statement("ALTER TABLE configuracoes.db_menu ENABLE TRIGGER ALL");
        DB::statement("ALTER TABLE configuracoes.db_itensmenu ENABLE TRIGGER ALL");
    }
}
