<?php

namespace App\Application\Patrimonial\ImportarJulgamentos;

use App\Repositories\Contracts\HandleRepositoryInterface;
use App\Services\PcorcamaAexos\InsertAnexo;

class UploadLicitacaoDocumento implements HandleRepositoryInterface {
  
  private InsertAnexo $insertAnexo;

  public function __construct()
  {
    $this->insertAnexo = new InsertAnexo();
  }

  public function handle(object $data)
  {
    return $this->insertAnexo->execute($data);
  }

}