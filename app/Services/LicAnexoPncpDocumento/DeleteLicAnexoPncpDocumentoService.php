<?php

namespace App\Services\LicAnexoPncpDocumento;

use App\Repositories\Patrimonial\Licitacao\LicAnexoPncpDocumentoRepository;
use App\Repositories\Patrimonial\Licitacao\LicAnexoPncpRepository;
use Illuminate\Support\Facades\DB;

class DeleteLicAnexoPncpDocumentoService {

    private LicAnexoPncpDocumentoRepository $licAnexoPncpDocumentoRepository;
    private LicAnexoPncpRepository $licAnexoPncpRepository;

    public function __construct() {
        $this->licAnexoPncpDocumentoRepository = new LicAnexoPncpDocumentoRepository();
        $this->licAnexoPncpRepository = new LicAnexoPncpRepository();
    }

    public function execute(object $data) {

        if (empty($data->l216_sequencial)) {
            return [
                'status' => 500,
                'message' => 'Dados obrigatórios não informados.'
            ];
        }
        
        $oAnexo = $this->licAnexoPncpDocumentoRepository->find($data->l216_sequencial);
        if(empty($oAnexo)){
            return [
                'status' => 400,
                'message' => 'Nenhum anexo encontrado.'
            ];
        }

        $oLicAnexo = $this->licAnexoPncpRepository->find($oAnexo->l216_licanexospncp);
        if(empty($oLicAnexo)){
            return [
                    'status' => 400,
                    'message' => 'Nenhum anexo encontrado.'
                ];
        }
    
        DB::beginTransaction();
        try{
            $this->licAnexoPncpDocumentoRepository->delete($oAnexo);
            $this->licAnexoPncpRepository->delete($oLicAnexo);
        
            DB::commit();
            return [
                'status' => 200,
                'message' => 'Anexo removido com sucesso.',
            ];
        } catch(\Exception $e){
            DB::rollBack();
            return [
                'status' => 500,
                'message' => 'Erro ao remover o anexo: ' . $e->getMessage()
            ];
        }

    }
}
