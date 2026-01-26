<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class Oc25461RenameBensNovoEAntigo extends Migration
{
    public function up()
    {
        // Bens -> Bens (antigo)
        DB::table('configuracoes.db_itensmenu')
            ->where('funcao', 'func_consbens.php')
            ->update([
                'descricao' => 'Bens (antigo)',
                'libcliente' => false
            ]);

        // Bens (novo) -> Bens
        DB::table('configuracoes.db_itensmenu')
            ->where('funcao', 'func_consbens000.php')
            ->update([
                'descricao' => 'Bens'
            ]);
    }

    public function down()
    {
        // Bens (antigo) -> Bens
        DB::table('configuracoes.db_itensmenu')
            ->where('funcao', 'func_consbens.php')
            ->update([
                'descricao' => 'Bens',
                'libcliente' => true
            ]);

        // Bens -> Bens (novo)
        DB::table('configuracoes.db_itensmenu')
            ->where('funcao', 'func_consbens000.php')
            ->update([
                'descricao' => 'Bens (novo)'
            ]);
    }
}
