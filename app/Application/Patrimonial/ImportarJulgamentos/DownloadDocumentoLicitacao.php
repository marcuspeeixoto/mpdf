<?php

namespace App\Application\Patrimonial\ImportarJulgamentos;

use App\Repositories\Contracts\HandleRepositoryInterface;
use App\Services\PcorcamaAexos\DownloadAnexo;

class DownloadDocumentoLicitacao implements HandleRepositoryInterface {
  
  private DownloadAnexo $downloadAnexo;

  public function __construct()
  {
    $this->downloadAnexo = new DownloadAnexo();
  }

  public function handle(object $data)
  {
    return $this->downloadAnexo->execute($data);
  }

}