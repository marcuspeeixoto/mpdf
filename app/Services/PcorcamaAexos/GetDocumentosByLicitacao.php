<?php

namespace App\Services\PcorcamaAexos;

use App\Repositories\Patrimonial\Licitacao\PcorcamanexosRepository;

class GetDocumentosByLicitacao {
  private PcorcamanexosRepository $pcorcamanexosRepository;

  public function __construct()
  {
    $this->pcorcamanexosRepository = new PcorcamanexosRepository();
  }

  public function execute(object $data){
    if(empty($data->l20_codigo)){
      return [
        'status' => 200,
        'message' => 'Sucesso',
        'data' => [
            'total' => 0,
            'documentos' => []
        ]
      ];
    }
    
    $aData = $this->pcorcamanexosRepository->getAllByFilters($data->l20_codigo);

    return [
      'status' => 200,
      'message' => 'Sucesso',
      'data' => [
          'total' => $aData['total'],
          'documentos' => $aData['data']
      ]
    ];
  }

}