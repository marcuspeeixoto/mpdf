<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrationOc24255 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        $maxAnoDestino = DB::table('conaberturaexe')->max('c91_anousudestino');

        $camposOrcprojativ = [
            'o55_descrunidade', 'o55_valorunidade', 'o55_especproduto',
            'o55_detalhamentoimp', 'o55_origemacao', 'o55_baselegal', 'o55_rateio',
        ];

        $camposOrcprograma = [
            'o54_problema', 'o54_publicoalvo', 'o54_justificativa',
            'o54_objsetorassociado', 'o54_estrategiaimp',
        ];

        $primeiroAnoBaseOrcprojativ = DB::table('orcprojativ')
            ->whereBetween('o55_anousu', [2022, 2025])
            ->min('o55_anousu');

        $primeiroAnoBaseOrcprograma = DB::table('orcprograma')
            ->whereBetween('o54_anousu', [2022, 2025])
            ->min('o54_anousu');

        for ($ano = 2026; $ano <= $maxAnoDestino; $ano++) {
            $this->atualizarRegistros('orcprojativ', $ano, $camposOrcprojativ, 'o55_anousu', 'o55_projativ', $primeiroAnoBaseOrcprojativ);
            $this->atualizarRegistros('orcprograma', $ano, $camposOrcprograma, 'o54_anousu', 'o54_programa', $primeiroAnoBaseOrcprograma);
        }

        $primeiroAnoComRegistro = DB::table('orcprojativunidaderesp')
            ->whereBetween('o13_anousu', [2022, 2025])
            ->min('o13_anousu');

        $orcprojativRespUltimoAno = DB::table('orcprojativunidaderesp')
            ->where('o13_anousu', $primeiroAnoComRegistro)
            ->get()
            ->keyBy('o13_orcprojativ');

        $acaoDestino = DB::table('orcprojativ')
            ->where('o55_anousu', '>', 2025)
            ->get();

        $inserts = [];
        foreach ($acaoDestino as $projAtiv) {
            if (isset($orcprojativRespUltimoAno[$projAtiv->o55_projativ])) {
                $jaExiste = DB::table('orcprojativunidaderesp')
                    ->where('o13_orcprojativ', $projAtiv->o55_projativ)
                    ->where('o13_anousu', $projAtiv->o55_anousu)
                    ->exists();

                if (!$jaExiste) {
                    $registroOrigem = $orcprojativRespUltimoAno[$projAtiv->o55_projativ];
                    $inserts[] = [
                        'o13_sequencial' => DB::selectOne("SELECT nextval('orcprojativunidaderesp_o13_sequencial_seq')")->nextval,
                        'o13_orcprojativ' => $projAtiv->o55_projativ,
                        'o13_unidaderesp' => $registroOrigem->o13_unidaderesp,
                        'o13_anousu' => $projAtiv->o55_anousu,
                    ];
                }
            }
        }

        if (!empty($inserts)) {
            DB::table('orcprojativunidaderesp')->insert($inserts);
        }

    }

    private function atualizarRegistros($tabela, $ano, $campos, $campoAno, $campoChave, $primeiroAnoBase) {
        $baseRegistros = DB::table($tabela)
            ->where($campoAno, $primeiroAnoBase)
            ->get()
            ->keyBy($campoChave);

        $registrosAnoAtual = DB::table($tabela)
            ->where($campoAno, $ano)
            ->get();

        foreach ($registrosAnoAtual as $registro) {
            $base = $baseRegistros[$registro->$campoChave] ?? null;

            if (!$base) continue;

            $dadosAtualizar = [];
            foreach ($campos as $campo) {
                if ($campo == 'o55_valorunidade' && $registro->o55_valorunidade == 0 && $registro->o55_valorunidade != $baseRegistros[$registro->$campoChave]->o55_valorunidade) {
                    $registro->$campo = "";
                }
                $valorAtual = $registro->$campo;
                if (is_null($valorAtual) || (is_string($valorAtual) && trim($valorAtual) === '')) {
                    $dadosAtualizar[$campo] = $base->$campo;
                }
            }

            if (!empty($dadosAtualizar)) {
                DB::table($tabela)
                    ->where($campoChave, $registro->$campoChave)
                    ->where($campoAno, $ano)
                    ->update($dadosAtualizar);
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
