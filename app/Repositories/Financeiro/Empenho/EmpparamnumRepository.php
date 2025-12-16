<?php

namespace App\Repositories\Financeiro\Empenho;

use App\DTOs\Empenho\EmpparamnumDTO;
use App\Models\Financeiro\Empenho\Empparamnum;
use App\Repositories\Financeiro\Empenho\EmpparamnumRepositoryInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\JoinClause;

class EmpparamnumRepository implements EmpparamnumRepositoryInterface
{
    private Empparamnum $model;

    public function __construct()
    {
        $this->model = new Empparamnum;
    }

    public function inserir(array $dados): object
    {
        $dto = EmpparamnumDTO::fromArray($dados);

        $this->model->saveQuietly($dto->toArray());

        return EmpparamnumDTO::retorno($this->model->toArray())->toArray();
    }

    public function inserirEmTransaction(array $dados): object
    {
        $dto = EmpparamnumDTO::fromArray($dados);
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
        
        return EmpparamnumDTO::retorno((array)$retorno[0]);
    }

    public function editar(int $iExercicio, int $iInstituicao, array $dados): bool
    {
        $dto = EmpparamnumDTO::fromArray($dados);

        return DB::table('empparamnum')->where('e29_anousu',$iExercicio)->where('e29_instit',$iInstituicao)->update($dto->toArray());
    }

    public function excluir(int $iExercicio, int $iInstituicao): bool
    {
        return DB::table('empparamnum')->where('e29_anousu',$iExercicio)->where('e29_instit',$iInstituicao)->delete();
    }

    public function excluirPorRegistro(array $dados): int
    {
        $dto = EmpparamnumDTO::fromArray((array) $dados);        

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
    private function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iSequencial = null, ?int $iInstituicao = null): Builder
    {
        $query = DB::table('empparamnum');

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
        } elseif ($iSequencial !== null && $iInstituicao !== null) {
            $query->where('empparamnum.e29_anousu', $iSequencial);
            $query->where('empparamnum.e29_instit', $iInstituicao);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }

    public function buscarPorExercicio(int $iExercicio, int $iInstituicao): array
    {

        $aCampos = [
            'e29_anousu as anousu',
            'e29_instit as instit',
            'e29_codemp as codemp',
        ];

        return $this->buscar($aCampos, [], [], [], false, $iExercicio, $iInstituicao)
        ->get()
        ->toArray();
    }
}
