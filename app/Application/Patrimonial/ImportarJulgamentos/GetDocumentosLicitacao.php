<?php

namespace App\Application\Patrimonial\ImportarJulgamentos;

use App\Repositories\Contracts\HandleRepositoryInterface;
use App\Services\PcorcamaAexos\GetDocumentosByLicitacao;

class GetDocumentosLicitacao implements HandleRepositoryInterface {
  
  private GetDocumentosByLicitacao $getDocumentosByLicitacao;

  public function __construct()
  {
    $this->getDocumentosByLicitacao = new GetDocumentosByLicitacao();
  }

  public function handle(object $data)
  {
    return $this->getDocumentosByLicitacao->execute($data);
  }

}