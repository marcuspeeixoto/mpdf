<?php

namespace App\Repositories\Financeiro\Empenho;

use App\DTOs\Empenho\EmpempautDTO;
use App\Models\Financeiro\Empenho\Empempaut;
use App\Repositories\Financeiro\Empenho\EmpempautRepositoryInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\JoinClause;

class EmpempautRepository implements EmpempautRepositoryInterface
{
    private Empempaut $model;

    public function __construct()
    {
        $this->model = new Empempaut;
    }

    public function inserir(array $dados): object
    {
        $dto = EmpempautDTO::fromArray($dados);
        
        $this->model->saveQuietly($dto->toArray());

        return EmpempautDTO::retorno($this->model->toArray());
    }

    public function inserirEmTransaction(array $dados): object
    {
        $dto = EmpempautDTO::fromArray($dados);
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
        
        return EmpempautDTO::retorno((array)$retorno[0]);
    }

    public function editar(int $sequencial, array $dados): bool
    {
        $dto = EmpempautDTO::fromArray($dados);

        return DB::table('empempaut')->where('e61_numemp',$sequencial)->update($dto->toArray());
    }

    public function excluir(int $sequencial): bool
    {
        return DB::table('empempaut')->where('e61_numemp',$sequencial)->delete();
    }

    public function excluirPorRegistro(array $dados): int
    {
        $dto = EmpempautDTO::fromArray((array) $dados);        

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
        $query = DB::table('empempaut');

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
            $query->where('empempaut.e61_numemp', $iSequencial);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }
}
