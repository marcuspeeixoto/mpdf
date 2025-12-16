<?php

namespace App\Services\Financeiro\Orcamento;

use App\Repositories\Financeiro\Orcamento\OrcSuplementacaoParametroRepository;

class OrcSuplementacaoParametroService
{
    protected OrcSuplementacaoParametroRepository $repository;

    public function __construct()
    {
        $this->repository = new OrcSuplementacaoParametroRepository();
    }

    public function orcamentoAprovado(int $anousu)
    {
        return $this->repository->orcamentoAprovado($anousu);
    }

    public function pegarOrcamento(int $iAno)
    {
        return $this->repository->pegarOrcamento($iAno);
    }
}
