<?php

namespace App\Application\Patrimonial\ImportarJulgamentos;

use App\Repositories\Contracts\HandleRepositoryInterface;
use App\Services\PcorcamaAexos\DeleteAnexo;

class RemoveDocumentoLicitacao implements HandleRepositoryInterface {
  
  private DeleteAnexo $deleteAnexo;

  public function __construct()
  {
    $this->deleteAnexo = new DeleteAnexo();
  }

  public function handle(object $data)
  {
    return $this->deleteAnexo->execute($data);
  }

}