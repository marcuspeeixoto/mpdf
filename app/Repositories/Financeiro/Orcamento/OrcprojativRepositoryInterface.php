<?php

namespace App\Repositories\Financeiro\Orcamento;

use Illuminate\Database\Query\Builder;
use stdClass;

interface OrcprojativRepositoryInterface
{

    public function inserir(array $dados): array;

    public function editar(int $sequencial, int $ano, array $dados): bool;

    public function excluir(int $sequencial, int $ano): bool;

    public function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], bool $isDistinct = false, ?int $iCodRegistro = null, ?int $iAno = null): Builder;
    
    public function buscarPorLei(int $iLeiPpa, string $sFiltroCodigo, int $iVersao, array $aOrdem): array;

    public function editarEmLote(stdClass $oPpa, array $aProjativ, stdClass $aDados) : void;

    public function auditoriaPpa(int $iLeiPpa, int $iAno, int $iVersao): array;
}
