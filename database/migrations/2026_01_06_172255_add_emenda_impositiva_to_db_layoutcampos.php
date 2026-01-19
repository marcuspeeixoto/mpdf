<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddEmendaImpositivaToDbLayoutcampos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       DB::statement("
            INSERT INTO configuracoes.db_layoutcampos
            (
                db52_codigo,
                db52_layoutlinha,
                db52_nome,
                db52_descr,
                db52_layoutformat,
                db52_posicao,
                db52_default,
                db52_tamanho,
                db52_ident,
                db52_imprimir,
                db52_alinha,
                db52_obs,
                db52_quebraapos
            )
            VALUES
            (
                (SELECT COALESCE(MAX(db52_codigo), 0) + 1 FROM configuracoes.db_layoutcampos),
                394,
                'emendaImpositiva',
                'EMENDA MUNICIPAL IMPOSITIVA',
                14,
                48,
                '',
                1,
                false,
                true,
                'd',
                '',
                0
            )
        ");

        // UPDATE
        DB::table('configuracoes.db_layoutcampos')
            ->where('db52_layoutlinha', 394)
            ->where('db52_nome', 'vlTotalrecurso')
            ->where('db52_descr', 'VALOR TOTAL DOS RECURSOS')
            ->update([
                'db52_posicao' => 49
            ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Remove o campo inserido
        DB::table('configuracoes.db_layoutcampos')
            ->where('db52_layoutlinha', 394)
            ->where('db52_nome', 'emendaImpositiva')
            ->where('db52_descr', 'EMENDA MUNICIPAL IMPOSITIVA')
            ->delete();

        // Reverte a posição (ajuste se o valor anterior for diferente)
        DB::table('configuracoes.db_layoutcampos')
            ->where('db52_layoutlinha', 394)
            ->where('db52_nome', 'vlTotalrecurso')
            ->where('db52_descr', 'VALOR TOTAL DOS RECURSOS')
            ->update([
                'db52_posicao' => 48
            ]);
    }
}
