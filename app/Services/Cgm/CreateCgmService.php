<?php

namespace App\Services\Cgm;

use App\Models\Cgm;
use App\Repositories\Patrimonial\Protocolo\CgmRepository;
use Exception;

class CreateCgmService
{
    private CgmRepository $cgmRepository;

    public function __construct()
    {
        $this->cgmRepository = new CgmRepository();
    }

    public function execute(array $data)
    {
        try {
            return Cgm::create($data);
        } catch (Exception $e) {
            throw new Exception("Erro ao criar CGM: " . $e->getMessage(), 0, $e);
        }
    }
}
