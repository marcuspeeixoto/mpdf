<?php
namespace App\Services\Solicitem;

use App\Repositories\Patrimonial\Compras\SolicitaRepository;
use App\Repositories\Patrimonial\Compras\SolicitemRepository;
use Illuminate\Database\Capsule\Manager as DB;

class CancelarLiberacaoSolicitacaoService{
    private SolicitemRepository $solicitemRepository;
    private SolicitaRepository $solicitaRepository;

    public function __construct()
    {
        $this->solicitaRepository = new SolicitaRepository();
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
            if($this->solicitaRepository->isSolicitacaoTipoNormal($data->pc10_numero)){
                $this->solicitemRepository->updateBySolicitacao($data->pc10_numero, ['pc11_liberado' => false]);
            }
            
            DB::commit();
            return [
                'status'  => 200,
                'message' => 'Solicitação item cancelado com sucesso',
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
