<?php

namespace App\Services\TramitePerfil;

use App\Repositories\Patrimonial\Compras\TramiteCgmRepository;
use App\Repositories\Patrimonial\Compras\TramitePerfilRepository;
use Illuminate\Support\Facades\DB;

class DeleteTramitePerfilService{

    private TramitePerfilRepository $tramitePerfilRepository;
    private TramiteCgmRepository $tramiteCgmRepository;

    public function __construct(){
        $this->tramitePerfilRepository = new TramitePerfilRepository();
        $this->tramiteCgmRepository = new TramiteCgmRepository();
    }

    public function execute(object $data){
        if(empty($data->l102_codigo)){
            return [
                'status' => 400,
                'message' => 'Por favor, informe o identificador do perfil!',
                'data' => []
            ];
        }
       
        DB::beginTransaction();
        try{
            $oTramitePerfil = $this->tramitePerfilRepository->find($data->l102_codigo);
            
            if(empty($oTramitePerfil)){
                throw new \Exception("Perfil não encontrado!");
            }

            if($this->tramiteCgmRepository->checkCgmByTramitePerfil($oTramitePerfil->l102_codigo)){
                throw new \Exception("Não é possível excluir um perfil que possua usuários vinculados");
            }

            $this->tramitePerfilRepository->delete($oTramitePerfil);

            DB::commit();

            return [
                'status' => 200,
                'message' => 'Perfil removido com sucesso!',
                'data' => []
            ];
        } catch(\Exception $e){
            DB::rollBack();
            return [
                'status' => 500,
                'message' => $e->getMessage(),
                'data' => []
            ];
        }
    }
}
