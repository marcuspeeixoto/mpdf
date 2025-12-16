<?php

namespace App\Repositories\Financeiro\Empenho;

use App\DTOs\Empenho\OperacaodecreditoDTO;
use App\Models\Financeiro\Empenho\Operacaodecredito;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class OperacaodecreditoRepository implements OperacaodecreditoRepositoryInterface
{
    private const TABELA = 'db_operacaodecredito';
    private const SEQUENCIAL = 'op01_sequencial';

    private Operacaodecredito $model;

    public function __construct()
    {
        $this->model = new Operacaodecredito;
    }

    public function inserir(array $dados): object
    {
        $dto = OperacaodecreditoDTO::fromArray($dados);
        $this->model->fill($dto->toArray());
        $this->model->save();

        return OperacaodecreditoDTO::retorno($this->model->toArray());
    }

    public function inserirEmTransaction(array $dados): object
    {
        $dto = OperacaodecreditoDTO::fromArray($dados);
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

        return OperacaodecreditoDTO::retorno((array)$retorno[0]);
    }

    public function editar(int $sequencial, array $dados): bool
    {
        $dto = OperacaodecreditoDTO::fromArray($dados);

        return DB::table(self::TABELA)->where(self::SEQUENCIAL, $sequencial)->update($dto->toArray());
    }

    public function excluir(int $sequencial): bool
    {
        return DB::table(self::TABELA)->where(self::SEQUENCIAL, $sequencial)->delete();
    }

    public function excluirPorRegistro(array $dados): int
    {
        $dto = OperacaodecreditoDTO::fromArray($dados);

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

    public function validarDividaParaCredor(string $sElemento, string $iCredor, int $iDivida): array
    {
        $aPrefixosOutrasDividas     = ['3271', '3273', '3274', '4671', '4673', '4674'];
        $aPrefixosIntraorçamentaria = ['3291', '4691'];
        
        $aWhere = [
            ['op01_credor', '=', $iCredor],
            ['op01_sequencial', '=', $iDivida]
        ];

        if(in_array(substr($sElemento, 0, 4), $aPrefixosOutrasDividas)) {
            $aWhere[] = ['op01_tipolancamento', '=', '20'];
            $aWhere[] = ['op01_detalhamentodivida', '=', '15'];
        } else if(in_array(substr($sElemento, 0, 4), $aPrefixosIntraorçamentaria)) {
            $aWhere[] = ['op01_tipocredor', '=', '2'];
        } else {
            $aWhere[] = ['op01_tipolancamento', '<>', '20']; 
            $aWhere[] = ['op01_detalhamentodivida', '<>', '15']; 
            $aWhere[] = ['op01_tipocredor', '<>', '2'];
        }

        return $this->buscar([DB::raw(1)],$aWhere)->get()->toArray();
    }
}