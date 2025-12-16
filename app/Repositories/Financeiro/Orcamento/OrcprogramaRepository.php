<?php

namespace App\Repositories\Financeiro\Orcamento;

use App\Helpers\MontarJoins;
use App\Models\Financeiro\Orcamento\Orcprograma;
use App\Models\Financeiro\Orcamento\Orcprogramahorizontetemp;
use App\Repositories\Financeiro\Orcamento\OrcprogramaRepositoryInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\JoinClause;
use stdClass;

class OrcprogramaRepository implements OrcprogramaRepositoryInterface
{
    private Orcprograma $model;

    private MontarJoins $montaJoins;

    private Orcprogramahorizontetemp $orcprogramahorizontetemp;

    public function __construct()
    {
        $this->model = new Orcprograma;
        $this->montaJoins = new MontarJoins;
        $this->orcprogramahorizontetemp = new Orcprogramahorizontetemp;
    }

    public function inserir(array $dados): array
    {
        return $this->model->create($dados)->toArray();
    }

    public function editar(int $sequencial, int $ano, array $dados): bool
    {

        return DB::table('orcprograma')->where('o54_programa',$sequencial)->where('o54_anousu', $ano)->update($dados);
    }

    public function excluir(int $sequencial, int $ano): bool
    {

        return DB::table('orcprograma')->where('o54_programa',$sequencial)->where('o54_anousu', $ano)->delete();

    }

    /**
     * Método para procurar registros na tabela a partir de parametros:
     * aCampos      - Array de campos de select. Ex: ['coluna1', 'coluna2']
     * aWhere       - Array de condições. Ex: [['coluna1', '=', valor1], ['coluna2', '=', valor2]]
     * aOrdem       - Array para Ordenação. Ex: ['coluna1', 'coluna2']
     * aJoins       - Array com joins a serem realizados na consulta gerados com o Helper MontaJoins.
     * isDistinct   - Flag para resultados distinct
     * iCodRegistro - Codigo do registro para consulta direta
     * iAno         - Ano referencia do registro para consulta direta
     */
    function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iCodRegistro = null, ?int $iAno = null): Builder
    {
        $query = DB::table('orcprograma');

        if (!empty($aCampos)) {
            $query->select($aCampos);
        } else {
            $query->select('*');
        }

        if ($isDistinct) $query->distinct(); 

        if (!empty($aJoins)) {            
            foreach ($aJoins as $join) {
                $query->{$join['type'] . 'Join'}($join['table'], function (JoinClause $joinClause) use ($join) {
                    foreach ($join['ons'] as $on) {
                        [$first, $operator, $second] = $on;
                        $joinClause->on($first, $operator, $second);
                    }
                });
            }            
        }

        if (!empty($aWhere)) {
            foreach ($aWhere as $condicao) {
                if (count($condicao) === 2 && in_array('raw', $condicao)) {
                    $query->whereRaw($condicao[1]);
                } else if (count($condicao) === 3){
                    $query->where(...$condicao);
                }
            }
        } elseif ($iCodRegistro !== null && $iAno !== null) {
            $query->where('orcprograma.o54_programa', $iCodRegistro);
            $query->where('orcprograma.o54_anousu', $iAno);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }

    public function buscarPorLei(int $iLeiPpa, string $sFiltroCodigo, int $iVersao, ?array $aOrdem = null): array
    {
        $aCampos = [                
            'o54_programa as codigo',
            'o54_descr as nome',
            DB::raw('coalesce(o54_tipoprograma,0) as tipo_programa'),
            'o17_dataini as data_inicio',
            'o17_datafin as data_fim',
            'o54_publicoalvo as publico_alvo',
            'o54_justificativa as justificativa',
            'o54_finali as finalidade'
        ];

        $this->montaJoins->addJoin('orcprogramahorizontetemp', [
            ['o54_programa', '=' , 'o17_programa'],
            ['o54_anousu', '=', 'o17_anousu']
        ], 'left');

        $this->montaJoins->addJoin('ppalei', [
            ['o54_anousu', '=' , 'o01_anoinicio']            
        ]);

        $aJoins = $this->montaJoins->getJoins();

        $aWhere = [
            ['o01_sequencial', '=', $iLeiPpa],
            ['o08_ppaversao', '=', $iVersao],
            ['raw', "o54_programa like '".$sFiltroCodigo."%'"]
        ];

        if (isset($aOrdem)){
            $aOrdenacao = [];
            foreach($aOrdem as $ordem){
                $aOrdenacao[] = [
                    $ordem->slug,
                    $ordem->order,
                ];
            }
        } else {
            $aOrdenacao = [
                ['o54_programa', 'asc']
            ];
        }

        $query = $this->buscar($aCampos, $aWhere, $aOrdenacao, $aJoins);

        $subquery = DB::table('ppadotacao')
                ->select([
                    'o08_programa',
                    'o08_ano',
                    DB::raw('MAX(o08_sequencial) as o08_sequencial')
                ])
            ->join('ppalei', 'o08_ano' ,'o01_anoinicio')
            ->where('o01_sequencial', $iLeiPpa)
            ->where('o08_ppaversao', $iVersao)
            ->groupBy('o08_programa', 'o08_ano');

        $query->joinSub($subquery, 'ppadotacao_filtro', function ($join) {
            $join->on('ppadotacao_filtro.o08_programa', '=', 'orcprograma.o54_programa')
                ->on('ppadotacao_filtro.o08_ano', '=', 'orcprograma.o54_anousu');
        })
        ->join('ppadotacao', 'ppadotacao.o08_sequencial', '=', 'ppadotacao_filtro.o08_sequencial');


        return $query->get()->toArray();
    }

    public function editarProgramasEmLote(stdClass $oPpa, array $aProgramas, stdClass $aDados): array
    {
        try {
            DB::beginTransaction();

            $aOrcprograma = [];
            
            for ($iAno = $oPpa->o01_anoinicio; $iAno <= $oPpa->o01_anofinal; $iAno++){
                foreach ($aProgramas as $iPrograma) {    

                    if ($iAno > $oPpa->o01_anoinicio) {
                        DB::table('orcamento.orcprograma')->updateOrInsert(
                            [
                                'o54_anousu'   => $iAno,
                                'o54_programa' => $iPrograma,
                            ],
                            [                                                                
                                'o54_descr'             => $aOrcprograma[$iPrograma]->o54_descr,
                                'o54_codtri'            => $aOrcprograma[$iPrograma]->o54_codtri,
                                'o54_finali'            => $aOrcprograma[$iPrograma]->o54_finali,
                                'o54_problema'          => $aOrcprograma[$iPrograma]->o54_problema,
                                'o54_publicoalvo'       => $aOrcprograma[$iPrograma]->o54_publicoalvo,
                                'o54_justificativa'     => $aOrcprograma[$iPrograma]->o54_justificativa,
                                'o54_objsetorassociado' => $aOrcprograma[$iPrograma]->o54_objsetorassociado,
                                'o54_tipoprograma'      => $aOrcprograma[$iPrograma]->o54_tipoprograma,
                                'o54_estrategiaimp'     => $aOrcprograma[$iPrograma]->o54_estrategiaimp,
                            ]
                        );
                    } else {
                        $aDadosAlterar = array_filter([
                            'o54_tipoprograma' => $aDados->tipoPrograma,
                            'o54_publicoalvo'  => $aDados->publicoAlvo,
                            'o54_justificativa'=> $aDados->justificativa,
                            'o54_finali'       => $aDados->finalidade,
                        ], function ($valor){
                            return $valor !== null && $valor !== '' && $valor !== '0';
                        });
                        
                        if (count($aDadosAlterar) > 0) $this->editar($iPrograma, $iAno, $aDadosAlterar);
                        
                        $aPrograma = $this->buscar([], [], [], [], false, $iPrograma, $iAno)->get()->toArray();
                        
                        if (count($aPrograma) > 0) $aOrcprograma[$iPrograma] = $aPrograma[0];
                    }

                    $aDadosAlterar = array_filter([
                        'o17_dataini' => $aDados->dataInicio,
                        'o17_datafin'  => $aDados->dataFim,
                    ], function ($valor){
                        return $valor !== null && $valor !== '' && $valor !== '0';
                    });

                    if (count($aDadosAlterar) > 0) {

                        $aDadosAlterar['o17_sequencial'] = $this->orcprogramahorizontetemp->getNextval();

                        DB::table('orcamento.orcprogramahorizontetemp')->updateOrInsert(
                            [
                                'o17_anousu'   => $iAno,
                                'o17_programa' => $iPrograma
                            ],
                            $aDadosAlterar
                        );
                    }
                }
            }
            DB::commit();
            return ['status' => true];
        } catch(\Exception $e) {
            DB::rollback();
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function auditoriaPpa(int $iLeiPpa, int $iAno, int $iVersao): array
    {
        $aCampos = [
            'o54_programa as programa',
            'o54_descr as descricao',
            'o54_codtri as fonte',
            'o54_finali as finalidade',
            'o54_problema as problema',
            'o54_publicoalvo as publicoAlvo',
            'o54_justificativa as justificativa',
            'o54_tipoprograma as tipoPrograma',
            'o17_dataini as dataInicio',
            'o17_datafin as dataFim',
        ];

        $this->montaJoins->addJoin('orcprogramahorizontetemp', [
            ['o54_programa', '=' , 'o17_programa'],
            ['o54_anousu', '=', 'o17_anousu']
        ], 'left');

        $this->montaJoins->addJoin('ppadotacao', [
            ['o08_programa', '=' , 'o54_programa'],
            ['o08_ano', '=', 'o54_anousu']
        ]);

        $aJoins = $this->montaJoins->getJoins();

        $aOrdenacao = [
            ['o54_programa', 'asc']
        ];

        $query = $this->buscar($aCampos, [], $aOrdenacao, $aJoins, true);

        $aColunasAuditoria = [
            'o54_tipoprograma',
            'o17_dataini',
            'o17_datafin',
            'o54_justificativa',
            'o54_publicoalvo',
            'o54_finali'
        ];

        $query->where('o08_ano', $iAno)
            ->where('o08_ppaversao', $iVersao)
            ->where(function ($q) use ($aColunasAuditoria) {
                foreach($aColunasAuditoria as $sColuna){
                    $q->orWhere(function ($condicao) use ($sColuna) {
                        if(in_array($sColuna, ['o54_justificativa', 'o54_publicoalvo', 'o54_finali'])){
                            $condicao->where($sColuna, '')
                            ->orWhereNull($sColuna);
                        } else {
                            $condicao->whereNull($sColuna);
                        }
                    });
                }
            });        
        return $query->get()->toArray();
    }
}
