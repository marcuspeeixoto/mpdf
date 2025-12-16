<?php
namespace App\Services\Solicitem;

use App\Repositories\Patrimonial\Compras\SolicitemRepository;
use Illuminate\Database\Capsule\Manager as DB;

class AprovarLiberacaoSolicitacaoService{
    private SolicitemRepository $solicitemRepository;

    public function __construct()
    {
        $this->solicitemRepository = new SolicitemRepository();
    }

    public function execute(object $data){
        if(empty($data->pc10_numero)){
            return [
                'status'  => 400,
                'message' => 'Por favor, informe a solicitação!',
                'data'    => []
            ];
        }

        DB::beginTransaction();
        try{
            $this->solicitemRepository->updateBySolicitacao($data->pc10_numero, ['pc11_liberado' => true]);
            
            DB::commit();
            return [
                'status'  => 200,
                'message' => 'Solicitação item liberado com sucesso',
                'data'    => []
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
