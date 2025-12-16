<?php

namespace App\Services\Caixa;

use App\Repositories\Caixa\CornumpRepository;

class CornumpService
{
    protected CornumpRepository $cornumpRepository;

    public function __construct()
    {
        $this->cornumpRepository = new CornumpRepository();
    }

    public function buscarSugestoesReceita(int $codigoReduzido, int $ano)
    {
        try {
            $dados = $this->cornumpRepository->buscarSugestoesReceita($codigoReduzido, $ano);
            return ['status' => true, 'dados' => $dados];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}