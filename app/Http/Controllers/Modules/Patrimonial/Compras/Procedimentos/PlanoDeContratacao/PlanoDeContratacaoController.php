<?php

namespace App\Http\Controllers\Modules\Patrimonial\Compras\Procedimentos\PlanoDeContratacao;

use App\Http\Controllers\DataGridController;
use App\Models\Patrimonial\Compras\PcPlanoContratacao;
use App\Services\DbConfig\GetUnidadeCompradoraService;
use App\Services\PcPlanoContratacao\CreatePlanoContratacaoService;
use App\Services\PcPlanoContratacao\DeletePlanoContratacaoService;
use App\Services\PcPlanoContratacao\GetArquivosPontratacaoService;
use App\Services\PcPlanoContratacao\GetGraficoPlanoContratacaoService;
use App\Services\PcPlanoContratacao\GetPcPlanoContratacaoService;
use App\Services\PcPlanoContratacao\GetValoresPlanoContratacaoService;
use App\Services\PcPlanoContratacao\PublishPlanoContratacaoService;
use App\Services\PcPlanoContratacao\UnpublishPlanoContratacaoService;
use App\Support\String\StringHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;

class PlanoDeContratacaoController extends DataGridController {

    private GetUnidadeCompradoraService $getUnidadeCompradoraService;
    private GetPcPlanoContratacaoService $getPcPlanoContratacaoService;
    private CreatePlanoContratacaoService $createPlanoContratacaoService;
    private DeletePlanoContratacaoService $deletePlanoContratacaoService;
    private PublishPlanoContratacaoService $publishPlanoContratacaoService;
    private UnpublishPlanoContratacaoService $unpublishPlanoContratacaoService;
    private GetGraficoPlanoContratacaoService $getGraficoPlanoContratacaoService;
    private GetValoresPlanoContratacaoService $getValoresPlanoContratacaoService;
    private GetArquivosPontratacaoService $getArquivosPontratacaoService;

    private $columns = [];

    public function __construct()
    {
        $this->getUnidadeCompradoraService = new GetUnidadeCompradoraService();
        $this->getPcPlanoContratacaoService = new GetPcPlanoContratacaoService();
        $this->createPlanoContratacaoService = new CreatePlanoContratacaoService();
        $this->deletePlanoContratacaoService = new DeletePlanoContratacaoService();
        $this->publishPlanoContratacaoService = new PublishPlanoContratacaoService();
        $this->unpublishPlanoContratacaoService = new UnpublishPlanoContratacaoService();
        $this->getGraficoPlanoContratacaoService = new GetGraficoPlanoContratacaoService();
        $this->getValoresPlanoContratacaoService = new GetValoresPlanoContratacaoService();
        $this->getArquivosPontratacaoService = new GetArquivosPontratacaoService();

        $this->columns = [
            ['label' => ['name' => 'Cod. Sequencial',                                   'width' => '50px',  'align' => 'center'],   'name' => 'mpc01_codigo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Ano'),                  'width' => '60px', 'align' => 'left'],     'name' => 'mpc01_ano'],
            ['label' => ['name' => StringHelper::convertToUtf8('Unidade Compradora'),   'width' => '150px', 'align' => 'left'],     'name' => 'nomeinst'],
            ['label' => ['name' => StringHelper::convertToUtf8('ID PNPC'),              'width' => '120px', 'align' => 'left'],     'name' => '(CASE WHEN mpc01_sequencial IS NOT NULL THEN CONCAT(cgc, \'-0-\', LPAD(mpc01_sequencial, 5, \'0\'), \'/\',mpc01_ano) ELSE \'\' END) as mpc01_sequencial'],
            ['label' => ['name' => StringHelper::convertToUtf8('Status'),               'width' => '85px', 'align' => 'left'],     'name' => 'mpc01_is_send_pncp'],
            ['label' => ['name' => StringHelper::convertToUtf8('Data Publicação'),      'width' => '80px', 'align' => 'left'],     'name' => 'mpc01_data'],
            ['label' => ['name' => StringHelper::convertToUtf8('Ações'),                'width' => '90px',  'align' => 'center', 'action' => ['edit' => true, 'delete' => true, 'list' => false]], 'ignore' => true]
        ];
    }

    public function index(Request $request){
        $redirect = redirect('redirect') ?? null;
        $anos = $this->getAnos();
        $idUsuario = Session::get('DB_id_usuario');
        $instit = Session::get('DB_instit');

        $unidadeCompradoras = $this->getUnidadeCompradoraService->execute((object)[
            'id_usuario' => $idUsuario
        ]);

        $basePath = url()->to('/');

        return view()->file(base_path('resources/legacy/compras/com_planodecontratacao001.php'), [
            'redirect' => $redirect,
            'anos' => $anos,
            'anoAtual' => Session::get('DB_anousu') ?? date('Y'),
            'unidadeCompradoras' => $unidadeCompradoras['data']['dbdepart'] ?? [],
            'instit' => $instit,
            'columns' => $this->columns,
            'basePath' => $basePath
        ]);
    }

    private function getAnos($loadmore = 5){
        $anoInicio = 2020;
        $anoAtual = date('Y');
        $anos = [];
        for($ano = $anoInicio; $ano <= ($anoAtual + $loadmore); $ano++){
            $anos[$ano] = $ano;
        }

        return $anos;
    }

    public function get(Request $request){
        try{
            $mpc01_codigo = $request->query('mpc01_codigo', null);
            if(empty($mpc01_codigo)){
                throw new \Exception("Código do plano de contratação é obrigatório");
            }

            $planoContratacao = (object)$this->getPcPlanoContratacaoService->execute((object)[
                'mpc01_codigo' => $mpc01_codigo
            ]);

            if($planoContratacao->status != 200){
                throw new \Exception($planoContratacao->message);
            }

            return response()->json(['success' => true, 'data' => $planoContratacao->data['planoContratacao']], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function store(Request $request){
        try{
            $data = $request->all();

            $data['mpc01_usuario'] = Session::get('DB_id_usuario');

            $planoContratacao = (object)$this->createPlanoContratacaoService->execute((object)$data);

            if($planoContratacao->status != 200){
                throw new \Exception($planoContratacao->message);
            }

            return response()->json(['success' => true, 'data' => $planoContratacao->data['planoContratacao']], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function destroy(Request $request){
        try{
            $mpc01_codigo = $request->input('mpc01_codigo', null);
            if(empty($mpc01_codigo)){
                throw new \Exception("Código do plano de contratação é obrigatório");
            }

            $result = (object)$this->deletePlanoContratacaoService->execute((object)[
                'mpc01_codigo' => $mpc01_codigo
            ]);

            if($result->status != 200){
                throw new \Exception($result->message);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Plano de contratação excluído com sucesso.')], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function getPlanoContratacao(PcPlanoContratacao $model, Request $request){
        DB::statement("SET NAMES 'UTF8'");

        $query = $model->newQuery();

        $columnsNames = $this->columns($request, $query, $this->columns);
        $this->includeColumns($columnsNames, $query);

        $query->join(
            'db_config',
            'compras.pcplanocontratacao.mpc01_uncompradora',
            '=',
            'db_config.codigo'
        );

        if(empty($request->query('order'))){
            $request->merge([
                'order' => 'mpc01_codigo',
                'dir' => 'asc'
            ]);
        }

        // $query->where(
        //     'mpc01_uncompradora',
        //     '=',
        //     $request->query('mpc01_uncompradora', Session::get('DB_instit'))
        // );

        // $query->where(
        //     'mpc01_ano',
        //     '=',
        //     $request->query('mpc01_ano', (Session::get('DB_anousu') ?? date('Y')))
        // );

        $this->order($request, $query);

        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());

        $this->filter($query, $request, $this->columns);

        $collection = $query->paginate($show, ['*'], 'page', $page);

        $collection->getCollection()->transform(function($item){
            $item->mpc01_is_send_pncp = ($item->mpc01_is_send_pncp == 1 ? 'Enviado' : StringHelper::convertToUtf8('Não Enviado'));
            $item->mpc01_sequencial = $item->mpc01_sequencial ?? '';
            $item->mpc01_data = (!empty($item->mpc01_data) ? date('d/m/Y', strtotime($item->mpc01_data)) : '');
            return $item;
        });

        return $this->newCollection($collection, $this->columns);
    }

    public function publish(Request $request){
        try{
            $mpc01_codigo = $request->input('mpc01_codigo', null);
            if(empty($mpc01_codigo)){
                throw new \Exception("Código do plano de contratação é obrigatório");
            }

            $result = (object)$this->publishPlanoContratacaoService->execute((object)[
                'mpc01_codigo' => $mpc01_codigo,
                'anousu'       => Session::get('DB_anousu') ?? date('Y'),
                'instit'       => Session::get('DB_instit'),
                'id_usuario'   => Session::get('DB_id_usuario'),
                'datausu'      => date('Y-m-d', (Session::get('DB_datausu') ?? time()))
            ]);

            if($result->status != 200){
                throw new \Exception($result->message);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Plano de contratação publicado com sucesso.')], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function unpublish(Request $request){
        try{
            $mpc01_codigo = $request->input('mpc01_codigo', null);
            if(empty($mpc01_codigo)){
                throw new \Exception("Código do plano de contratação é obrigatório");
            }

            $justificativa = $request->input('justificativa', null);
            if(empty($justificativa)){
                throw new \Exception("Justificativa é obrigatória");
            }

            $result = (object)$this->unpublishPlanoContratacaoService->execute((object)[
                'mpc01_codigo' => $mpc01_codigo,
                'justificativa'=> $justificativa,
                'anousu'       => Session::get('DB_anousu') ?? date('Y'),
                'instit'       => Session::get('DB_instit'),
                'id_usuario'   => Session::get('DB_id_usuario'),
                'datausu'      => date('Y-m-d', (Session::get('DB_datausu') ?? time()))
            ]);

            if($result->status != 200){
                throw new \Exception($result->message);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Publicação do plano de contratação excluida com sucesso.')], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function getGraficos(Request $request, $mpc01_codigo){
        try{
            $planoContratacaoGrafico = (object)$this->getGraficoPlanoContratacaoService->execute((object)[
                'mpc01_codigo' => $mpc01_codigo
            ]);

            if($planoContratacaoGrafico->status != 200){
                throw new \Exception($planoContratacaoGrafico->message);
            }

            return response()->json(['success' => true, 'data' => $planoContratacaoGrafico->data['dadosGrafico']], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function getValores(Request $request, $mpc01_codigo){
        try{

            $valoresPlanoContratacao = (object)$this->getValoresPlanoContratacaoService->execute((object)[
                'mpc01_codigo' => $mpc01_codigo
            ]);

            if($valoresPlanoContratacao->status != 200){
                throw new \Exception($valoresPlanoContratacao->message);
            }

            return response()->json(['success' => true, 'data' => $valoresPlanoContratacao->data['dadosValores']], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function downloadItens(Request $request, $mpc01_codigo){
        try{
            $planoContratacao = (object)$this->getArquivosPontratacaoService->execute((object)[
                'mpc01_codigo' => $mpc01_codigo
            ]);

            if($planoContratacao->status != 200){
                throw new \Exception($planoContratacao->message);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'arquivo' => StringHelper::convertToUtf8($planoContratacao->data['arquivo']),
                    'name' => $planoContratacao->data['name']
                ]
            ], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

}
