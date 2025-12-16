<?php

namespace App\Services\Patrimonial\compras;

use App\Repositories\Patrimonial\Compras\PcMaterRepository;

class PcmaterService
{
    protected PcMaterRepository $repositorioPrincipal;

    public function __construct()
    {
        $this->repositorioPrincipal = new PcMaterRepository;
    }

    public function buscarItemERecurso(int $iCodigoItem, int $iExercicio): array
    {
        try {
            $result = $this->repositorioPrincipal->buscarItemERecurso($iCodigoItem, $iExercicio);

            if (!$result) {
                throw new \Exception("Não foi possivel encontrar dados.");
            }

            return ['status' => true, 'dados' => $result];
        } catch(\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

}
