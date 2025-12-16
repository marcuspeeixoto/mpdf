<?php

namespace App\Repositories\Financeiro\Empenho;

use Illuminate\Database\Query\Builder;

interface OperacaodecreditoRepositoryInterface
{
    public function inserir(array $dados): object;

    public function inserirEmTransaction(array $dados): object;

    public function editar(int $sequencial, array $dados): bool;

    public function excluir(int $sequencial): bool;

    public function excluirPorRegistro(array $dados): int;

    public function validarDividaParaCredor(string $sElemento, string $iCredor, int $iDivida): array;
}