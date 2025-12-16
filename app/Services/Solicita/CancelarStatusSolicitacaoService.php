<?php

namespace App\Services\Solicita;

use App\Models\Patrimonial\Compras\SolicitacaoComprasLog;
use App\Repositories\Configuracoes\DbhistandamentosolicitacaoRepository;
use App\Repositories\Patrimonial\Compras\PcprocitemRepository;
use App\Repositories\Patrimonial\Compras\SolicitacaoComprasLogRepository;
use App\Repositories\Patrimonial\Compras\SolicitaRepository;
use Illuminate\Database\Capsule\Manager as DB;

class CancelarStatusSolicitacaoService{
    private SolicitaRepository $solicitaRepository;
    private SolicitacaoComprasLogRepository $solicitacaoComprasLogRepository;
    private PcprocitemRepository $pcprocitemRepository;
    private DbhistandamentosolicitacaoRepository $dbHistandamentosolicitacaoRepository;

    public function __construct()
    {
        $this->solicitaRepository = new SolicitaRepository();
        $this->solicitacaoComprasLogRepository = new SolicitacaoComprasLogRepository();
        $this->pcprocitemRepository = new PcprocitemRepository();
        $this->dbHistandamentosolicitacaoRepository = new DbhistandamentosolicitacaoRepository();
    }

    public function execute(object $data){
        if(empty($data->pc10_numero)){
            return [
                'status' => 400,
                'message' => 'Por favor informe o identificador da solicitação.',
                'data' => []
            ];
        }

        $oSolicitacao = $this->solicitaRepository->findByCancelar($data->pc10_numero);

        if(empty($oSolicitacao)){
            return [
                'status' => 404,
                'message' => 'Solicitação não encontrada.',
                'data' => []
            ];
        }

        if(
            ($data->pc101_codigo == 1 && !in_array($oSolicitacao->pc10_solicitacaostatus, [3, 5]))
            || ($data->pc101_codigo == 2 && !in_array($oSolicitacao->pc10_solicitacaostatus, [4, 6]))
            || ($data->pc101_codigo == 3 && !in_array($oSolicitacao->pc10_solicitacaostatus, [7, 8]))
        ){
            return [
                'status'  => 400,
                'message' => "A solicitação de compras ". $oSolicitacao->pc10_numero ." está '". $oSolicitacao->pc98_desc ."', portanto não pode ser cancelada.",
                'data'    => []
            ];
        }

        if($data->pc101_codigo == 3){
            $hasProcessoCompra = $this->pcprocitemRepository->checkProcessoCompraVinculado($oSolicitacao->pc10_numero);
            if($hasProcessoCompra){
                return [
                    'status'  => 400,
                    'message' => "A solicitação de compras ". $oSolicitacao->pc10_numero ." não pode ser cancelada pois existem processos de compras vinculados.",
                    'data'    => []
                ];
            }
        }

        DB::beginTransaction();
        try{
            if($data->pc101_codigo == 1 && in_array($data->pc10_solicitacaostatus, [3,5])){
                $status = 2;
            } elseif($data->pc101_codigo == 2 && in_array($data->pc10_solicitacaostatus, [4,6])){
                $status = 3;
            } elseif($data->pc101_codigo == 3 && in_array($data->pc10_solicitacaostatus, [7,8])){
                $status = 4;
            }

            $depto = $data->depto ?? $oSolicitacao->pc10_depto;
            $instit = $data->instit ?? $oSolicitacao->pc10_instit;

            $dataLog = [
                'pc99_usuario'                    => $data->id_usuario,
                'pc99_datahora'                   => date('Y-m-d H:i:s'),
                'pc99_solicita'                   => $oSolicitacao->pc10_numero,
                'pc99_solicitacaostatus_anterior' => $data->pc10_solicitacaostatus,
                'pc99_solicitacaostatus_atual'    => $status,
                'pc99_instit'                     => $instit,
                'pc99_depto'                      => $depto,
            ];

            $oSolicitacaoComprasLog = new SolicitacaoComprasLog($dataLog);

            $this->solicitacaoComprasLogRepository->save($oSolicitacaoComprasLog);

             $oLastAndamento = $this->dbHistandamentosolicitacaoRepository->getLastHistorico(
                $oSolicitacao->pc10_numero,
                $depto
            );
            if(!empty($oLastAndamento)){
                $this->dbHistandamentosolicitacaoRepository->delete($oLastAndamento);
            }

            $oSolicitacao = $this->solicitaRepository->update($oSolicitacao->pc10_numero, [
                'pc10_solicitacaostatus' => $status,
            ]);

            DB::commit();
            return [
                'status'  => 200,
                'message' => 'Solicitação cancelada com sucesso!',
                'data'    => [
                    'solicitacao' => $oSolicitacao
                ]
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
