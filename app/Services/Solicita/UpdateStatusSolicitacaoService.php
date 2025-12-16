<?php

namespace App\Services\Solicita;

use App\Models\Configuracoes\Dbhistandamentosolicitacao;
use App\Models\Patrimonial\Compras\SolicitacaoComprasLog;
use App\Repositories\Configuracoes\DbhistandamentosolicitacaoRepository;
use App\Repositories\Patrimonial\Compras\SolicitacaoComprasLogRepository;
use App\Repositories\Patrimonial\Compras\SolicitaRepository;
use App\Support\String\StringHelper;
use Illuminate\Database\Capsule\Manager as DB;

class UpdateStatusSolicitacaoService{
    private SolicitaRepository $solicitaRepository;
    private SolicitacaoComprasLogRepository $solicitacaoComprasLogRepository;
    private DbhistandamentosolicitacaoRepository $dbHistandamentosolicitacaoRepository;

    public function __construct()
    {
        $this->solicitaRepository = new SolicitaRepository();
        $this->solicitacaoComprasLogRepository = new SolicitacaoComprasLogRepository();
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

        if(empty($data->pc10_solicitacaostatus)){
            return [
                'status' => 400,
                'message' => 'Por favor informe o status da solicitação.',
                'data' => []
            ];
        }

        $oSolicitacao = $this->solicitaRepository->find($data->pc10_numero);

        if(empty($oSolicitacao)){
            return [
                'status' => 404,
                'message' => 'Solicitação não encontrada.',
                'data' => []
            ];
        }

        DB::beginTransaction();
        try{
            $depto = $data->depto ?? $oSolicitacao->pc10_depto;
            $instit = $data->instit ?? $oSolicitacao->pc10_instit;

            $this->insertLog($data, $instit, $depto, $oSolicitacao);

            $this->insertHistorico($data, $instit, $depto, $oSolicitacao);

            $oSolicitacao = $this->solicitaRepository->update($oSolicitacao->pc10_numero, [
                'pc10_solicitacaostatus' => $data->pc10_solicitacaostatus,
            ]);
            DB::commit();
            return [
                'status'  => 200,
                'message' => 'Solicitação atualizada com sucesso!',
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

    private function insertLog($data, $instit, $depto, $oSolicitacao){
        $dataLog = [
            'pc99_usuario'                    => $data->id_usuario,
            'pc99_datahora'                   => date('Y-m-d H:i:s'),
            'pc99_solicita'                   => $oSolicitacao->pc10_numero,
            'pc99_solicitacaostatus_anterior' => $oSolicitacao->pc10_solicitacaostatus ?? null,
            'pc99_solicitacaostatus_atual'    => $data->pc10_solicitacaostatus,
            'pc99_instit'                     => $instit,
            'pc99_depto'                      => $depto,
            'pc99_justificativa'              => $data->justificativa ?? null
        ];

        $oSolicitacaoComprasLog = new SolicitacaoComprasLog($dataLog);

        $this->solicitacaoComprasLogRepository->save($oSolicitacaoComprasLog);
    }

    private function insertHistorico($data, $instit, $depto, $oSolicitacao){
        $oLastAndamento = $this->dbHistandamentosolicitacaoRepository->getLastHistorico(
            $oSolicitacao->pc10_numero,
            $depto,
            $instit
        );

        $dataHistorico = [
            'db150_documento'         => $oSolicitacao->pc10_numero,
            'db150_tipodocumento'     =>  1, //Solicitação
            'db150_descricao'         =>  $this->messageSolicitacao($data->pc10_solicitacaostatus, $oSolicitacao->pc10_numero),
            'db150_usuario'           =>  $data->id_usuario,
            'db150_data'              =>  date('Y-m-d'),
            'db150_hora'              =>  date('H:i:s'),
            // 'db150_instit'            =>  $instit,
            'db150_departamento'      =>  $depto,
            'db150_solicitacaoorigem' =>  $oSolicitacao->pc10_numero,
            'db150_ultimoandamento'   =>  $oLastAndamento->db150_sequencial ?? null,
        ];

        $oHistoricoSolicitacao = new Dbhistandamentosolicitacao($dataHistorico);

        $this->dbHistandamentosolicitacaoRepository->save($oHistoricoSolicitacao);
    }

    private function messageSolicitacao($status, $pc10_numero){
        $message = '';
        switch($status){
            case 3: //Aprovado Gestor
                $message = "Solicitação de Compras n° $pc10_numero Aprovada Pelo(a) Gestor(a).";
                break;
            case 4: // Aprovado Comissão de Análise de Viabilidade Orçamentária
                $message = "Solicitação de Compras n° $pc10_numero Aprovada Pelo(a) Responsável pelo orçamento.";
                break;
            case 8: // Aprovado Comissão de Controle de Gastos
                $message = "Solicitação de Compras n° $pc10_numero Aprovada Pela Comissão de Controle de gastos.";
                break;
            case 5: // Reprovado pelo gestor
                $message = "Solicitação de Compras n° $pc10_numero Reprovada Pelo(a) Gestor(a).";
                break;
            case 6: // Reprovada Pela Viabilidade Orçamentária
                $message = "Solicitação de Compras n° $pc10_numero Reprovada Pelo(a) Responsável pelo orçamento.";
                break;
            case 7: // Reprovada Pelo Controle de Gastos
                $message = "Solicitação de Compras n° $pc10_numero Reprovada Pela Comissão de Controle de gastos.";
                break;
        }

        return StringHelper::convertToUtf8($message);
    }

    /*
        Aprovação da Solicitação de Compras pelo gestor responsável pela secretaria/departamento. 
        Texto: ?Solicitação de Compras n° xxx Aprovada Pelo(a) Gestor(a).?.

        Aprovação da Solicitação de Compras pela equipe responsável pelo orçamento do órgão. 
        Texto: ?Solicitação de Compras n° xxx Aprovada Pelo(a) Responsável pelo orçamento.?.

        Aprovação da Solicitação de Compras pela comissão de controle de gastos. 
        Texto: ?Solicitação de Compras n° xxx Aprovada Pela Comissão de Controle de gastos.?.
        
        Reprovação da Solicitação de Compras pelo gestor responsável pela secretaria/departamento. 
        Texto: ?Solicitação de Compras n° xxx Reprovada Pelo(a) Gestor(a).?.

        Reprovação da Solicitação de Compras pela equipe responsável pelo orçamento do órgão. 
        Texto: ?Solicitação de Compras n° xxx Reprovada Pelo(a) Responsável pelo orçamento.?.

        Reprovação da Solicitação de Compras pela comissão de controle de gastos.
        Texto: ?Solicitação de Compras n° xxx Reprovada Pela Comissão de Controle de gastos.?.
    */
}
