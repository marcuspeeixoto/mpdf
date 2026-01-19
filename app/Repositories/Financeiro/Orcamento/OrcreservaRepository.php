<?php

namespace App\Repositories\Financeiro\Orcamento;

use App\DTOs\Orcamento\OrcreservaDTO;
use App\Models\Financeiro\Orcamento\Orcreserva;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;

class OrcreservaRepository
{
    private const TABELA = 'orcreserva';
    private const SEQUENCIAL = 'o80_codres';

    private Orcreserva $model;

    public function __construct()
    {
        $this->model = new OrcReserva();
    }

    public function inserir(array $dados): object
    {
        $dto = OrcreservaDTO::fromArray($dados);
        $this->model->fill($dto->toArray());
        $this->model->save();

        return OrcreservaDTO::retorno($this->model->toArray());
    }

    public function inserirEmTransaction(array $dados): object
    {
        $dto = OrcreservaDTO::fromArray($dados);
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

        return OrcreservaDTO::retorno((array)$retorno[0]);
    }

    public function editar(int $sequencial, array $dados): bool
    {
        $dto = OrcreservaDTO::fromArray($dados);
        
        return DB::table(self::TABELA)
            ->where(self::SEQUENCIAL, $sequencial)
            ->update($dto->toArray());
    }

    public function excluir(int $sequencial): bool
    {
        return DB::table(self::TABELA)
            ->where(self::SEQUENCIAL, $sequencial)
            ->delete();
    }

    public function excluirPorRegistro(array $dados): int
    {
        $dto = OrcreservaDTO::fromArray($dados);

        return DB::table($this->model->getTable())->where($dto->toArray())->delete();
    }

    private function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iSequencial = null): Builder
    {
        $query = DB::table('orcreserva');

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
                } else if (count($condicao) === 3) {
                    $query->where(...$condicao);
                }
            }
        } elseif ($iSequencial !== null) {
            $query->where('orcreserva.o80_codres', $iSequencial);
        }

        if (!empty($aOrdem)) {
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }

    public function buscarPorReserva(int $iCodReserva): array
    {
        $aSelect = [
            'o80_codres        as codres',
            'o80_anousu        as anousu',
            'o80_coddot        as coddot',
            'o80_dtini         as dtini',
            'o80_dtfim         as dtfim',
            'o80_dtlanc        as dtlanc',
            'o80_valor         as valor',
            'o80_descr         as descr',
            'o80_vlranu        as vlranu',
            'o80_dtanu         as dtanu',
            'o80_justificativa as justificativa',
        ];

        return $this->buscar($aSelect, [], [], [], false, $iCodReserva)
        ->get()
        ->toArray();
    }
}
?>