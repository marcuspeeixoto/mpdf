<?php
namespace App\Application\Patrimonial\DispensasInexigibilidades;

use App\Repositories\Contracts\HandleRepositoryInterface;
use App\Services\Patrimonial\Orcamento\ImportarOrcamentoService;

class ImportarOrcamento implements HandleRepositoryInterface{

    private ImportarOrcamentoService $importarOrcamentoService;

    public function __construct()
    {
        $this->importarOrcamentoService = new ImportarOrcamentoService();
    }

    public function handle(object $data)
    {
        return $this->importarOrcamentoService->execute($data);
    }
}
