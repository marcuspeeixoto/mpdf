<?php

namespace App\Application\Patrimonial\AdesaoRegistroPrecos;

use App\Repositories\Contracts\HandleRepositoryInterface;
use App\Services\AdesaoRegPrecos\DeleteItensAdesaoRegistroPrecos;

class RemoverItensAdesaoPrecos implements HandleRepositoryInterface {
  
  private DeleteItensAdesaoRegistroPrecos $deleteItensAdesaoRegistroPrecos;

  public function __construct()
  {
    $this->deleteItensAdesaoRegistroPrecos = new DeleteItensAdesaoRegistroPrecos();
  }

  public function handle(object $data)
  {
    return $this->deleteItensAdesaoRegistroPrecos->execute($data);
  }

}