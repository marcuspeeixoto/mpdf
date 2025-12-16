<?php
namespace App\Services\Solicitem;

use App\Repositories\Patrimonial\Compras\PcMaterRepository;
use App\Repositories\Patrimonial\Compras\SolicitemRepository;
use Illuminate\Database\Capsule\Manager as DB;

class GetSolicitensDotacoesBySolicitacaoService{
    private SolicitemRepository $solicitemRepository;

    public function __construct()
    {
        $this->solicitemRepository = new SolicitemRepository();
    }

    public function execute(object $data){
        if(empty($data->pc10_numero)){
            return [
                'status'  => 400,
                'message' => 'Parâmetros inválidos. Número da solicitação não informado.',
                'data'    => [
                    'dotacoes' => []
                ]
            ];
        }

        $aData = $this->solicitemRepository->getDotacoesBySolicitacao(
            $data->pc10_numero,
            ($data->page - 1) * $data->perPage,
            $data->perPage
        );

        return [
            'status'  => 200,
            'message' => 'Dotações carregadas com sucesso!',
            'data'    => [
              'dotacoes' => $aData ?? []
            ]
        ];
    }
}
