<?php

namespace App\Repositories\Financeiro\Empenho;

use App\DTOs\Financeiro\Empenho\RetencaoreceitasDTO;
use App\Helpers\MontarJoins;
use App\Models\Financeiro\Empenho\Retencaoreceitas;
use App\Repositories\Financeiro\Empenho\RetencaoreceitasRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;

class RetencaoreceitasRepository implements RetencaoreceitasRepositoryInterface
{

    private const TABELA = 'retencaoreceitas';
    private const SEQUENCIAL = 'e23_sequencial';

    private Retencaoreceitas $model;

    private MontarJoins $montarJoins;

    public function __construct()
    {
        $this->model = new Retencaoreceitas;

        $this->montarJoins = new MontarJoins;
    }

    public function inserir(array $dados): object
    {
        $dto = RetencaoreceitasDTO::fromArray($dados);

        $this->model->save($dto->toArray());

        return RetencaoreceitasDTO::retorno($this->model->toArray())->toArray();
    }

    public function inserirEmTransaction(array $dados): object
    {
        $dto = RetencaoreceitasDTO::fromArray($dados);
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
        
        return RetencaoreceitasDTO::retorno((array)$retorno[0]);
    }

    public function editar(int $sequencial, array $dados): bool
    {
        $dto = RetencaoreceitasDTO::fromArray((array) $dados);

        return DB::table(self::TABELA)->where(self::SEQUENCIAL, $sequencial)->update($dto->toArray());
    }

    public function excluir(int $sequencial): bool
    {
        return DB::table(self::TABELA)->where(self::SEQUENCIAL, $sequencial)->delete();
    }

    public function excluirPorRegistro(array $dados): int
    {
        $dto = RetencaoreceitasDTO::fromArray((array) $dados);        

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
}
