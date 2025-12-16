<?php

namespace App\Repositories\Financeiro\Orcamento;

use App\Models\Financeiro\Orcamento\Orcparametro;
use App\Repositories\Financeiro\Orcamento\OrcparametroRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\JoinClause;

class OrcparametroRepository implements OrcparametroRepositoryInterface
{
    private Orcparametro $model;

    public function __construct()
    {
        $this->model = new Orcparametro;
    }

    public function insert(array $dados): array
    {
        return $this->model->create($dados)->toArray();
    }

    public function update(int $sequencial, array $dados): bool
    {

        return DB::table('orcparametro')->where('o50_anousu',$sequencial)->update($dados);
    }

    public function delete(int $sequencial): bool
    {

        return DB::table('orcparametro')->where('o50_anousu',$sequencial)->delete();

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
        $query = DB::table('orcparametro');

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
            $query->where('orcparametro.o50_anousu', $sequencial);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query->get()->toArray();
    }
}
