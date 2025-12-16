<?php

namespace App\Repositories\RH\Pessoal;

use App\DTOs\RH\Pessoal\InssirfDTO;
use App\Models\RH\Pessoal\Inssirf;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class InssirfRepository implements InssirfRepositoryInterface
{
    private const TABELA = 'inssirf';
    private const SEQUENCIAL = 'r33_codigo';

    private Inssirf $model;

    public function __construct()
    {
        $this->model = new Inssirf;
    }

    public function inserir(array $dados): object
    {
        $dto = InssirfDTO::fromArray($dados);
        $this->model->fill($dto->toArray());
        $this->model->save();

        return InssirfDTO::retorno($this->model->toArray());
    }

    public function inserirEmTransaction(array $dados): object
    {
        $dto = InssirfDTO::fromArray($dados);
        $sTabela = $this->model->getTable();

        if ($this->model->hasSequence) {
            $sChave = $this->model->getKeyName();
            $dto->{$sChave} = $this->model->getNextVal();
        }

        $lInsert = DB::table($sTabela)->insert($dto->toArray());

        if ($lInsert) {
            $retorno = DB::table($sTabela)->where($dto->toArray())->get()->toArray();
        } else {
            throw new \Exception("Erro ao inserir registro.");
        }

        return InssirfDTO::retorno((array)$retorno[0]);
    }

    public function editar(int $sequencial, array $dados): bool
    {
        $dto = InssirfDTO::fromArray($dados);

        return DB::table(self::TABELA)->where(self::SEQUENCIAL, $sequencial)->update($dto->toArray());
    }

    public function excluir(int $sequencial): bool
    {
        return DB::table(self::TABELA)->where(self::SEQUENCIAL, $sequencial)->delete();
    }

    public function excluirPorRegistro(array $dados): int
    {
        $dto = InssirfDTO::fromArray($dados);

        return DB::table($this->model->getTable())->where($dto->toArray())->delete();
    }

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
                $query->{$join['type'] . 'Join'}($join['table'], function ($joinClause) use ($join) {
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
                } else if (count($condicao) === 3) {
                    $query->where(...$condicao);
                }
            }
        } elseif ($iSequencial !== null) {
            $query->where(self::TABELA . '.' . self::SEQUENCIAL, $iSequencial);
        }

        if (!empty($aOrdem)) {
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }

    public function buscarPorPeriodo(int $iExercicio, int $iMes, int $iInstituicao, string $sPrevidencias):array
    {
        $aCampos = [
            'r33_ppatro as patronal', 
            'r33_aliqsuplprev as suplementar', 
            'r33_gilratajust as gilrat',
            'r33_codele as elemento',
            'r33_codelesupl as elemento_suplementar',
            'r33_codtab as previdencia'
        ];

        $aWhere = [
            ['r33_anousu', '=', $iExercicio],
            ['r33_mesusu', '=', $iMes],
            ['r33_instit', '=', $iInstituicao],
        ];

        if ($sPrevidencias !== '') $aWhere[] = ['raw', "r33_codtab in ({$sPrevidencias})"];

        return $this->buscar($aCampos,$aWhere, [], [], true)->get()->toArray();
    }
}