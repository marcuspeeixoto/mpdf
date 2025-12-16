<?php

namespace App\Repositories\Financeiro\Orcamento;

use Illuminate\Database\Query\Builder;
use stdClass;

interface PpadotacaoRepositoryInterface
{

    public function inserir(array $dados): array;

    public function editar(int $sequencial, array $dados): bool;

    public function excluir(int $sequencial): bool;

    function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iSequencial = null): Builder;

    public function buscarPorVersao(int $iVersao, int $iLeiPpa, array $aFiltros, ?array $aOrdenacao = null) : array;
    
    public function editarEmLote(stdClass $oPpa, array $sDotacoes, array $aDados, int $iVersao) : void;

    /**
    * @return string|array
    */
    public function buscarFuncPpadotacao(array $aCampos, array $aWhere, ?bool $lGetSql = false, ?int $iCodRegistro = null, ?int $iAno = null);

    public function auditoriaPpa(int $iLeiPpa, int $iAno, int $iVersao, ?bool $lSuperavit, ?float $fValorMinimo): array;
}
