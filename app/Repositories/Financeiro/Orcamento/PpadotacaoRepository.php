<?php

namespace App\Repositories\Financeiro\Orcamento;

use App\Helpers\MontarJoins;
use App\Models\Financeiro\Orcamento\Ppadotacao;
use App\Repositories\Financeiro\Orcamento\PpadotacaoRepositoryInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\JoinClause;
use stdClass;

class PpadotacaoRepository implements PpadotacaoRepositoryInterface
{
    private Ppadotacao $model;

    private MontarJoins $montaJoin;

    public function __construct()
    {
        $this->model = new Ppadotacao;
        $this->montaJoin = new MontarJoins;
    }

    public function inserir(array $dados): array
    {
        return $this->model->create($dados)->toArray();
    }

    public function editar(int $sequencial, array $dados): bool
    {
        return DB::table('ppadotacao')->where('o08_sequencial',$sequencial)->update($dados);
    }

    public function excluir(int $sequencial): bool
    {
        return DB::table('ppadotacao')->where('o08_sequencial',$sequencial)->delete();
    }

    /**
     * Método para procurar registros na tabela a partir de parametros:
     * aCampos    - Array de campos de select. Ex: ['coluna1', 'coluna2']
     * aWhere     - Array de condições. Ex: [['coluna1', '=', valor1], ['coluna2', '=', valor2]]
     * aOrdem     - Array para Ordenação. Ex: ['coluna1', 'coluna2']
     * aJoins     - Array com joins a serem realizados na consulta gerados com o Helper MontaJoins.
     * isDistinct - Flag para resultados distinct
     * iSequencial - Sequencial do registro para consulta direta 
     */
    function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iSequencial = null): Builder
    {
        $query = DB::table('ppadotacao');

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
        } elseif ($iSequencial !== null) {
            $query->where('ppadotacao.o08_sequencial', $iSequencial);
        }

        if (!empty($aOrdem)) {      
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }

    public function buscarPorVersao(int $iVersao, int $iLeiPpa, array $aFiltros, ?array $aOrdenacao = null) : array
    {
        $aCampos = [
            'o08_orgao as orgao',
            'o08_unidade as unidade',
            'o08_funcao as funcao',
            'o08_subfuncao as subfuncao',
            'o08_programa as programa',
            'o08_projativ as projativ',
            'o56_elemento as elemento',
            'o08_recurso as recurso',
            'o08_emendaimpositiva as emendaimpositiva'
        ];

        $this->montaJoin->addJoin(
            'orcelemento',
            [['o56_codele', 'o08_elemento'], ['o56_anousu', 'o08_ano']]            
        );

        $aJoins = $this->montaJoin->getJoins();

        $aWhere = [
            ['o08_ppaversao', '=', $iVersao],
            ['o08_ano', '>=', $iLeiPpa]
        ];

        foreach($aFiltros as $sColuna => $iFiltro) {
            $sNomeColuna = substr($sColuna,4);

            if ($sNomeColuna == 'codigo') $sNomeColuna = 'recurso'; 
            if ($sNomeColuna == 'codele') $sNomeColuna = 'elemento'; 

            $aWhere[] = ['o08_'.$sNomeColuna, '=', $iFiltro];
        }

        if (!isset($aOrdenacao)) {           
            $aOrdenacao = [['o08_orgao', 'asc']];
        }
        
        return $this->buscar($aCampos, $aWhere, $aOrdenacao, $aJoins, true)->get()->toArray();
    }

    public function editarEmLote(stdClass $oPpa, array $aDotacao, array $aDados, int $iVersao) : void
    {
        try{
            DB::beginTransaction();
    
            $aColunas = [
                'orgao' => 'o08_orgao',
                'unidade' => 'o08_unidade',
                'funcao' => 'o08_funcao',
                'subfuncao' => 'o08_subfuncao',
                'programa' => 'o08_programa',
                'projativ' => 'o08_projativ',
                'elemento' => 'o08_elemento',
                'fonte' => 'o08_recurso',
                'emendaimpositiva' => 'o08_emendaimpositiva',
            ];
            
            $colunasChave = [
                'o08_ano',
                'o08_orgao',
                'o08_unidade',
                'o08_funcao',
                'o08_subfuncao',
                'o08_programa',
                'o08_projativ',
                'o08_elemento',
                'o08_recurso',
                'o08_instit',
                'o08_localizadorgastos',
                'o08_ppaversao',
                'o08_concarpeculiar',
                'o08_emendaimpositiva'
            ];

            $aDadosAlterar = [];
            foreach ($aColunas as $frontKey => $dbKey) {
                if (array_key_exists($frontKey, $aDados)) {
                    $aDadosAlterar[$dbKey] = $aDados[$frontKey];
                }
            }

            for ($iAno = $oPpa->o01_anoinicio; $iAno <= $oPpa->o01_anofinal; $iAno++){
                foreach ($aDotacao as $iDotacao) {
                    $sEstrutural = implode('.', (array)$iDotacao);

                    $registroAtual = DB::table('ppadotacao')
                        ->join('orcelemento', function ($join) {
                            $join->on('o08_elemento', '=', 'o56_codele')
                            ->on('o08_ano', '=', 'o56_anousu');
                        })
                        ->where('o08_orgao', $iDotacao->orgao)
                        ->where('o08_unidade', $iDotacao->unidade)
                        ->where('o08_funcao', $iDotacao->funcao)
                        ->where('o08_subfuncao', $iDotacao->subfuncao)
                        ->where('o08_programa', $iDotacao->programa)
                        ->where('o08_projativ', $iDotacao->projativ)
                        ->where('o56_elemento', $iDotacao->elemento)
                        ->where('o08_recurso', $iDotacao->fonte)
                        ->where('o08_ppaversao', $iVersao)
                        ->where('o08_ano', $iAno)
                        ->select($colunasChave)
                        ->first();

                    if (!$registroAtual) continue;

                    $valoresTestar = [];
                    foreach ($colunasChave as $coluna) {
                        if (array_key_exists($coluna, $aDadosAlterar)) {
                            $valoresTestar[$coluna] = $aDadosAlterar[$coluna];
                        } else {
                            $valoresTestar[$coluna] = $registroAtual->$coluna;
                        }
                    }

                    $jaExiste = DB::table('ppadotacao')
                        ->where('o08_ano', $iAno)
                        ->where(function($query) use ($valoresTestar) {
                            foreach ($valoresTestar as $campo => $valor) {
                                $query->where($campo, $valor);
                            }
                        })
                        ->where('o08_sequencial', '<>', $registroAtual->o08_sequencial)
                        ->exists();

                    if ($jaExiste) {
                        throw new \Exception(mb_convert_encoding("Registro duplicado ao tentar alterar dotaï¿½ï¿½o {$sEstrutural} para valores informados no ano {$iAno}.", 'UTF-8', 'ISO-8859-1'));
                    }

                    DB::table('ppadotacao')
                        ->join('orcelemento', function ($join) {
                            $join->on('o08_elemento', '=', 'o56_codele')
                            ->on('o08_ano', '=', 'o56_anousu');
                        })
                        ->where('o08_orgao', $iDotacao->orgao)
                        ->where('o08_unidade', $iDotacao->unidade)
                        ->where('o08_funcao', $iDotacao->funcao)
                        ->where('o08_subfuncao', $iDotacao->subfuncao)
                        ->where('o08_programa', $iDotacao->programa)
                        ->where('o08_projativ', $iDotacao->projativ)
                        ->where('o56_elemento', $iDotacao->elemento)
                        ->where('o08_recurso', $iDotacao->fonte)
                        ->where('o08_ppaversao', $iVersao)
                        ->where('o08_ano', $iAno)
                        ->update($aDadosAlterar);
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            throw new \Exception($e->getMessage());
        }
    }
    /**
    * @return string|array
    */
    public function buscarFuncPpadotacao(array $aCampos, array $aWhere, ?bool $lGetSql = false, ?int $iCodRegistro = null, ?int $iAno = null)
    {
        $query = DB::table('ppadotacao');

        $query->select($aCampos);

        $query->distinct();

        $query
            ->join('db_config', 'db_config.codigo', '=', 'o08_instit')
            ->join('orctiporec', 'orctiporec.o15_codigo', '=', 'o08_recurso')
            ->join('orcfuncao', 'orcfuncao.o52_funcao', '=', 'o08_funcao')
            ->join('orcsubfuncao', 'orcsubfuncao.o53_subfuncao', '=', 'o08_subfuncao')
            ->join('orcprograma', function ($join) {
                $join->on('orcprograma.o54_anousu', '=', 'o08_ano')
                    ->on('orcprograma.o54_programa', '=', 'o08_programa');
            })
            ->join('orcelemento', function ($join) {
                $join->on('orcelemento.o56_codele', '=', 'o08_elemento')
                    ->on('orcelemento.o56_anousu', '=', 'o08_ano');
            })
            ->join('orcprojativ', function ($join) {
                $join->on('orcprojativ.o55_anousu', '=', 'o08_ano')
                    ->on('orcprojativ.o55_projativ', '=', 'o08_projativ');
            })
            ->join('orcorgao', function ($join) {
                $join->on('orcorgao.o40_anousu', '=', 'o08_ano')
                    ->on('orcorgao.o40_orgao', '=', 'o08_orgao');
            })
            ->join('orcunidade', function ($join) {
                $join->on('orcunidade.o41_anousu', '=', 'o08_ano')
                    ->on('orcunidade.o41_orgao', '=', 'o08_orgao')
                    ->on('orcunidade.o41_unidade', '=', 'o08_unidade');
            })
            ->join('cgm', 'cgm.z01_numcgm', '=', 'db_config.numcgm')
            ->join('db_tipoinstit', 'db_tipoinstit.db21_codtipo', '=', 'db_config.db21_tipoinstit')
            ->join('orcproduto', 'orcproduto.o22_codproduto', '=', 'orcprojativ.o55_orcproduto')
            ->join('orcorgao as a', function ($join) {
                $join->on('a.o40_anousu', '=', 'orcunidade.o41_anousu')
                    ->on('a.o40_orgao', '=', 'orcunidade.o41_orgao');
            });

        if (!empty($aWhere)) {
            foreach ($aWhere as $condicao) {
                if (count($condicao) === 2 && in_array('raw', $condicao)) {
                    $query->whereRaw($condicao[1]);
                } else if (count($condicao) === 3){
                    $query->where(...$condicao);
                }
            }
        }

        if ($lGetSql){
            return vsprintf(
                str_replace('?', "'%s'", $query->toSql()),
                $query->getBindings()
            );
        } else {
            
            return $query->get()->toArray();
        }
    }
    public function auditoriaPpa(int $iLeiPpa, int $iAno, int $iVersao, ?bool $lSuperavit = false, ?float $fValorMinimo = null): array
    {
        $aCampos = [
            'o19_coddot as dotacao',
            'o08_ano as ano',
            'o08_orgao as orgao',
            'o08_unidade as unidade',
            'o08_funcao as funcao',
            'o08_subfuncao as subfuncao',
            'o08_programa as programa',
            'o08_projativ as projativ',
            'o56_elemento as elemento',
            'o08_recurso as recurso',
            'o08_instit as instituicao',
            'o08_ppaversao as versao',
            'o05_valor as valor'
        ];

        $this->montaJoin->cleanJoins();

        $this->montaJoin->addJoin('ppadotacaoorcdotacao', [
            ['o19_ppadotacao', '=' , 'o08_sequencial']
        ]);

        $this->montaJoin->addJoin('ppaestimativadespesa', [
            ['o07_coddot', '=', 'o08_sequencial']
        ]);

        $this->montaJoin->addJoin('ppaestimativa', [
            ['o05_sequencial', '=', 'o07_ppaestimativa']
        ]);

        $this->montaJoin->addJoin('orcelemento', [
            ['o08_elemento', '=' , 'o56_codele'],
            ['o08_ano', '=' , 'o56_anousu'],
        ]);

        $aJoins = $this->montaJoin->getJoins();

        $aWhere = [
            ['o08_ppaversao', '=', $iVersao],
            ['o08_ano', '=', $iAno]
        ];

        if ($lSuperavit) {
            $aWhere[] = ["raw", "o08_recurso::varchar like '2%' "];
        } else {
            $aWhere[] = ['o05_valor', '<', $fValorMinimo];
        }

        $aOrdenacao = [
            ['o19_coddot', 'asc']
        ];

        $query = $this->buscar($aCampos, $aWhere, $aOrdenacao, $aJoins, true);

        return $query->get()->toArray();
    }
}
