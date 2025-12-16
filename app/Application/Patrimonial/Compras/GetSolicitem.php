<?php

namespace App\Application\Patrimonial\Compras;

use App\Repositories\Contracts\HandleRepositoryInterface;
use App\Services\Solicitem\GetSolicitemByCodRegistro;

class GetSolicitem implements HandleRepositoryInterface {
    private GetSolicitemByCodRegistro $getSolicitemByCodRegistro;

    public function __construct()
    {
        $this->getSolicitemByCodRegistro = new GetSolicitemByCodRegistro();
    }

    public function handle($data){
        return $this->getSolicitemByCodRegistro->execute($data);
    }

}
