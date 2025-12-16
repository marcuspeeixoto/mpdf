<?php

namespace App\Repositories\Sicom;

use App\DTOs\Sicom\InfocomplementaresinstitDTO;
use App\Models\Sicom\Infocomplementaresinstit;
use App\Repositories\Sicom\InfocomplementaresinstitRepositoryInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\JoinClause;

class InfocomplementaresinstitRepository implements InfocomplementaresinstitRepositoryInterface
{
    private Infocomplementaresinstit $model;

    public function __construct()
    {
        $this->model = new Infocomplementaresinstit;
    }

    public function inserir(array $dados): object
    {
        $dto = InfocomplementaresinstitDTO::fromArray($dados);

        return InfocomplementaresinstitDTO::retorno($this->model->create($dto->toArray())->toArray());
    }

    public function editar(int $sequencial, array $dados): bool
    {
        $dto = InfocomplementaresinstitDTO::fromArray($dados);

        return DB::table('infocomplementaresinstit')->where('si09_sequencial',$sequencial)->update($dto->toArray());
    }

    public function excluir(int $sequencial): bool
    {
        return DB::table('infocomplementaresinstit')->where('si09_sequencial',$sequencial)->delete();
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
        $query = DB::table('infocomplementaresinstit');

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
            $query->where('infocomplementaresinstit.si09_sequencial', $iSequencial);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }

    public function buscarPorInstituicao(int $iInstituicao): array
    {

        $aCampos = [
            'si09_sequencial as sequencial',
            'si09_tipoinstit as tipoinstit',
            'si09_codorgaotce as codorgaotce',
            'si09_opcaosemestralidade as opcaosemestralidade',
            'si09_gestor as gestor',
            'si09_cnpjprefeitura as cnpjprefeitura',
            'si09_instit as instit',
            'si09_assessoriacontabil as assessoriacontabil',
            'si09_cgmassessoriacontabil as cgmassessoriacontabil',
            'si09_codunidadesubunidade as codunidadesubunidade',
            'si09_instsiconfi as instsiconfi',
            'si09_nroleicute as nroleicute',
            'si09_dataleicute as dataleicute',
            'si09_contaunicatesoumunicipal as contaunicatesoumunicipal',
            'si09_codfundotcemg as codfundotcemg',
        ];

        $aWhere = [
            ['si09_instit', '=', $iInstituicao]
        ];

        return $this->buscar($aCampos, $aWhere, [], [])
        ->get()
        ->toArray();
    }
}
