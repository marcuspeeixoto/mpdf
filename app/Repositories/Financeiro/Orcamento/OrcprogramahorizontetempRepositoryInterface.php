<?php

namespace App\Repositories\Financeiro\Orcamento;

interface OrcprogramahorizontetempRepositoryInterface
{

    public function insert(array $dados);

    public function update(int $sequencial, int $ano, array $dados): bool;

    public function delete(int $sequencial, int $ano): bool;

    public function find(?int $sequencial = null, ?int $ano = null, array $aCampos = [], array $aJoins = [], array $aWhere = [], array $aOrdem = []): array;
    
}
