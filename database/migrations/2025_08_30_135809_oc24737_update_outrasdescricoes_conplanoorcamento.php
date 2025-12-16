<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


class Oc24737UpdateOutrasdescricoesConplanoorcamento extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
       
        $updates = [
            '417500000000000' => 'TRANSFERÊNCIAS DE OUTRAS INSTITUIÇÕES PÚBLICAS',
            '417600000000000' => 'TRANSFERÊNCIAS DO EXTERIOR',
            '417240100000000' => 'DESATIVADA',
            '417240101000000' => 'DESATIVADA',
            '417240102000000' => 'DESATIVADA',
            '417240200000000' => 'DESATIVADA',
            '417240201000000' => 'DESATIVADA',
            '417240202000000' => 'DESATIVADA'
        ];

        $resultados = DB::table('conaberturaexe')
                    ->join('db_config', 'db_config.codigo', '=', 'conaberturaexe.c91_instit')
                    ->join('db_usuarios', 'db_usuarios.id_usuario', '=', 'conaberturaexe.c91_id_usuario')
                    ->join('cgm', 'cgm.z01_numcgm', '=', 'db_config.numcgm')
                    ->where('conaberturaexe.c91_tipo', 1)
                    ->where('conaberturaexe.c91_instit', 1)
                    ->where('conaberturaexe.c91_anousudestino', '>=', 2025)
                    ->select('c91_anousudestino')
                    ->get();

        foreach ($resultados as $resultado) {
            foreach ($updates as $estrutural => $descricao) {
                DB::table('contabilidade.conplanoorcamento')
                    ->where('c60_estrut', $estrutural)
                    ->where('c60_anousu', $resultado->c91_anousudestino)
                    ->update(['c60_descr' => $descricao, 'c60_finali' => $descricao]);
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
