<?php

namespace App\Repositories\Financeiro\Empenho;

use App\DTOs\Financeiro\Empenho\EmpagemovDTO;
use App\Models\Financeiro\Empenho\Empagemov;
use App\Repositories\Financeiro\Empenho\EmpagemovRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;

class EmpagemovRepository implements EmpagemovRepositoryInterface
{
    private const TABELA = 'empagemov';
    private const SEQUENCIAL = 'e81_codmov';

    private Empagemov $model;

    public function __construct()
    {
        $this->model = new Empagemov;
    }

    public function inserir(array $dados): object
    {
        $dto = EmpagemovDTO::fromArray($dados);

        $this->model->save($dto->toArray());

        return EmpagemovDTO::retorno($this->model->toArray())->toArray();
    }

    public function inserirEmTransaction(array $dados): object
    {
        $dto = EmpagemovDTO::fromArray($dados);
        $sTabela = $this->model->getTable();
        
        if($this->model->hasSequence){
            $sChave = $this->model->getKeyName();
            $dto->{$sChave} = $this->model->getNextVal();            
        }

        $lInsert = DB::table($sTabela)->insert($dto->toArray());

        if ($lInsert) {
            $retorno = DB::table($sTabela)->where($dto->toArray())->get()->toArray();
        } else {
            throw new \Exception("Erro ao inserir registro.");
        }
        
        return EmpagemovDTO::retorno((array)$retorno[0]);
    }

    public function editar(int $sequencial, array $dados): bool
    {
        $dto = EmpagemovDTO::fromArray((array) $dados);

        return DB::table(self::TABELA)->where(self::SEQUENCIAL, $sequencial)->update($dto->toArray());
    }

    public function excluir(int $sequencial): bool
    {
        return DB::table(self::TABELA)->where(self::SEQUENCIAL, $sequencial)->delete();
    }

    public function excluirPorRegistro(array $dados): int
    {
        $dto = EmpagemovDTO::fromArray((array) $dados);        

        return DB::table($this->model->getTable())->where($dto->toArray())->delete();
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
    private function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iSequencial = null): Builder
    {
        $query = DB::table(self::TABELA);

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
            $query->where(self::TABELA.'.'.self::SEQUENCIAL, $iSequencial);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }

    
    public function buscarConsemp(int $iCodord): array
    {
        $query = DB::table('empagemov')
        ->select(
            "e81_codmov as movimento",
            "e81_valor as valor"
        );

        $query->join('empage', 'empage.e80_codage', '=', 'empagemov.e81_codage')
            ->join('empord', 'empord.e82_codmov', '=', 'empagemov.e81_codmov')
            ->join('empempenho', 'empempenho.e60_numemp', '=', 'empagemov.e81_numemp')
            ->leftJoin('empagemovforma', 'empagemovforma.e97_codmov', '=', 'empagemov.e81_codmov')
            ->leftJoin('empageforma', 'empageforma.e96_codigo', '=', 'empagemovforma.e97_codforma')
            ->leftJoin('empagepag', 'empagepag.e85_codmov', '=', 'empagemov.e81_codmov')
            ->leftJoin('empagetipo', 'empagetipo.e83_codtipo', '=', 'empagepag.e85_codtipo')
            ->leftJoin('empageconf', 'empageconf.e86_codmov', '=', 'empagemov.e81_codmov')
            ->leftJoin('empageconfgera', function ($join) {
                $join->on('empageconfgera.e90_codmov', '=', 'empagemov.e81_codmov')
                    ->where('empageconfgera.e90_cancelado', '=', false);
            })
            ->leftJoin('saltes', 'saltes.k13_conta', '=', 'empagetipo.e83_conta')
            ->leftJoin('empagegera', 'empagegera.e87_codgera', '=', 'empageconfgera.e90_codgera')
            ->leftJoin('empagedadosret', function ($join) {
                $join->on('empagedadosret.e75_codgera', '=', 'empagegera.e87_codgera')
                    ->where('empagedadosret.e75_ativo', '=', true);
            })
            ->leftJoin('empagedadosretmov', function ($join) {
                $join->on('empagedadosretmov.e76_codret', '=', 'empagedadosret.e75_codret')
                    ->on('empagedadosretmov.e76_codmov', '=', 'empagemov.e81_codmov');
            })
            ->leftJoin('empagedadosretmovocorrencia', function ($join) {
                $join->on('empagedadosretmovocorrencia.e02_empagedadosretmov', '=', 'empagedadosretmov.e76_codmov')
                    ->on('empagedadosretmovocorrencia.e02_empagedadosret', '=', 'empagedadosretmov.e76_codret');
            })
            ->leftJoin('errobanco', 'errobanco.e92_sequencia', '=', 'empagedadosretmovocorrencia.e02_errobanco')
            ->leftJoin('empageconfche', 'empageconfche.e91_codmov', '=', 'empagemov.e81_codmov')
            ->leftJoin('corconf', function ($join) {
                $join->on('corconf.k12_codmov', '=', 'empageconfche.e91_codcheque')
                    ->where('corconf.k12_ativo', '=', true);
            })
            ->leftJoin('corempagemov', 'corempagemov.k12_codmov', '=', 'empagemov.e81_codmov')
            ->leftJoin('pagordemele', 'pagordemele.e53_codord', '=', 'empord.e82_codord')
            ->leftJoin('empagenotasordem', 'empagenotasordem.e43_empagemov', '=', 'empagemov.e81_codmov');

        $query->where('e82_codord', '=', $iCodord)
        ->whereNull('e85_codmov');

        $query->orderBy('e81_codmov', 'desc');

        return $query->get()->toArray();
    }

    public function excluiMovimentoTodasTabelas(?int $iMovimento = null, ?int $iConta = null, ?int $iEmpenho = null, ?string $sDataCancelamento = null, ?int $iCodord = null, ?float $fValor = null): void
    {
        $result = DB::table('empagemov')
        ->join('empagepag', 'e85_codmov', 'e81_codmov')
        ->join('empagetipo', 'e85_codtipo', 'e83_codtipo')
        ->join('empord', 'e85_codmov', 'e82_codmov')
        ->where('e83_conta', $iConta)
        ->where('e81_numemp', $iEmpenho)
        ->where('e81_cancelado', $sDataCancelamento)
        ->where('e82_codord', $iCodord)
        ->where('e81_valor', $fValor)
        ->select(DB::raw('min(e81_codmov) as e81_codmov'))
        ->get()
        ->toArray();

        if ($iMovimento === null && count($result) > 0) {
            $iMovimento = $result[0]->e81_codmov;
        }

        if ($iMovimento !== null) {
            
            $tablesDelete = [
                'retencaoempagemov'        => 'e27_empagemov',
                'emppresta'                => 'e45_codmov',
                'empord'                   => 'e82_codmov',
                'empageconf'               => 'e86_codmov',
                'empagemovforma'           => 'e97_codmov',
                'empagepag'                => 'e85_codmov',
                'empageslip'               => 'e89_codmov',
                'empageconcarpeculiar'     => 'e79_empagemov',
                'empagemovtipotransmissao' => 'e25_empagemov',
                'corconf'                  => 'k12_codmov',
                'empageconfche'            => 'e91_codmov',
                'empageconfgera'           => 'e90_codmov',
                'corempagemov'             => 'k12_codmov',
                'empagenotasordem'         => 'e43_empagemov',
                'empagemovslips'           => 'k107_empagemov',
                'empagemovconta'           => 'e98_codmov',
                'movimentacaodedivida'     => 'op02_codigoplanilha',
                'empagemov'                => 'e81_codmov',
            ];

            foreach ($tablesDelete as $table => $column) {
                DB::table($table)
                ->where($column, $iMovimento)
                ->delete();
            }

            DB::table($table)
            ->whereIn($column, function ($query) use($iMovimento) {
                $query->select('e91_codcheque')
                ->from('empageconfche')
                ->where('e91_codmov', $iMovimento);
            })
            ->delete();					
        }
    }


}
