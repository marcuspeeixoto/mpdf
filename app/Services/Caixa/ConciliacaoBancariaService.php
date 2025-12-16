<?php

namespace App\Services\Caixa;

use App\Repositories\Caixa\ConciliacaoBancariaRepository;

class ConciliacaoBancariaService
{
    protected ConciliacaoBancariaRepository $conciliacaoBancariaRepository;

    public function __construct()
    {
        $this->conciliacaoBancariaRepository = new ConciliacaoBancariaRepository();
    }

    public function verificaFechamento(int $conta, string $data): bool
    {
        try {
            return $this->conciliacaoBancariaRepository->verificaFechamento($conta, $data);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}