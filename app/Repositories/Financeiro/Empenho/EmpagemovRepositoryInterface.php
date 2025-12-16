<?php

namespace App\Repositories\Financeiro\Empenho;

interface EmpagemovRepositoryInterface
{
    public function inserir(array $dados): object;

    public function inserirEmTransaction(array $dados): object;

    public function editar(int $sequencial, array $dados): bool;

    public function excluir(int $sequencial): bool;

    public function excluirPorRegistro(array $dados): int;
    
    public function buscarConsemp(int $iCodord): array;

    public function excluiMovimentoTodasTabelas(?int $iMovimento = null, ?int $iConta = null, ?int $iEmpenho = null, ?string $sDataCancelamento = null, ?int $iCodord = null, ?float $fValor = null): void;

}
