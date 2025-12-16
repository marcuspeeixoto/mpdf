<?php

namespace App\Services\Licresp;

use App\Repositories\Patrimonial\Licitacao\LicrespRepository;
use Illuminate\Support\Facades\DB;

class UpdateLicrespService {
    private LicrespRepository $licrespRepository;

    public function __construct() {
        $this->licrespRepository = new LicrespRepository();
    }

    public function execute(object $data) {
        if(empty($data->l228_codigo)) {
            return [
                'status' => 400,
                'message' => 'Por favor, informe o identificador do responsável!',
                'data' => []
            ];
        }

        if(empty($data->l228_numcgm)) {
            return [
                'status' => 400,
                'message' => 'Por favor, informe o numero do cgm!',
                'data' => []
            ];
        }

        if(empty($data->l228_tipo)) {
            return [
                'status' => 400,
                'message' => 'Por favor, informe o tipo!',
                'data' => []
            ];
        }

        if(empty($data->l228_datainicial)) {
            return [
                'status' => 400,
                'message' => 'Por favor, informe a data de inicio!',
                'data' => []
            ];
        }

        if(empty($data->l228_datafim)) {
            return [
                'status' => 400,
                'message' => 'Por favor, informe a data de fim!',
                'data' => []
            ];
        }

        $oLicResp = $this->licrespRepository->find((int)$data->l228_codigo);
        if(empty($oLicResp)) {
            return [
                'status' => 400,
                'message' => 'Responsável informado não foi encontrado!',
                'data' => []
            ];
        }

        $l228_datainicio = !empty($data->l228_datainicial)? date('Y-m-d', strtotime($data->l228_datainicial)) : '';
        $l228_datafim = !empty($data->l228_datafim)? date('Y-m-d', strtotime($data->l228_datafim)) : '';

        DB::beginTransaction();
        try{
            
            $oLicRespCheckPeriodo = $this->licrespRepository->findByCgmAndInstitPeriodo(
                (int)$data->l228_numcgm, 
                (int)$data->l228_instit,
                $l228_datainicio,
                $l228_datafim,
                $oLicResp->l228_codigo,
                $data->l228_tipo
            );

            if(!empty($oLicRespCheckPeriodo)) {
                throw new \Exception("Responsável informado já foi inserido no periodo!");
            }

            $oLicResp = $this->licrespRepository->update($data->l228_codigo, [
                'l228_numcgm'     => $data->l228_numcgm,
                'l228_tipo'       => $data->l228_tipo,
                'l228_datainicio' => $l228_datainicio,
                'l228_datafim'    => $l228_datafim
            ]);

            DB::commit();

            return [
                'status' => 200,
                'message' => 'Responsável salvo com sucesso!',
                'data' => [
                    'licresp' => $oLicResp->toArray()
                ]
            ];
        } catch(\Exception $e) {
            DB::rollBack();
            return [
                'status' => 500,
                'message' => $e->getMessage(),
                'data' => []
            ];
        }
    }
}