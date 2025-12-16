<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddLancesRelatoriosParametrosToMenusAndItensmenuRelativeIdItemInDbMenu extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE configuracoes.db_menu DISABLE TRIGGER ALL");
        DB::statement("ALTER TABLE configuracoes.db_itensmenu DISABLE TRIGGER ALL");

        // Insert 'Fase de Lances' item into configuracoes.db_itensmenu
        DB::table('configuracoes.db_itensmenu')->insert([
            'id_item' => DB::raw('(select max(id_item)+1 from configuracoes.db_itensmenu)'),
            'descricao' => 'Fase de Lances',
            'help' => 'Fase de Lances',
            'funcao' => 'web/patrimonial/licitacoes/procedimentos/julgamento-por-lance/fase-de-lances',
            'itemativo' => 1,
            'manutencao' => 1,
            'desctec' => 'Fase de Lances',
            'libcliente' => 't',
        ]);

        // Insert 'Fase de Lances' into configuracoes.db_menu
        DB::table('configuracoes.db_menu')->insert([
            'id_item' => DB::raw("(select id_item from db_itensmenu where descricao = 'Julgamento por Lance')"),
            'id_item_filho' => DB::raw("(select id_item from db_itensmenu where funcao = 'web/patrimonial/licitacoes/procedimentos/julgamento-por-lance/fase-de-lances')"),
            'menusequencia' => 2,
            'modulo' => 381,
        ]);

        // Insert 'Relat�rios' item into configuracoes.db_itensmenu
        DB::table('configuracoes.db_itensmenu')->insert([
            'id_item' => DB::raw('(select max(id_item)+1 from configuracoes.db_itensmenu)'),
            'descricao' => 'Relatórios',
            'help' => 'Relatórios',
            'funcao' => 'web/patrimonial/licitacoes/procedimentos/julgamento-por-lance/relatorios',
            'itemativo' => 1,
            'manutencao' => 1,
            'desctec' => 'Relatórios',
            'libcliente' => 't',
        ]);

        // Insert 'Relat�rios' into configuracoes.db_menu
        DB::table('configuracoes.db_menu')->insert([
            'id_item' => DB::raw("(select id_item from db_itensmenu where descricao = 'Julgamento por Lance')"),
            'id_item_filho' => DB::raw("(select id_item from db_itensmenu where funcao = 'web/patrimonial/licitacoes/procedimentos/julgamento-por-lance/relatorios')"),
            'menusequencia' => 3,
            'modulo' => 381,
        ]);

        // Insert 'Par�metros' item into configuracoes.db_itensmenu
        DB::table('configuracoes.db_itensmenu')->insert([
            'id_item' => DB::raw('(select max(id_item)+1 from configuracoes.db_itensmenu)'),
            'descricao' => 'Parâmetros',
            'help' => 'Parâmetros',
            'funcao' => 'web/patrimonial/licitacoes/procedimentos/julgamento-por-lance/parametros',
            'itemativo' => 1,
            'manutencao' => 1,
            'desctec' => 'Parâmetros',
            'libcliente' => 't',
        ]);

        // Insert 'Par�metros' into configuracoes.db_menu
        DB::table('configuracoes.db_menu')->insert([
            'id_item' => DB::raw("(select id_item from db_itensmenu where descricao = 'Julgamento por Lance')"),
            'id_item_filho' => DB::raw("(select id_item from db_itensmenu where funcao = 'web/patrimonial/licitacoes/procedimentos/julgamento-por-lance/parametros')"),
            'menusequencia' => 4,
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
            'web/patrimonial/licitacoes/procedimentos/julgamento-por-lance/fase-de-lances', 
            'web/patrimonial/licitacoes/procedimentos/julgamento-por-lance/relatorios', 
            'web/patrimonial/licitacoes/procedimentos/julgamento-por-lance/parametros'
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
