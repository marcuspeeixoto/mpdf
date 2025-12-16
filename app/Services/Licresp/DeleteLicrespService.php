<?php

namespace App\Services\Licresp;

use App\Repositories\Patrimonial\Licitacao\LiclicitarespRepository;
use App\Repositories\Patrimonial\Licitacao\LicrespRepository;
use Illuminate\Support\Facades\DB;

class DeleteLicrespService {
    private LicrespRepository $licrespRepository;
    private LiclicitarespRepository $liclicitarespRepository;

    public function __construct() {
        $this->licrespRepository = new LicrespRepository();
        $this->liclicitarespRepository = new LiclicitarespRepository();
    }

    public function execute(object $data) {
        if(empty($data->l228_codigo)) {
            return [
                'status' => 400,
                'message' => 'Por favor, informe o responsável!',
                'data' => []
            ];
        }

        $oLicResp = $this->licrespRepository->find($data->l228_codigo);
        if(empty($oLicResp)) {
            return [
                'status' => 400,
                'message' => 'Responsável não encontrado!',
                'data' => []
            ];
        }

        $oValidateExistsVinculo = $this->liclicitarespRepository->checkVinculoLiclicita($oLicResp->l228_numcgm);

        if($oValidateExistsVinculo){
            return [
                'status' => 400,
                'message' => 'Responsável vinculado a licitação, não é possível a exclusão!',
                'data' => []
            ];
        }

        DB::beginTransaction();
        try{
            $this->licrespRepository->delete($oLicResp);
            DB::commit();

            return [
                'status' => 200,
                'message' => 'Responsável excluído com sucesso!',
                'data' => []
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