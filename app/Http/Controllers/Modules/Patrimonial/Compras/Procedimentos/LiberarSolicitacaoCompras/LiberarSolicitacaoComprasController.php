<?php

namespace App\Http\Controllers\Modules\Patrimonial\Compras\Procedimentos\LiberarSolicitacaoCompras;

use App\Http\Controllers\DataGridController;
use App\Services\TramitePerfil\GetTramitePerfilFiltroService;
use App\Support\String\StringHelper;
use App\Http\Controllers\Controller;
use App\Services\DbDepart\GetDbDepartByInstitService;
use App\Services\DbUsuarios\CheckAdminService;
use App\Services\PcParam\GetPcParamService;
use App\Services\Solicita\CancelarStatusSolicitacaoService;
use App\Services\Solicita\GetSolicitaByIdService;
use App\Services\Solicita\GetSolicitaListagemLiberacaoService;
use App\Services\Solicita\UpdateStatusSolicitacaoService;
use App\Services\SolicitacaoComprasLog\InsertSolicitacaoCompraLogService;
use App\Services\SolicitacaoStatus\GetSolicitacaoStatusService;
use App\Services\Solicitem\AprovarLiberacaoSolicitacaoService;
use App\Services\Solicitem\CancelarLiberacaoSolicitacaoService;
use App\Services\Solicitem\GetSolicitensBySolicitacaoService;
use App\Services\Solicitem\GetSolicitensDotacoesBySolicitacaoService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;


class LiberarSolicitacaoComprasController extends DataGridController {

    protected $getPcParamService;
    protected $checkAdminService;
    protected $getTramitePerfilFiltroService;
    protected $getSolicitacaoStatusService;
    protected $getSolicitaListagemLiberacaoService;
    protected $getSolicitensBySolicitacaoService;
    protected $getSolicitaByIdService;
    protected $updateStatusSolicitacaoService;
    protected $cancelarStatusSolicitacaoService;
    protected $getSolicitensDotacoesBySolicitacaoService;
    protected $getDbDepartByInstitService;
    protected $cancelarLiberacaoSolicitacaoService;
    protected $aprovarLiberacaoSolicitacaoService;

    public function __construct(
        GetTramitePerfilFiltroService $getTramitePerfilFiltroService,
        GetPcParamService $getPcParamService,
        CheckAdminService $checkAdminService,
        GetSolicitacaoStatusService $getSolicitacaoStatusService,
        GetSolicitaListagemLiberacaoService $getSolicitaListagemLiberacaoService,
        GetSolicitensBySolicitacaoService $getSolicitensBySolicitacaoService,
        GetSolicitaByIdService $getSolicitaByIdService,
        UpdateStatusSolicitacaoService $updateStatusSolicitacaoService,
        CancelarStatusSolicitacaoService $cancelarStatusSolicitacaoService,
        GetSolicitensDotacoesBySolicitacaoService $getSolicitensDotacoesBySolicitacaoService,
        GetDbDepartByInstitService $getDbDepartByInstitService,
        CancelarLiberacaoSolicitacaoService $cancelarLiberacaoSolicitacaoService,
        AprovarLiberacaoSolicitacaoService $aprovarLiberacaoSolicitacaoService
    )
    {
        $this->getPcParamService = new GetPcParamService();
        $this->checkAdminService = new CheckAdminService();

        $this->getTramitePerfilFiltroService = new GetTramitePerfilFiltroService();
        $this->getSolicitacaoStatusService = new GetSolicitacaoStatusService();
        $this->getSolicitaListagemLiberacaoService = new GetSolicitaListagemLiberacaoService();
        $this->getSolicitensBySolicitacaoService = new GetSolicitensBySolicitacaoService();
        $this->getSolicitaByIdService = new GetSolicitaByIdService();
        $this->updateStatusSolicitacaoService = new UpdateStatusSolicitacaoService();
        $this->cancelarStatusSolicitacaoService = new CancelarStatusSolicitacaoService(); 
        $this->getSolicitensDotacoesBySolicitacaoService = new GetSolicitensDotacoesBySolicitacaoService();
        $this->getDbDepartByInstitService = new GetDbDepartByInstitService();
        $this->cancelarLiberacaoSolicitacaoService = new CancelarLiberacaoSolicitacaoService();
        $this->aprovarLiberacaoSolicitacaoService = new AprovarLiberacaoSolicitacaoService();
    }

    public function index(Request $request){
        $redirect = request('redirect') ?? null;

        $oPcParam = (object) $this->getPcParamService->execute((object)['instit' => Session::get('DB_instit')]);
        $isAdmin = (object) $this->checkAdminService->execute((object)['id_usuario' => Session::get('DB_id_usuario')]);

        if(empty($oPcParam->pc30_aprovagestorcomissaogasto) && empty($isAdmin->data['is_admin'])){
            return view()->file(base_path('resources/legacy/compras/com1_liberarsolicitacaoerro.php'), [
                'redirect' => $redirect,
                'message' => StringHelper::convertToUtf8('Usuário: Parâmetros de Aprovação/Reprovação da Solicitação de Compras não configurados. Gentileza entrar em contato com o suporte.')
            ]);
        }

        $aPerfisAcesso = $this->getTramitePerfilFiltroService->execute((object)[
            'id_usuario' => Session::get('DB_id_usuario'),
            'instit'     => Session::get('DB_instit'),
            'isAdmin'    => !empty($isAdmin->data['is_admin'])
        ])['data']['perfis'];

        if(empty($aPerfisAcesso)){
            return view()->file(base_path('resources/legacy/compras/com1_liberarsolicitacaoerro.php'), [
                'redirect' => $redirect,
                'message' => StringHelper::convertToUtf8('Usuário: O seu usuário não possui permissões para utilizar esta rotina ou não está vinculado à uma comissão/perfil de avaliação de solicitação de compras. Gentileza solicitar ao responsável pela comissão ou entrar em contato com o suporte.')
            ]);
        }

        $departamentos = $this->getDbDepartByInstitService->execute((object)['instit'   => Session::get('DB_instit')])['data']['dbdepart'];

        return view()->file(base_path('resources/legacy/compras/com1_liberarsolicitacao.php'), [
            'redirect'      => $redirect,
            'aPerfisAcesso' => $aPerfisAcesso,
            'oPcParam'      => $oPcParam,
            'departamentos' => $departamentos,
            'coddepto'      => Session::get('DB_coddepto') ?? 1
        ]);
    }

    public function list(Request $request){
        try{
            $pc101_codigo = $request->input('pc101_codigo');
            $pc10_solicitacaostatus = $request->input('pc10_solicitacaostatus');
            $page = $request->input('page', 1);
            $perPage = $request->input('perPage', 10);
            $pc10_numero = $request->input('solicitacao');
            $dataInicial = $request->input('datainicial');
            $dataFim = $request->input('datafim');
            $resumo = $request->input('resumo');
            $departamento = $request->input('departamento');

            $aData = $this->getSolicitaListagemLiberacaoService->execute((object)[
                'pc101_codigo'           => $pc101_codigo,
                'pc10_solicitacaostatus' => $pc10_solicitacaostatus,
                'page'                   => $page,
                'perPage'                => $perPage,
                'instit'                 => Session::get('DB_instit'),
                'pc10_numero'            => $pc10_numero,
                'dataInicial'            => $dataInicial,
                'dataFim'                => $dataFim,
                'resumo'                 => $resumo,
                'departamento'           => $departamento
            ]);

            if($aData['status'] != 200){
                throw new \Exception($aData['message']);
            }

            return response()->json(['success' => true, 'message' => 'Ok', 'data' => $aData['data']['solicitacoes']]);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function listItens(Request $request){
        try {
            $pc10_numero = $request->input('pc10_numero');
            $page = $request->input('page', 1);
            $perPage = $request->input('perPage', 10);

            $aData = $this->getSolicitensBySolicitacaoService->execute((object)[
                'pc10_numero' => $pc10_numero,
                'page'        => $page,
                'perPage'     => $perPage,
            ]);

            if($aData['status'] != 200){
                throw new \Exception($aData['message']);
            }

            return response()->json(['success' => true, 'message' => 'Ok', 'data' => $aData['data']['itens']]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function listDotacoes(Request $request){
        try{
            $pc10_numero = $request->input('pc10_numero');
            $page = $request->input('page', 1);
            $perPage = $request->input('perPage', 10);

            $aData = $this->getSolicitensDotacoesBySolicitacaoService->execute((object)[
                'pc10_numero' => $pc10_numero,
                'page'        => $page,
                'perPage'     => $perPage,
            ]);

            if($aData['status'] != 200){
                throw new \Exception($aData['message']);
            }

            return response()->json(['success' => true, 'message' => 'Ok', 'data' => $aData['data']['dotacoes']]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function opcoesListagem(Request $request){
        $pc101_codigo = $request->input('pc101_codigo');

        try {
            $aSolicitacaoStatus = $this->getSolicitacaoStatusService->execute((object)['pc101_codigo' => $pc101_codigo])['data']['status'];

            if(empty($aSolicitacaoStatus)){
                throw new \Exception('Nenhum status de solicitação encontrado.');
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Opções de listagem carregadas com sucesso.'), 'data' => $aSolicitacaoStatus]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function aprovarSolicitacao(Request $request){
        $pc101_codigo = $request->input('pc101_codigo'); // perfil
        $pc10_solicitacaostatus = $request->input('pc10_solicitacaostatus'); // status selecionado
        $solicitacoes = $request->input('solicitacoes'); // array de solicitações

        try {
            if(empty($pc101_codigo)){
                throw new \Exception("Por favor, informe o perfil de aprovação.");
            }

            if(empty($pc10_solicitacaostatus)){
                throw new \Exception("Por favor, informe o status de aprovação.");
            }

            if(empty($solicitacoes) || !is_array($solicitacoes)){
                throw new \Exception("Por favor, informe as solicitações a serem aprovadas.");
            }

            if($pc101_codigo == 1 && $pc10_solicitacaostatus != 2){
                throw new \Exception("Para realizar a aprovação, o status deve ser 'Aguardando Análise do(a) Gestor(a)'.");
            } else if($pc101_codigo == 2 && $pc10_solicitacaostatus != 3){
                throw new \Exception("Para realizar a aprovação, o status deve ser 'Aguardando Análise de Viabilidade Orçamentária'.");
            } else if($pc101_codigo == 3 && $pc10_solicitacaostatus != 4){
                throw new \Exception("Para realizar a aprovação, o status deve ser 'Aguardando Análise de Controle de Gastos'.");
            }

            $status = null;
            switch ($pc10_solicitacaostatus) {
                case 2:
                    $status = 3; //Aprovado Gestor
                    break;
                case 3:
                    $status = 4; // Aprovado Comissão
                    break;
                case 4:
                    $status = 8; // Aprovado Comissão de Controle
                    break;
                default:
                    throw new \Exception("Status de solicitação inválido.");
            }

            foreach($solicitacoes as $solicitacao){
                $oResponse = $this->updateStatusSolicitacaoService->execute((object)[
                    'pc10_numero'            => $solicitacao,
                    'pc10_solicitacaostatus' => $status,
                    'id_usuario'             => Session::get('DB_id_usuario'),
                    'instit'                 => Session::get('DB_instit'),
                    'depto'                  => Session::get('DB_coddepto')
                ]);
                
                if($oResponse['status'] != 200){
                    throw new \Exception($oResponse['message']);
                }
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Solicitações aprovadas com sucesso!')]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function reprovarSolicitacao(Request $request){
        $pc101_codigo = $request->input('pc101_codigo'); // perfil
        $pc10_solicitacaostatus = $request->input('pc10_solicitacaostatus'); // status selecionado
        $solicitacoes = $request->input('solicitacoes'); // array de solicitações
        $justificativa = $request->input('justificativa');

        try{
            if(empty($pc101_codigo)){
                throw new \Exception("Por favor, informe o perfil da reprovação.");
            }

            if(empty($pc10_solicitacaostatus)){
                throw new \Exception("Por favor, informe o status da reprovação.");
            }

            if(empty($justificativa)){
                throw new \Exception("Por favor, informe a justificativa da reprovação.");
            }

            if(empty($solicitacoes) || !is_array($solicitacoes)){
                throw new \Exception("Por favor, informe as solicitações a serem reprovadas.");
            }

            if($pc101_codigo == 1 && $pc10_solicitacaostatus != 2){
                throw new \Exception("Para realizar a reprovação, o status deve ser 'Aguardando Análise do(a) Gestor(a)'.");
            } else if($pc101_codigo == 2 && $pc10_solicitacaostatus != 3){
                throw new \Exception("Para realizar a reprovação, o status deve ser 'Aguardando Análise de Viabilidade Orçamentária'.");
            } else if($pc101_codigo == 3 && $pc10_solicitacaostatus != 4){
                throw new \Exception("Para realizar a reprovação, o status deve ser 'Aguardando Análise de Controle de Gastos'.");
            }

            $status = null;
            switch ($pc10_solicitacaostatus) {
                case 2:
                    $status = 5;
                    break;
                case 3:
                    $status = 6;
                    break;
                case 4:
                    $status = 7;
                    break;
                default:
                    throw new \Exception("Status de solicitação inválido.");
            }

            foreach($solicitacoes as $solicitacao){
                $oResponse = $this->updateStatusSolicitacaoService->execute((object)[
                    'pc10_numero'            => $solicitacao,
                    'pc10_solicitacaostatus' => $status,
                    'id_usuario'             => Session::get('DB_id_usuario'),
                    'instit'                 => Session::get('DB_instit'),
                    'depto'                  => Session::get('DB_coddepto'),
                    'justificativa'          => $justificativa
                ]);

                if($oResponse['status'] != 200){
                    throw new \Exception($oResponse['message']);
                }

                if($pc101_codigo == 1){
                    $this->cancelarLiberacaoSolicitacaoService->execute((object)[
                        'pc10_numero' => $solicitacao
                    ]);
                }
            }
            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Solicitações reprovada com sucesso!')]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }

    }

    public function cancelarSolicitacao(Request $request){
        $pc101_codigo = $request->input('pc101_codigo'); // perfil
        $pc10_solicitacaostatus = $request->input('pc10_solicitacaostatus'); // status selecionado
        $solicitacoes = $request->input('solicitacoes'); // array de solicitações

        try{
            if(empty($pc101_codigo)){
                throw new \Exception("Por favor, informe o perfil de aprovação.");
            }

            if(empty($pc10_solicitacaostatus)){
                throw new \Exception("Por favor, informe o status de aprovação.");
            }

            if(empty($solicitacoes) || !is_array($solicitacoes)){
                throw new \Exception("Por favor, informe as solicitações a serem aprovadas.");
            }

            if($pc101_codigo == 1 && !in_array($pc10_solicitacaostatus, [3, 5])){
                throw new \Exception("Para realizar o cancelamento, o status deve ser 'Aguardando Análise de Viabilidade Orçamentária' ou 'Reprovada Pelo(a) Gestor(a)'.");
            } else if($pc101_codigo == 2 && !in_array($pc10_solicitacaostatus, [4, 6])){
                throw new \Exception("Para realizar o cancelamento, o status deve ser 'Aguardando Análise de Controle de Gastos' ou 'Reprovada Pela Viabilidade Orçamentária'.");
            } else if($pc101_codigo == 3 && !in_array($pc10_solicitacaostatus, [7, 8])){
                throw new \Exception("Para realizar o cancelamento, o status deve ser 'Aguardando Análise de Controle de Gastos' ou 'Aprovada'.");
            }

            foreach($solicitacoes as $value){
                $solicitacao = $value['solicitacao'];
                $status = $value['status'];

                $oResponse = $this->cancelarStatusSolicitacaoService->execute((object)[
                    'pc10_numero'            => $solicitacao,
                    'id_usuario'             => Session::get('DB_id_usuario'),
                    'instit'                 => Session::get('DB_instit'),
                    'depto'                  => Session::get('DB_coddepto'),
                    'pc101_codigo'           => $pc101_codigo,
                    'pc10_solicitacaostatus' => $status
                ]);

                if($oResponse['status'] != 200){
                    throw new \Exception($oResponse['message']);
                }

                
                if($pc101_codigo == 1 && $status == 5){
                    $this->aprovarLiberacaoSolicitacaoService->execute((object)[
                        'pc10_numero' => $solicitacao
                    ]);
                }

            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Solicitações cancelada com sucesso!')]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function detalhesSolicitacao(Request $request){
        $pc10_numero = $request->input('pc10_numero');

        return redirect()->away(url()->to('/') . '/w/1/com3_conssolicitacao002.php?pc10_numero='.$pc10_numero.'&hideAncora=true');
    }
}