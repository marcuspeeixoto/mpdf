<?php
namespace App\Services\Solicitem;

use App\Repositories\Patrimonial\Compras\PcMaterRepository;
use App\Repositories\Patrimonial\Compras\SolicitemRepository;
use Illuminate\Database\Capsule\Manager as DB;

class GetSolicitemByCodRegistro{
    private SolicitemRepository $solicitemRepository;
    private PcMaterRepository $pcMaterRepository;

    public function __construct()
    {
        $this->solicitemRepository = new SolicitemRepository();
        $this->pcMaterRepository = new PcMaterRepository();
    }

    public function execute(object $data){
        $oSolicitem = null;
        $oPcMater = null;
        if(!empty($data->pc11_codigo)){
            $oSolicitem = $this->solicitemRepository->getByCodRegistro($data->pc11_codigo);
        }

        if(!empty($data->pc16_codmater)){
            $oPcMater = $this->pcMaterRepository->getByCodRegistro($data->pc16_codmater);
        }

        return [
            'status'  => 200,
            'message' => 'Solicitação item realizada com sucesso',
            'data'    => [
              'oSolicitem' => $oSolicitem ? $oSolicitem->toArray() : null,
              'oPcMater'   => $oPcMater ? $oPcMater->toArray() : null
            ]
        ];
    }
}
