<?php

namespace App\Services\AdesaoRegPrecos;

use App\Models\Sicom\ItensRegPreco;
use App\Repositories\Sicom\ItensRegPrecoRepository;
use Illuminate\Database\Capsule\Manager as DB;

class DeleteItensAdesaoRegistroPrecos {
  private ItensRegPrecoRepository $itensRegPrecoRepository;

  public function __construct()
  {
    $this->itensRegPrecoRepository = new ItensRegPrecoRepository();
  }

  public function execute(object $data){
    if(empty($data->itens)){
      return [
        'status' => 500,
        'message' => 'Por favor informe os itens do registro de preço',
        'data' => []
      ];
    }

    DB::beginTransaction();
    try{
      foreach($data->itens as $item){
        $this->itensRegPrecoRepository->delete($item->si07_sequencial);
      }
      
      DB::commit();
      return [
        'status' => 200,
        'message' => 'Item(s) removido(s) com sucesso!',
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