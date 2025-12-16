<?php

namespace App\Application\Financeiro\Contabilidade;

use App\Repositories\Contracts\HandleRepositoryInterface;
use App\Services\Financeiro\Contabilidade\GetDocumentosByConvenios;

class GetDocumentosConvenios implements HandleRepositoryInterface {
  
  private GetDocumentosByConvenios  $getDocumentosByConvenios;

  public function __construct()
  {
    $this->getDocumentosByConvenios  = new GetDocumentosByConvenios ();
  }

  public function handle(object $data)
  {
    return $this->getDocumentosByConvenios ->execute($data);
  }

}