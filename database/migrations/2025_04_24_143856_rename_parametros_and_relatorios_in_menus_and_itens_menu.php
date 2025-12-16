<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class RenameParametrosAndRelatoriosInMenusAndItensMenu extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE configuracoes.db_menu DISABLE TRIGGER ALL");
        DB::statement("ALTER TABLE configuracoes.db_itensmenu DISABLE TRIGGER ALL");

        // Atualizar "Parametros" para "Par鈓etros"
        DB::table('configuracoes.db_itensmenu')
            ->where('descricao', 'Parametros')
            ->where('funcao', 'web/patrimonial/licitacoes/procedimentos/julgamento-por-lance/parametros')
            ->update([
                'descricao' => 'Par芒metros',
                'help' => 'Par芒metros',
                'desctec' => 'Par芒metros'
            ]);

        // Atualizar "Relatorios" para "Relat髍ios"
        DB::table('configuracoes.db_itensmenu')
            ->where('descricao', 'Relatorios')
            ->where('funcao', 'web/patrimonial/licitacoes/procedimentos/julgamento-por-lance/relatorios')
            ->update([
                'descricao' => 'Relat贸rios',
                'help' => 'Relat贸rios',
                'desctec' => 'Relat贸rios'
            ]);

        DB::statement("ALTER TABLE configuracoes.db_menu ENABLE TRIGGER ALL");
        DB::statement("ALTER TABLE configuracoes.db_itensmenu ENABLE TRIGGER ALL");
    }

    public function down()
    {
        DB::statement("ALTER TABLE configuracoes.db_menu DISABLE TRIGGER ALL");
        DB::statement("ALTER TABLE configuracoes.db_itensmenu DISABLE TRIGGER ALL");

        // Reverter "Par鈓etros" para "Parametros"
        DB::table('configuracoes.db_itensmenu')
            ->where('descricao', 'Par芒metros')
            ->where('funcao', 'web/patrimonial/licitacoes/procedimentos/julgamento-por-lance/parametros')
            ->update([
                'descricao' => 'Parametros',
                'help' => 'Parametros',
                'desctec' => 'Parametros'
            ]);

        // Reverter "Relat髍ios" para "Relatorios"
        DB::table('configuracoes.db_itensmenu')
            ->where('descricao', 'Relat贸rios')
            ->where('funcao', 'web/patrimonial/licitacoes/procedimentos/julgamento-por-lance/relatorios')
            ->update([
                'descricao' => 'Relatorios',
                'help' => 'Relatorios',
                'desctec' => 'Relatorios'
            ]);

        DB::statement("ALTER TABLE configuracoes.db_menu ENABLE TRIGGER ALL");
        DB::statement("ALTER TABLE configuracoes.db_itensmenu ENABLE TRIGGER ALL");
    }
}