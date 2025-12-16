<?php

namespace App\Repositories\Financeiro\Orcamento;

use Illuminate\Database\Query\Builder;
use stdClass;

interface OrcprogramaRepositoryInterface
{

    public function inserir(array $dados);

    public function editar(int $sequencial, int $ano, array $dados): bool;

    public function excluir(int $sequencial, int $ano): bool;

    public function buscar(array $aCampos = [], array $aWhere = [], array $aOrdem = [], array $aJoins = [], ?bool $isDistinct = false, ?int $iCodRegistro = null, ?int $iAno = null): Builder;

    public function buscarPorLei(int $iLeiPpa, string $sFiltroCodigo, int $iVersao, ?array $aOrdem = null): array;

    public function editarProgramasEmLote(stdClass $oPpa, array $aProgramas, stdClass $aDados): array;

    public function auditoriaPpa(int $iLeiPpa, int $iAno, int $iVersao): array;
}
