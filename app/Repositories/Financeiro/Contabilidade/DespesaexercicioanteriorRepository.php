<?php

namespace App\Repositories\Financeiro\Contabilidade;

use App\Models\Financeiro\Contabilidade\Despesaexercicioanterior;
use App\Repositories\Financeiro\Contabilidade\DespesaexercicioanteriorRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\JoinClause;

class DespesaexercicioanteriorRepository implements DespesaexercicioanteriorRepositoryInterface
{
    private Despesaexercicioanterior $model;

    public function __construct()
    {
        $this->model = new Despesaexercicioanterior;
    }

    public function insert(array $dados): array
    {
        return $this->model->create($dados)->toArray();
    }

    public function update(int $sequencial, array $dados): bool
    {

        return DB::table('despesaexercicioanterior')->where('c233_sequencial',$sequencial)->update($dados);
    }

    public function delete(int $sequencial): bool
    {

        return DB::table('despesaexercicioanterior')->where('c233_sequencial',$sequencial)->delete();

    }

    /**
     * Método para procurar registros na tabela a partir de parametros:
     * Sequencial - Coluna sequencial da tabela
     * $aCampos - Array de campos de select. Ex: ['coluna1', 'coluna2']
     * $aJoins - Array com joins a serem realizados na consulta gerados com o Helper MontaJoins.
     * $aWhere  - Array de condições. Ex: [['coluna1', '=', valor1], ['coluna2', '=', valor2]]
     * $aOrdem  - Array para Ordenação. Ex: ['coluna1', 'coluna2']
     */
    function find(?int $sequencial = null, array $aCampos = [], array $aJoins = [], array $aWhere = [], array $aOrdem = []): array
    {
        $query = DB::table('despesaexercicioanterior');

        if (!empty($aCampos)) {
            $query->select($aCampos);
        } else {
            $query->select('*');
        }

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
        } elseif ($sequencial !== null) {
            $query->where('despesaexercicioanterior.c233_sequencial', $sequencial);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }
        
        return $query->get()->toArray();
    }
}
