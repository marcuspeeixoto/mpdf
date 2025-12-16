<?php

namespace App\Repositories\Financeiro\Empenho;

use App\DTOs\Empenho\EmpautitemDTO;
use App\Models\Financeiro\Empenho\Empautitem;
use App\Repositories\Financeiro\Empenho\EmpautitemRepositoryInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\JoinClause;

class EmpautitemRepository implements EmpautitemRepositoryInterface
{
    private Empautitem $model;

    public function __construct()
    {
        $this->model = new Empautitem;
    }

    public function inserir(array $dados): object
    {
        $dto = EmpautitemDTO::fromArray($dados);
        $e55_sequen = $dto->getSequen();

        if (!$e55_sequen || $e55_sequen === 0) {
            $e55_sequen = $this->model->where('e55_autori', $dto->getAutori())->max('e55_sequen') + 1;
            $dto->setSequen($e55_sequen);
        } 

        $this->model->saveQuietly($dto->toArray());
        
        return EmpautitemDTO::retorno($this->model->toArray())->toArray();
    }

    public function inserirEmTransaction(array $dados): object
    {
        $dto = EmpautitemDTO::fromArray($dados);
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
        
        return EmpautitemDTO::retorno((array)$retorno[0]);
    }

    public function editar(int $iAutorizacao, int $sequen, array $dados): bool
    {
        return DB::table('empautitem')
        ->where('e55_autori',$iAutorizacao)
        ->where('e55_sequen',$sequen)
        ->update($dados);
    }

    public function excluir(int $iAutorizacao, int $sequen): bool
    {
        return DB::table('empautitem')
        ->where('e55_autori',$iAutorizacao)
        ->where('e55_sequen',$sequen)
        ->delete();
    }

    public function excluirPorRegistro(array $dados): int
    {
        $dto = EmpautitemDTO::fromArray((array) $dados);        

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
    function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iSequencial = null): Builder
    {
        $query = DB::table('empautitem');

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
            $query->where('empautitem.e55_autori', $iSequencial);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }
}
