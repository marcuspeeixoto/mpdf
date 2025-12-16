<?php

namespace App\Services\Financeiro\Contabilidade;

use App\Repositories\Financeiro\Contabilidade\ConveniosDocumentosRepository;
use Illuminate\Database\Capsule\Manager as DB;

class GetDocumentosByConvenios {
  private ConveniosDocumentosRepository $conveniosDocumentosRepository;

  public function __construct()
  {
    $this->conveniosDocumentosRepository = new ConveniosDocumentosRepository();
  }

  public function execute(object $data){
    $aData = $this->conveniosDocumentosRepository->getAllByFilters($data->si06_sequencial);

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