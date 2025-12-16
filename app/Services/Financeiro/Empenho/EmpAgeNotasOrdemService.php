<?php

namespace App\Services\Financeiro\Empenho;

use App\Repositories\Financeiro\Empenho\EmpAgeNotasOrdemRepository;

class EmpAgeNotasOrdemService
{
    protected EmpAgeNotasOrdemRepository $empAgeNotasOrdemRepository;

    public function __construct()
    {
        $this->empAgeNotasOrdemRepository = new EmpAgeNotasOrdemRepository;
    }

    public function buscaPorOpAuxiliar(int $iOrdemAuxiliar) {
        try {
            $data = $this->empAgeNotasOrdemRepository->buscaPorOpAuxiliar($iOrdemAuxiliar);

            if (!$data) {
                throw new \Exception("Não foi possivel inserir dados.");
            }

            return ['status' => true, 'dados' => $data];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}