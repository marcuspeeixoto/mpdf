<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Oc24948 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $jsonDados = file_get_contents('database/migrations/2025_11_12_101143_oc24948.json');
        $oDados = json_decode($jsonDados);

        if ($oDados->Incluir) {
            $this->contasInserir($oDados->Incluir);
        }

        if ($oDados->Altera_Estrutural) {
            $this->contasAlterarEstrut($oDados->Altera_Estrutural);
        }

        if ($oDados->Altera_Descricao) {
            $this->contasAlterarDescr($oDados->Altera_Descricao);
        }
    }

    private function contasInserir($contas): void
    {
        foreach ($contas as $contasInserir) {
            $c60_codcon = $this->getNextSequenceValue('conplanoorcamento_c60_codcon_seq');

            $c61_reduz = null;
            if ($contasInserir->Tipo == 'Analitica') {
                $c61_reduz = $this->getNextSequenceValue('conplanoorcamentoanalitica_c61_reduz_seq');
            }

            $aAberturaExercicio = $this->exerciciosAbertura();

            foreach ($aAberturaExercicio as $exercicio) {
                $this->contasInserirExercicio($contasInserir, $c60_codcon, $exercicio);

                if ($contasInserir->Tipo == 'Analitica') {
                    $c21_sequencial = $this->getNextSequenceValue('conplanoorcamentogrupo_c21_sequencial_seq');
                    $this->processarContaAnalitica($contasInserir, $c60_codcon, $c61_reduz, $exercicio, $c21_sequencial);
                }
            }
        }
    }

    private function contasInserirExercicio($contasInserir, $c60_codcon, $exercicio)
    {
        $aContaExiste = DB::table('conplanoorcamento')
            ->where('c60_estrut', 'LIKE', "{$contasInserir->Estrutural}%")
            ->where('c60_anousu', $exercicio)
            ->exists();

        if (!$aContaExiste) {
            $aOrcamento = [
                'c60_codcon' => $c60_codcon,
                'c60_anousu' => $exercicio,
                'c60_estrut' => str_pad($contasInserir->Estrutural, 15, "0"),
                'c60_descr' => substr($contasInserir->Descricao, 0, 50),
                'c60_finali' => $contasInserir->Finalidade,
                'c60_codsis' => 0,
                'c60_codcla' => 1,
                'c60_consistemaconta' => 0,
                'c60_identificadorfinanceiro' => 'N',
                'c60_naturezasaldo' => 2,
                'c60_funcao' => null,
            ];

            $this->insertOrcamento($aOrcamento);
        }
    }

    private function processarContaAnalitica($contasInserir, $c60_codcon, $c61_reduz, $exercicio, $c21_sequencial): void
    {
        $c61_instit = 1;

        $aReduzExiste = DB::table('conplanoorcamentoanalitica')
            ->join('conplanoorcamento', function ($join) {
                $join->on('conplanoorcamento.c60_codcon', '=', 'conplanoorcamentoanalitica.c61_codcon')
                    ->on('conplanoorcamento.c60_anousu', '=', 'conplanoorcamentoanalitica.c61_anousu');
            })
            ->where('conplanoorcamento.c60_estrut', 'LIKE', "{$contasInserir->Estrutural}%")
            ->where('conplanoorcamentoanalitica.c61_instit', $c61_instit)
            ->where('conplanoorcamentoanalitica.c61_anousu', $exercicio)
            ->exists();

        if (!$aReduzExiste) {
            $aReduzOrcamento = [
                $c60_codcon,
                $exercicio,
                $c61_reduz,
                $c61_instit,
                $contasInserir->Fonte
            ];

            $this->insertReduzOrcamento($aReduzOrcamento);
            $this->insertVinculo($c60_codcon, $contasInserir->VinculoPCASP, $exercicio);
            $this->insertGrupo($c21_sequencial, $exercicio, $c60_codcon,  $c61_instit);
        }
    }


    private function insertOrcamento($data)
    {
        DB::table('conplanoorcamento')->insert([
            'c60_codcon' => $data['c60_codcon'],
            'c60_anousu' => $data['c60_anousu'],
            'c60_estrut' => $data['c60_estrut'],
            'c60_descr' => $data['c60_descr'],
            'c60_finali' => $data['c60_finali'],
            'c60_codsis' => $data['c60_codsis'],
            'c60_codcla' => $data['c60_codcla'],
            'c60_consistemaconta' => $data['c60_consistemaconta'],
            'c60_identificadorfinanceiro' => $data['c60_identificadorfinanceiro'],
            'c60_naturezasaldo' => $data['c60_naturezasaldo'],
            'c60_funcao' => $data['c60_funcao'],
        ]);
    }

    private function insertReduzOrcamento($data)
    {
        DB::table('conplanoorcamentoanalitica')->insert([
            'c61_codcon' => $data[0],
            'c61_anousu' => $data[1],
            'c61_reduz' => $data[2],
            'c61_instit' => $data[3],
            'c61_codigo' => $data[4],
        ]);
    }


    private function insertVinculo($codContaOrc, $estrutPcasp, $exercicio)
    {
        $contaPcasp = DB::table('conplano')
            ->select('c60_codcon')
            ->where('c60_anousu', $exercicio)
            ->where('c60_estrut', 'LIKE', "{$estrutPcasp}%")
            ->first();

        if (!empty($contaPcasp)) {

            $c72_sequencial = DB::selectOne("SELECT nextval('conplanoconplanoorcamento_c72_sequencial_seq')")->nextval;

            $data = [
                'c72_sequencial' => $c72_sequencial,
                'c72_conplano' => $contaPcasp->c60_codcon,
                'c72_conplanoorcamento' => $codContaOrc,
                'c72_anousu' => $exercicio,
            ];

            $exists = DB::table('conplanoconplanoorcamento')
                ->where([
                    ['c72_conplano', '=', $contaPcasp->c60_codcon],
                    ['c72_conplanoorcamento', '=', $codContaOrc],
                    ['c72_anousu', '=', $exercicio],
                ])
                ->exists();

            if (!$exists) {
                DB::table('conplanoconplanoorcamento')->insert($data);
            }
        }
    }

    private function contasAlterarEstrut($contas)
    {
        foreach ($contas as $contasAlterar) {

            $aContas = DB::table('conplanoorcamento')
                ->select('c60_codcon', DB::raw('c60_estrut'))
                ->whereRaw("c60_estrut like '{$contasAlterar->Estrutural_Atual}%'")
                ->where('c60_anousu', 2026)
                ->get();

            if ($aContas->isEmpty()) {
                continue;
            }

            foreach ($aContas as $conta) {

                $c60_novo = preg_replace('/(\d{9})/', $contasAlterar->Estrutural_Novo, $conta->c60_estrut);

                DB::table('conplanoorcamento')
                    ->where('c60_codcon', $conta->c60_codcon)
                    ->where('c60_anousu', '>=', 2026)
                    ->where('c60_estrut', '=', $conta->c60_estrut)
                    ->update([
                        'c60_estrut' => $c60_novo
                    ]);

                DB::table('orcfontes')
                    ->where([
                        ['o57_codfon', '=', $conta->c60_codcon],
                        ['o57_anousu', '>=', 2026],
                        ['o57_fonte', '=', $conta->c60_estrut]
                    ])
                    ->update([
                        'o57_fonte' => $c60_novo
                    ]);
            }
        }
    }

    private function contasAlterarDescr($contas)
    {
        foreach ($contas as $contasAltDescr) {
            $conta = DB::table('conplanoorcamento')
                ->select('c60_codcon', DB::raw('c60_estrut'))
                ->where('c60_estrut', 'LIKE', "{$contasAltDescr->Estrutural}%")
                ->where('c60_anousu', '>=', 2026)
                ->first();

            if ($conta) {
                DB::table('conplanoorcamento')
                    ->where('c60_codcon', $conta->c60_codcon)
                    ->where('c60_anousu', '>=', 2026)
                    ->update([
                        'c60_descr' => $contasAltDescr->Descricao,
                        'c60_finali' => $contasAltDescr->Finalidade,
                    ]);

                DB::table('orcfontes')
                    ->where([
                        ['o57_codfon', '=', $conta->c60_codcon],
                        ['o57_anousu', '>=', 2026],
                        ['o57_fonte', '=', $conta->c60_estrut],
                    ])
                    ->update([
                        'o57_descr' => $contasAltDescr->Descricao,
                        'o57_finali' => $contasAltDescr->Finalidade,
                    ]);
            }
        }
    }

    private function exerciciosAbertura(): array
    {
        return DB::table('contabilidade.conaberturaexe')
            ->where('c91_instit', 1)
            ->where('c91_anousuorigem', '>=', 2025)
            ->pluck('c91_anousudestino')
            ->toArray();
    }

    private function getNextSequenceValue(string $sequenceName): int
    {
        return DB::selectOne("SELECT nextval('$sequenceName')")->nextval;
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

    /**
     * @param $c21_sequencial
     * @param $exercicio
     * @param $c60_codcon
     * @param $c61_instit
     * @return void
     */
    public function insertGrupo($c21_sequencial, $exercicio, $c60_codcon,  $c61_instit): void
    {
        $data = [
            'c21_sequencial' => $c21_sequencial,
            'c21_anousu' => $exercicio,
            'c21_codcon' => $c60_codcon,
            'c21_congrupo' => 16,
            'c21_instit' => $c61_instit
        ];

        $exists = DB::table('conplanoorcamentogrupo')
            ->where([
                ['c21_codcon', '=', $c60_codcon],
                ['c21_anousu', '=', $exercicio],
                ['c21_instit', '=', $c61_instit]
            ])
            ->exists();

        if (!$exists) {
            DB::table('conplanoorcamentogrupo')->insert($data);
        }
    }

}
