<?php

namespace App\Repositories\Financeiro\Orcamento;

use App\Models\Financeiro\Orcamento\Ppaversao;
use App\Repositories\Financeiro\Orcamento\PpaversaoRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\JoinClause;

class PpaversaoRepository implements PpaversaoRepositoryInterface
{
    private Ppaversao $model;

    public function __construct()
    {
        $this->model = new Ppaversao;
    }

    public function inserir(array $dados): array
    {
        return $this->model->create($dados)->toArray();
    }

    public function editar(int $sequencial, array $dados): bool
    {
        return DB::table('ppaversao')->where('o119_sequencial',$sequencial)->update($dados);
    }

    public function excluir(int $sequencial): bool
    {
        return DB::table('ppaversao')->where('o119_sequencial',$sequencial)->delete();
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
    function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = null, ?int $iSequencial = null): array
    {
        $query = DB::table('ppaversao');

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
            $query->where('ppaversao.o119_sequencial', $iSequencial);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query->get()->toArray();
    }

    function buscarPorLei(int $iPpaLei) : array
    {
        $aCampos = [
            'o119_sequencial',
            'o119_ppalei',
            'o119_versao',
            'o119_datainicio',
            'o119_datatermino',
        ];

        $aWhere = [
            ['o119_ppalei', '=', $iPpaLei]
        ];

        $aOrdem = [
            ['o119_sequencial', 'asc']
        ];

        return $this->buscar($aCampos, $aWhere, $aOrdem);
    }
}
