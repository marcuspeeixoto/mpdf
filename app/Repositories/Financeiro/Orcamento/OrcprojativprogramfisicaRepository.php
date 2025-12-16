<?php

namespace App\Repositories\Financeiro\Orcamento;

use App\Models\Financeiro\Orcamento\Orcprojativprogramfisica;
use App\Repositories\Financeiro\Orcamento\OrcprojativprogramfisicaRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\JoinClause;

class OrcprojativprogramfisicaRepository implements OrcprojativprogramfisicaRepositoryInterface
{
    private Orcprojativprogramfisica $model;

    public function __construct()
    {
        $this->model = new Orcprojativprogramfisica;
    }

    public function insert(array $dados)
    {
        try{
            $o17_sequencial = $this->model->getNextval();
            $dados['o17_sequencial'] = $o17_sequencial;
            $created = $this->model->create($dados);

            return $created ? $created->toArray() : false;
        } catch (\Exception $e){
            return false;
        }
    }

    public function update(int $sequencial, int $ano, array $dados): bool
    {

        return DB::table('orcprojativprogramfisica')->where('o28_orcprojativ',$sequencial)->where('o28_anousu', $ano)->update($dados);
    }

    public function delete(int $sequencial, int $ano): bool
    {

        return DB::table('orcprojativprogramfisica')->where('o28_orcprojativ',$sequencial)->where('o28_anousu', $ano)->delete();

    }

    /**
     * Método para procurar registros na tabela a partir de parametros:
     * Sequencial - Coluna sequencial da tabela
     * $aCampos - Array de campos de select. Ex: ['coluna1', 'coluna2']
     * $aJoins - Array com joins a serem realizados na consulta gerados com o Helper MontaJoins.
     * $aWhere  - Array de condições. Ex: [['coluna1', '=', valor1], ['coluna2', '=', valor2]]
     * $aOrdem  - Array para Ordenação. Ex: ['coluna1', 'coluna2']
     */
    function find(?int $sequencial = null, ?int $ano = null, array $aCampos = [], array $aJoins = [], array $aWhere = [], array $aOrdem = []): array
    {
        $query = DB::table('orcprojativprogramfisica');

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
        } elseif ($sequencial !== null && $ano !== null) {
            $query->where('orcprojativprogramfisica.o28_orcprojativ', $sequencial);
            $query->where('orcprojativprogramfisica.o28_anousu', $ano);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query->get()->toArray();
    }
}
