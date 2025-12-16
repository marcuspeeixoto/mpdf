<?php

namespace App\Application\Patrimonial\Licitacoes;

use App\Repositories\Contracts\HandleRepositoryInterface;
use App\Services\Licresp\CheckLicrespService;

class VerificaCgmSelecionado implements HandleRepositoryInterface{
    private CheckLicrespService $checkLicrespService;

    public function __construct(){
        $this->checkLicrespService = new CheckLicrespService();
    }

    public function handle(object $data){
        return $this->checkLicrespService->execute($data);
    }

}
