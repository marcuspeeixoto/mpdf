<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddTermosAVencerToMenusAndItensMenu extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE configuracoes.db_menu DISABLE TRIGGER ALL");
        DB::statement("ALTER TABLE configuracoes.db_itensmenu DISABLE TRIGGER ALL");

        $name = mb_convert_encoding('Termos a vencer', 'UTF-8', 'ISO-8859-1');
        $name_item_filho = mb_convert_encoding('Conferência', 'UTF-8', 'ISO-8859-1');

        // Insert 'Termos a vencer' item into configuracoes.db_itensmenu
        DB::table('configuracoes.db_itensmenu')->insert([
            'id_item' => DB::table('configuracoes.db_itensmenu')->max('id_item') + 1,
            'descricao' => $name,
            'help' => $name,
            'funcao' => 'web/patrimonial/licitacoes/relatorios/conferencia/termos-a-vencer',
            'itemativo' => 1,
            'manutencao' => 1,
            'desctec' => $name,
            'libcliente' => 't',
        ]);

        // Insert 'Termos a vencer' into configuracoes.db_menu
        DB::table('configuracoes.db_menu')->insert([
            'id_item' => DB::table('configuracoes.db_itensmenu')->where('descricao', $name_item_filho)->orderByDesc('id_item')->limit(1)->value('id_item'),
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

        $funcoes = [
            'web/patrimonial/licitacoes/relatorios/conferencia/termos-a-vencer'
        ];

        foreach ($funcoes as $funcao) {

            $result = DB::table('configuracoes.db_menu')
                ->where('id_item_filho', function($query) use ($funcao) {
                    $query->select('id_item_filho')
                        ->from('configuracoes.db_menu')
                        ->where('id_item_filho', function($subQuery) use ($funcao) {
                            $subQuery->select(DB::raw('max(id_item)'))
                                ->from('configuracoes.db_itensmenu')
                                ->where('funcao', $funcao);
                        })
                        ->limit(1);
                })
                ->orderBy('id_item', 'desc')
                ->first();

            if ($result) {
                DB::table('configuracoes.db_itensmenu')->where('funcao', $funcao)->delete();
                DB::table('configuracoes.db_menu')->where('id_item_filho', $result->id_item_filho)->delete();
            }
            
        }

        DB::statement("ALTER TABLE configuracoes.db_menu ENABLE TRIGGER ALL");
        DB::statement("ALTER TABLE configuracoes.db_itensmenu ENABLE TRIGGER ALL");
    }
}
