<?php

namespace App\Services\Configuracoes;

use App\Services\Contracts\Configuracoes\ApiRFPServiceInterface;

class ApiRFPService implements ApiRFPServiceInterface
{
    private string $url;
    private string $cliente;

    public function __construct()
    {
        $this->url = env('RFP_URL', '');
        $this->cliente = env('RFP_CLIENT', '');
    }

    public function getURL()
    {
        return $this->url;
    }

    public function getCliente()
    {
        return $this->cliente;
    }
}
