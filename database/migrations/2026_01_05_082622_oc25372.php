<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Oc25372 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
//        $responsaveis = \DB::table('ocunidade')
//            ->select('o41_anousu', 'o41_orgao', 'o41_unidade', 'o41_orddespesa', 'o41_ordliquidacao', 'o41_ordpagamento', 'o41_instit')
//            ->where('o41_anousu', 2025)
//            ->orderByRaw("o41_orgao, o41_unidade, o41_instit")
//            ->get();
//
//        foreach ($responsaveis as $responsavel) {
//            \DB::table('ocunidade')
//                ->where('ocunidade.o41_orgao', $responsavel->o41_orgao)
//                ->where('ocunidade.o41_unidade', $responsavel->o41_unidade)
//                ->where('ocunidade.o41_instit', $responsavel->o41_instit)
//                ->where('ocunidade.o41_anousu', 2026)
//                ->update([
//                    'o41_orddespesa' => $responsavel->o41_orddespesa,
//                    'o41_ordliquidacao' => $responsavel->o41_ordliquidacao,
//                    'o41_ordpagamento' => $responsavel->o41_ordpagamento,
//                ]);
//        }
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
