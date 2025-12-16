<?php

namespace App\Services\Cgm;

use App\Models\Cgm;
use Exception;

class FindCgmByCpfService
{
    public function execute(string $z01_cgccpf)
    {
        try {
            $oCgm = Cgm::where('z01_cgccpf', $z01_cgccpf)->first();

            if(empty($oCgm)) {
                return [
                    'status'  => 400,
                    'message' => 'CGM informado não foi encontrado!',
                    'data'    => []
                ];
            } else {
                return [
                    'status' => 200,
                    'message' => 'CGM encontrado com sucesso!',
                    'data' => [
                        'cgm' => $oCgm->toArray()
                    ]
                ];
            }
        } catch (Exception $e) {
            return [
                'status'  => 500,
                'message' => 'Erro ao buscar CGM: ' . $e->getMessage(),
                'data'    => []
            ];
        }
    }
}