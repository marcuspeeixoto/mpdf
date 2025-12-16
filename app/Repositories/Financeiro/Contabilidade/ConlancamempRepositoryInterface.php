<?php

namespace App\Repositories\Financeiro\Contabilidade;

use App\Models\Financeiro\Contabilidade\Conlancamemp;
use Illuminate\Database\Eloquent\Collection;

interface ConlancamempRepositoryInterface
{

    public function insert(array $dados): array;

    public function update(int $sequencial, array $dados): bool;

    public function delete(int $sequencial): bool;

    public function find(?int $sequencial = null, array $aCampos = [], array $aJoins = [], array $aWhere = [], array $aOrdem = []): array;
    
    public function consultaDadosDeDescontos(
        ?int $e82_codord,
        ?int $e82_codord2,
        ?string $e60_codemp,
        ?string $dataordeminicial,
        ?string $dataordemfinal,
        ?int $z01_numcgm,
        ?int $o15_codigo
    ): array;

    public function consultaDescontosParaExclusao(int $e82_codord, int $e94_codanu): array;

}
