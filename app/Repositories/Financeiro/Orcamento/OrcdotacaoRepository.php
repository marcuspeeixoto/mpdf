<?php

namespace App\Repositories\Financeiro\Orcamento;

use App\DTOs\Orcamento\OrcdotacaoDTO;
use App\Models\OrcDotacao;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;

class OrcdotacaoRepository
{
    private const TABELA = 'orcdotacao';
    private const SEQUENCIAL = 'o58_coddot';
    private const COLUNA_ANO = 'o58_anousu';

    private OrcDotacao $model;

    public function __construct()
    {
        $this->model = new OrcDotacao();
    }

    public function inserir(array $dados): object
    {
        $dto = OrcdotacaoDTO::fromArray($dados);
        $this->model->fill($dto->toArray());
        $this->model->save();

        return OrcdotacaoDTO::retorno($this->model->toArray());
    }

    public function inserirEmTransaction(array $dados): object
    {
        $dto = OrcdotacaoDTO::fromArray($dados);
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

        return OrcdotacaoDTO::retorno((array)$retorno[0]);
    }

    public function editar(int $sequencial, int $iAno, array $dados): bool
    {
        $dto = OrcdotacaoDTO::fromArray($dados);

        return DB::table(self::TABELA)->where(self::COLUNA_ANO, $iAno)->where(self::SEQUENCIAL, $sequencial)->update($dto->toArray());
    }

    public function excluir(int $sequencial, int $iAno): bool
    {
        return DB::table(self::TABELA)->where(self::COLUNA_ANO, $iAno)->where(self::SEQUENCIAL, $sequencial)->delete();
    }

    public function excluirPorRegistro(array $dados): int
    {
        $dto = OrcdotacaoDTO::fromArray($dados);

        return DB::table($this->model->getTable())->where($dto->toArray())->delete();
    }

    public function getDotacaoAnoDestino($ano,$codEle,$unidade,$orgao,$projAtiv,$codigo,$funcao,$subfuncao,$programa)
    {
        $sql = "
                SELECT o58_coddot
                    FROM orcdotacao
                    INNER JOIN orcelemento ON orcdotacao.o58_codele = orcelemento.o56_codele
                    AND orcdotacao.o58_anousu = orcelemento.o56_anousu
                    WHERE o58_anousu = $ano
                        AND o58_codele = $codEle
                        AND o58_unidade = $unidade
                        AND o58_orgao = $orgao
                        AND o58_projativ = $projAtiv
                        AND o58_codigo = $codigo
                        AND o58_funcao = $funcao
                        AND o58_subfuncao = $subfuncao
                        AND o58_programa = $programa
                ";
        $coddot = DB::select($sql);

        return $coddot[0]->o58_coddot;
    }

    public function getDotacaoAno($ano,$coddot)
    {
        $sql = "
                SELECT *
                    FROM orcdotacao
                    INNER JOIN orcelemento ON orcdotacao.o58_codele = orcelemento.o56_codele
                    AND orcdotacao.o58_anousu = orcelemento.o56_anousu
                    WHERE o58_anousu = $ano
                        AND o58_coddot = $coddot
                ";
        $coddot = DB::select($sql);

        return $coddot[0];
    }

    /**
     * Método para procurar registros na tabela a partir de parametros:
     * aCampos    - Array de campos de select. Ex: ['coluna1', 'coluna2']
     * aWhere     - Array de condições. Ex: [['coluna1', '=', valor1], ['raw', DB::raw('coluna2 > valor')]]
     * aOrdem     - Array para Ordenação. Ex: ['coluna1', 'coluna2']
     * aJoins     - Array com joins a serem realizados na consulta gerados com o Helper MontaJoins.
     * isDistinct - Flag para resultados distinct
     * iSequencial - Sequencial do registro para consulta direta 
     * iAno - Ano do registro para consulta direta 
     */
    private function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iSequencial = null, ?int $iAno = null): Builder
    {
        $query = DB::table('orcdotacao');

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
        } elseif ($iSequencial !== null && $iAno !== null) {
            $query->where('orcdotacao.o58_coddot', $iSequencial);
            $query->where('orcdotacao.o58_anousu', $iAno);
        }

        if (!empty($aOrdem)) {           
            foreach ($aOrdem as $campo) {
                $query->orderBy(...$campo);
            }
        }

        return $query;
    }

    public function buscarDotacaoAno(int $iDotacao, int $iAno): object
    {
        $aRetorno = $this->buscar([], [], [], [], false, $iDotacao, $iAno)
        ->get()
        ->toArray();

        return OrcdotacaoDTO::retorno((array)$aRetorno[0]);
    }
}
