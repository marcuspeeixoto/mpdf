<?php

namespace App\Repositories\Financeiro\Contabilidade;

interface DespesaexercicioanteriorRepositoryInterface
{

    public function insert(array $dados): array;

    public function update(int $sequencial, array $dados): bool;

    public function delete(int $sequencial): bool;

    public function find(?int $sequencial = null, array $aCampos = [], array $aJoins = [], array $aWhere = [], array $aOrdem = []): array;  

}
