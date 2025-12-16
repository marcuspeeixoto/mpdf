<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class Oc24737UpdateRemuneracaoOrcfontes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
       
        $dadosanos = DB::table('conaberturaexe')
                    ->join('db_config', 'db_config.codigo', '=', 'conaberturaexe.c91_instit')
                    ->join('db_usuarios', 'db_usuarios.id_usuario', '=', 'conaberturaexe.c91_id_usuario')
                    ->join('cgm', 'cgm.z01_numcgm', '=', 'db_config.numcgm')
                    ->where('conaberturaexe.c91_tipo', 1)
                    ->where('conaberturaexe.c91_instit', 1)
                    ->where('conaberturaexe.c91_anousudestino', '>=', 2025)
                    ->select('c91_anousudestino')
                    ->get();

        foreach ($dadosanos as $dadoano) { 

            $resultados = DB::table('orcamento.orcfontes')
            ->join('conplanoorcamento', function($join) {
                $join->on('conplanoorcamento.c60_estrut', '=', 'orcfontes.o57_fonte')
                    ->on('conplanoorcamento.c60_anousu', '=', 'orcfontes.o57_anousu');
            })
            ->join('conplanoorcamentoanalitica', function($join) {
                $join->on('conplanoorcamento.c60_codcon', '=', 'conplanoorcamentoanalitica.c61_codcon')
                    ->on('conplanoorcamento.c60_anousu', '=', 'conplanoorcamentoanalitica.c61_anousu');
            })
            ->where('conplanoorcamento.c60_anousu', $dadoano->c91_anousudestino)
            ->where('conplanoorcamento.c60_estrut', 'like', '413210101%')
            ->select('orcfontes.o57_codfon', 'conplanoorcamentoanalitica.c61_codigo')
            ->get();

            foreach ($resultados as $resultado) {

                DB::table('orcamento.orcfontes')
                    ->where('o57_fonte', 'like', '413210101%')
                    ->where('o57_codfon', $resultado->o57_codfon)
                    ->where('o57_anousu', $dadoano->c91_anousudestino)
                    ->update(['o57_descr' => 'REMUNERAÇÃO DE DEPÓSITOS BANCÁRIOS FONTE '.$resultado->c61_codigo, 'o57_finali' => 'REMUNERAÇÃO DE DEPÓSITOS BANCÁRIOS FONTE '.$resultado->c61_codigo]);
            }
        }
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
