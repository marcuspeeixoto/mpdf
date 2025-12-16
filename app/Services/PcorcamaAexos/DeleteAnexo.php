<?php

namespace App\Services\PcorcamaAexos;

use App\Repositories\Patrimonial\Licitacao\PcorcamanexosRepository;
use Illuminate\Database\Capsule\Manager as DB;

class DeleteAnexo {
  private PcorcamanexosRepository $pcorcamanexosRepository;

  public function __construct()
  {
    $this->pcorcamanexosRepository = new PcorcamanexosRepository();
  }

  public function execute(object $data){
    if(empty($data->pc98_sequencial)){
      return [
        'status' => 500,
        'message' => 'Informe o identificador da documento'
      ];
    }
    
    DB::beginTransaction();
    try{
      $this->pcorcamanexosRepository->delete($data->pc98_sequencial);

      DB::commit();
      return [
        'status' => 200,
        'message' => 'Documento removido com sucesso!',
        'data' => []
      ];
    } catch(\Throwable $e){
      DB::rollBack();
      return [
          'status' => 500,
          'message' => $e->getMessage()
      ];
    }
  }

}