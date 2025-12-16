<?php

namespace App\Repositories\Financeiro\Contabilidade;

interface ConlancamRepositoryInterface
{
    public function inserir(array $dados): object;

    public function inserirEmTransaction(array $dados): object;

    public function editar(int $sequencial, array $dados): bool;

    public function excluir(int $sequencial): bool;

    public function excluirPorRegistro(array $dados): int;
    
    public function buscarDataMaisAntigaEntreLancamentos(string $sLancamentos): array;

    public function verificarLancamentosParaExclusao(string $sLancamentosPagamento, array $aPagamentos): array;

    public function excluirPagamento(string $sPagamentos, string $c80_codlan, int $iAnoUsu): array;

    public function buscarPagamentosParaExclusao(int $iCodOrdem): array;
}
