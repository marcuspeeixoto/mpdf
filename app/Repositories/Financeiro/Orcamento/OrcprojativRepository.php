<?php

namespace App\Repositories\Financeiro\Orcamento;

use App\Helpers\MontarJoins;
use App\Models\Financeiro\Orcamento\Orcprojativ;
use App\Models\Financeiro\Orcamento\Orcprojativprogramfisica;
use App\Models\Financeiro\Orcamento\Orcprojativunidaderesp;
use App\Repositories\Financeiro\Orcamento\OrcprojativRepositoryInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\JoinClause;
use stdClass;

class OrcprojativRepository implements OrcprojativRepositoryInterface
{
    private Orcprojativ $model;

    private MontarJoins $montaJoins;

    private Orcprojativprogramfisica $orcprojativprogramfisica;

    private Orcprojativunidaderesp $orcprojativunidaderesp;

    public function __construct()
    {
        $this->model = new Orcprojativ;
        $this->montaJoins = new MontarJoins;
        $this->orcprojativprogramfisica = new Orcprojativprogramfisica;
        $this->orcprojativunidaderesp = new Orcprojativunidaderesp;
    }

    public function inserir(array $dados): array
    {
        return $this->model->create($dados)->toArray();
    }

    public function editar(int $sequencial, int $ano, array $dados): bool
    {
        return DB::table('orcprojativ')->where('o55_projativ',$sequencial)->where('o55_anousu', $ano)->update($dados);
    }

    public function excluir(int $sequencial, int $ano): bool
    {
        return DB::table('orcprojativ')->where('o55_projativ',$sequencial)->where('o55_anousu', $ano)->delete();
    }

    /**
     * Método para procurar registros na tabela a partir de parametros:
     * aCampos      - Array de campos de select. Ex: ['coluna1', 'coluna2']
     * aWhere       - Array de condições. Ex: [['coluna1', '=', valor1], ['coluna2', '=', valor2]]
     * aOrdem       - Array para Ordenação. Ex: ['coluna1', 'coluna2']
     * aJoins       - Array com joins a serem realizados na consulta gerados com o Helper MontaJoins.
     * isDistinct   - Flag para resultados distinct
     * iCodRegistro - Sequencial do registro para consulta direta
     * iAno         - Ano referencia do registro  
     */
    function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], bool $isDistinct = false, ?int $iCodRegistro = null, ?int $iAno = null): Builder
    {
        $query = DB::table('orcprojativ');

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
            $query->where('orcprojativ.o55_projativ', $iCodRegistro);
            $query->where('orcprojativ.o55_anousu', $iAno);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }

    function buscarPorLei(int $iLeiPpa, string $sFiltroCodigo, int $iVersao, ?array $aOrdem = null): array
    {
        $query = DB::table('orcprojativ');

        $aCampos = [
            'o55_projativ as codigo',
            'o55_descr as nome',
            'o22_descrprod as produto',
            DB::raw("coalesce(o20_descricao, '') as unidade"),
            'o55_descrunidade as unidade_medida',
            'o55_valorunidade as preco_unitario',
            'o55_tipoacao as tipoacao',
            'o55_especproduto as especproduto',
            'o55_formaimplementacao as implementacao',
            DB::raw("coalesce(string_agg('('||o28_anoref::varchar||')'   ||round(o28_valor, 2)::varchar, ' - ' order by o28_anoref), '') as metafisica"),
        ];

        $query->select($aCampos);

        $query->leftJoin('orcproduto', 'o55_orcproduto' ,'o22_codproduto')
            ->leftJoin('orcprojativunidaderesp', function ($join) {
                $join->on('o55_projativ' ,'o13_orcprojativ')
                    ->on('o55_anousu', 'o13_anousu');
            })
            ->leftJoin('unidaderesp', 'o13_unidaderesp', 'o20_sequencial')
            ->leftJoin('orcprojativprogramfisica', function ($join) {
                $join->on('o55_projativ' ,'o28_orcprojativ')
                    ->on('o28_anoref', '>=', 'o55_anousu');
            })
            ->join('ppalei', 'o55_anousu' ,'o01_anoinicio');


        $subquery = DB::table('ppadotacao')
                ->select([
                    'o08_projativ',
                    'o08_ano',
                    DB::raw('MAX(o08_sequencial) as o08_sequencial')
                ])
            ->join('ppalei', 'o08_ano' ,'o01_anoinicio')
            ->where('o01_sequencial', $iLeiPpa)
            ->where('o08_ppaversao', $iVersao)
            ->groupBy('o08_projativ', 'o08_ano');

        $query->joinSub($subquery, 'ppadotacao_filtro', function ($join) {
            $join->on('ppadotacao_filtro.o08_projativ', '=', 'orcprojativ.o55_projativ')
                ->on('ppadotacao_filtro.o08_ano', '=', 'orcprojativ.o55_anousu');
        })
        ->join('ppadotacao', 'ppadotacao.o08_sequencial', '=', 'ppadotacao_filtro.o08_sequencial');
    

        $query->where('o01_sequencial', $iLeiPpa)
        ->where('o08_ppaversao', $iVersao)
        ->whereRaw("o55_projativ like '".$sFiltroCodigo."%'");

        $query->groupBy([
            	'o55_projativ',
                'o55_descr',
                'o22_descrprod',
                'o20_descricao',
                'o55_descrunidade',
                'o55_valorunidade',
                'o55_tipoacao',
                'o55_especproduto',
                'o55_formaimplementacao'
            ]);
        
        if (isset($aOrdem)){
            foreach($aOrdem as $ordem){
                $query->orderBy(...[$ordem->slug, $ordem->order]);
            }
        } else {
            $query->orderBy('o55_projativ', 'asc');
        }

        return $query->get()->toArray();
    }

    function editarEmLote(stdClass $oPpa, array $aProjativ, stdClass $aDados) : void
    {
        try {
            DB::beginTransaction();

            $iAnousu = db_getsession('DB_anousu');
            $aOrcprojativ = [];

            for ($iAno = $oPpa->o01_anoinicio; $iAno <= $oPpa->o01_anofinal; $iAno++){
                foreach ($aProjativ as $iProjAtiv) {
                    
                    if ($iAno > $oPpa->o01_anoinicio) {
                        DB::table('orcamento.orcprojativ')->updateOrInsert(
                            [
                                'o55_anousu'   => $iAno,
                                'o55_projativ' => $iProjAtiv,
                            ],
                            [                                                                
                                'o55_tipo'               => $aOrcprojativ[$iProjAtiv]->o55_tipo,
                                'o55_descr'              => $aOrcprojativ[$iProjAtiv]->o55_descr,
                                'o55_finali'             => $aOrcprojativ[$iProjAtiv]->o55_finali,
                                'o55_instit'             => $aOrcprojativ[$iProjAtiv]->o55_instit,
                                'o55_descrunidade'       => $aOrcprojativ[$iProjAtiv]->o55_descrunidade,
                                'o55_valorunidade'       => $aOrcprojativ[$iProjAtiv]->o55_valorunidade,
                                'o55_especproduto'       => $aOrcprojativ[$iProjAtiv]->o55_especproduto,
                                'o55_tipoacao'           => $aOrcprojativ[$iProjAtiv]->o55_tipoacao,
                                'o55_formaimplementacao' => $aOrcprojativ[$iProjAtiv]->o55_formaimplementacao,
                                'o55_detalhamentoimp'    => $aOrcprojativ[$iProjAtiv]->o55_detalhamentoimp,
                                'o55_origemacao'         => $aOrcprojativ[$iProjAtiv]->o55_origemacao,
                                'o55_baselegal'          => $aOrcprojativ[$iProjAtiv]->o55_baselegal,
                                'o55_orcproduto'         => $aOrcprojativ[$iProjAtiv]->o55_orcproduto,
                                'o55_tipoensino'         => $aOrcprojativ[$iProjAtiv]->o55_tipoensino,
                                'o55_tipopasta'          => $aOrcprojativ[$iProjAtiv]->o55_tipopasta,
                                'o55_rateio'             => $aOrcprojativ[$iProjAtiv]->o55_rateio,
                            ]
                        );
                    } else {
                        $aDadosAlterar = array_filter([
                            'o55_orcproduto'   => $aDados->produto,
                            'o55_descrunidade' => $aDados->unidadeMedida,
                            'o55_valorunidade' => $aDados->unidadeMedidaValor,
                            'o55_tipoacao'     => $aDados->tipoAcao,
                            'o55_especproduto' => $aDados->especProduto,
                            'o55_formaimplementacao' => $aDados->implementacao,
                        ], function ($valor){
                            return $valor !== null && $valor !== '' && $valor !== '0';
                        });
                        
                        if (count($aDadosAlterar) > 0) {
                            $this->editar($iProjAtiv, $iAno, $aDadosAlterar);
                        }

                        $aProjAtiv = $this->buscar([], [], [], [], false, $iProjAtiv, $iAno)->get()->toArray();

                        if (count($aProjAtiv) > 0) $aOrcprojativ[$iProjAtiv] = $aProjAtiv[0];
                    }
                    
                    $aDadosAlterar = array_filter([
                        'o28_valor'  => $aDados->{'ano'.$iAno},
                    ], function ($valor){
                        return $valor !== null && $valor !== '' && $valor !== '0';
                    });

                    if (count($aDadosAlterar) > 0) {

                        $aDadosConsulta = [
                            'o28_anoref'   => $iAno,
                            'o28_orcprojativ' => $iProjAtiv
                        ];

                        $oRegistro = DB::table('orcamento.orcprojativprogramfisica')
                        ->where($aDadosConsulta)
                        ->first();

                        if ($oRegistro) {
                            DB::table('orcamento.orcprojativprogramfisica')
                            ->where($aDadosConsulta)
                            ->update($aDadosAlterar);
                        } else {
                            $aDadosInserir = array_merge($aDadosConsulta,$aDadosAlterar);
                            $aDadosInserir['o28_sequencial'] = $this->orcprojativprogramfisica->getNextval();
                            $aDadosInserir['o28_anousu'] = $iAnousu;
                            DB::table('orcamento.orcprojativprogramfisica')->insert($aDadosInserir);
                        }    

                        $aDadosAlterar['o28_sequencial'] = $this->orcprojativprogramfisica->getNextval();
                        $aDadosAlterar['o28_anousu'] = $iAnousu;

                        DB::table('orcamento.orcprojativprogramfisica')->updateOrInsert(
                            [
                                'o28_anoref'   => $iAno,
                                'o28_orcprojativ' => $iProjAtiv
                            ],
                            $aDadosAlterar
                        );
                    }
                    
                    $aDadosAlterar = array_filter([
                        'o13_unidaderesp'  => $aDados->unidade
                    ], function ($valor){
                        return $valor !== null && $valor !== '' && $valor !== '0';
                    });

                    if (count($aDadosAlterar) > 0) {
                        $aDadosConsulta = [
                            'o13_anousu'   => $iAno,
                            'o13_orcprojativ' => $iProjAtiv
                        ];

                        $oRegistro = DB::table('orcamento.orcprojativunidaderesp')
                        ->where($aDadosConsulta)
                        ->first();

                        if ($oRegistro) {
                            DB::table('orcamento.orcprojativunidaderesp')
                            ->where($aDadosConsulta)
                            ->update($aDadosAlterar);
                        } else {
                            $aDadosInserir = array_merge($aDadosConsulta,$aDadosAlterar);
                            $aDadosInserir['o13_sequencial'] = $this->orcprojativprogramfisica->getNextval();
                            DB::table('orcamento.orcprojativunidaderesp')->insert($aDadosInserir);
                        }                        
                    }
                }
            }
            DB::commit();
        } catch(\Exception $e) {
            DB::rollback();
           throw new \Exception($e->getMessage());
        }
    }

    public function auditoriaPpa(int $iLeiPpa, int $iAno, int $iVersao): array
    {
        $aCampos = [
            'o55_projativ as projativ',
            'nomeinst as unidade',
            'o55_descr as descricao',
            'o55_finali as finalidade',
            'o55_descrunidade as descrunidade',
            'o55_valorunidade as valorunidade',
            'o55_especproduto as especproduto',
            'o55_tipoacao as tipoacao',
            'o55_formaimplementacao as formaimplementacao',
            'o22_descrprod as produto',
            'o28_valor as metafisica'
        ];

        $this->montaJoins->addJoin('orcprojativprogramfisica', [
            ['o55_projativ', '=' , 'o28_orcprojativ'],
            ['o28_anoref', '=', 'o55_anousu']
        ], 'left');

        $this->montaJoins->addJoin('ppadotacao', [
            ['o08_projativ', '=' , 'o55_projativ'],
            ['o08_ano', '=' , 'o55_anousu'],
        ]);

        $this->montaJoins->addJoin('orcproduto', [
            ['o22_codproduto', '=' , 'o55_orcproduto'],
        ]);

        $this->montaJoins->addJoin('db_config', [
            ['codigo', '=' , 'o55_instit'],
        ]);

        $aJoins = $this->montaJoins->getJoins();

        $aOrdenacao = [
            ['o55_projativ', 'asc']
        ];

        $query = $this->buscar($aCampos, [], $aOrdenacao, $aJoins, true);

        $aColunasAuditoria = [
            'o55_descr',
            'o55_finali',
            'o55_orcproduto',
            'o55_descrunidade',
            'o55_valorunidade',
            'o55_especproduto',
            'o55_tipoacao',
            'o55_formaimplementacao',
            'o28_valor',            
        ];

        $query->where('o08_ano', $iAno)
            ->where('o08_ppaversao', $iVersao)
            ->where(function ($q) use ($aColunasAuditoria) {
                foreach($aColunasAuditoria as $sColuna){
                    $q->orWhere(function ($condicao) use ($sColuna) {
                        if(in_array($sColuna, ['o55_descr', 'o55_finali', 'o55_descrunidade', 'o55_especproduto'])){
                            $condicao->where($sColuna, '')
                            ->orWhereNull($sColuna);
                        } else if (in_array($sColuna, ['o55_orcproduto', 'o55_tipoacao', 'o55_formaimplementacao', 'o28_valor', 'o55_valorunidade'])) {
                            $condicao->where($sColuna, 0)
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
