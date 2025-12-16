<?php

namespace App\Services\Licresp;

use App\Models\Patrimonial\Licitacao\Licresp;
use App\Repositories\Patrimonial\Licitacao\LicrespRepository;
use Illuminate\Support\Facades\DB;

class CreateLicrespService {
    private LicrespRepository $licrespRepository;

    public function __construct() {
        $this->licrespRepository = new LicrespRepository();
    }

    public function execute(object $data) {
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

        $l228_datainicio = !empty($data->l228_datainicial)? date('Y-m-d', strtotime($data->l228_datainicial)) : '';
        $l228_datafim = !empty($data->l228_datafim)? date('Y-m-d', strtotime($data->l228_datafim)) : '';

        DB::beginTransaction();
        try{

            $oLicResp = $this->licrespRepository->findByCgmAndInstitPeriodo(
                (int)$data->l228_numcgm, 
                (int)$data->l228_instit,
                $l228_datainicio,
                $l228_datafim,
                null,
                $data->l228_tipo
            );

            if(!empty($oLicResp)) {
                throw new \Exception("Responsável informado já foi inserido no periodo!");
            }

            $oData = new Licresp([
                'l228_codigo'     => $this->licrespRepository->getNextVal(),
                'l228_numcgm'     => (int)$data->l228_numcgm,
                'l228_instit'     => (int)$data->l228_instit,
                'l228_tipo'       => $data->l228_tipo,
                'l228_datainicio' => $l228_datainicio,
                'l228_datafim'    => $l228_datafim
            ]); 
            
            $this->licrespRepository->save($oData);

            DB::commit();

            return [
                'status' => 200,
                'message' => 'Responsável salvo com sucesso!',
                'data' => [
                    'licresp' => $oData->toArray()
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