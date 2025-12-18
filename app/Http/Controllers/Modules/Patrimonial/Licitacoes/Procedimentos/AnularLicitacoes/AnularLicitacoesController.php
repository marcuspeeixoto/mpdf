<?php

namespace App\Http\Controllers\Modules\Patrimonial\Licitacoes\Procedimentos\AnularLicitacoes;

use App\Http\Controllers\DataGridController;
use App\Models\Patrimonial\Licitacao\LicSituacao;
use App\Services\LicAnexoPncpDocumento\DeleteLicAnexoPncpDocumentoService;
use App\Services\LicAnexoPncpDocumento\DownloadLicAnexoPncpDocumentoService;
use App\Services\LicAnexoPncpDocumento\GetLicanexopncpdocumentoService;
use App\Services\LicAnexoPncpDocumento\InsertLicanexopncpdocumentoService;
use App\Services\LicLicita\UpdateSituacaoLicLicitaService;
use App\Services\LicLicitaSituacao\DeleteSituacaoService;
use App\Services\LicLicitaSituacao\GetLastSituacaoService;
use App\Services\LicLicitaSituacao\GetLicLicitaSituacaoService;
use App\Services\LicLicitaSituacao\InsertLicLicitaSituacaoService;
use App\Services\LicLicitaSituacao\UpdateLicLicitaSituacaoService;
use App\Services\TipoAnexo\GetTipoAnexoByTermo;
use App\Support\String\StringHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;

class AnularLicitacoesController extends DataGridController {

    private GetTipoAnexoByTermo $getTipoAnexoByTermo;
    private UpdateSituacaoLicLicitaService $updateSituacaoLicLicitaService;
    private InsertLicLicitaSituacaoService $insertLicLicitaSituacaoService;
    private GetLicLicitaSituacaoService $getLicLicitaSituacaoService;
    private UpdateLicLicitaSituacaoService $updateLicLicitaSituacaoService;
    private GetLastSituacaoService $getLastSituacaoService;
    private InsertLicanexopncpdocumentoService $insertLicanexopncpdocumentoService;
    private GetLicanexopncpdocumentoService $getLicanexopncpdocumentoService;
    private DownloadLicAnexoPncpDocumentoService $downloadLicAnexoPncpDocumentoService;
    private DeleteLicAnexoPncpDocumentoService $deleteLicAnexoPncpDocumentoService;
    private DeleteSituacaoService $deleteSituacaoService;

    private $columns = [];
    private $columnsLicitacao = [];

    public function __construct()
    {
        $this->columns = [
            ['label' => ['name' => StringHelper::convertToUtf8('Cod. Anuulação'),   'width' => '110px',  'align' => 'center'],   'name' => 'l11_sequencial'],
            ['label' => ['name' => StringHelper::convertToUtf8('Cod. Licitação'),   'width' => '110px', 'align' => 'left'],     'name' => 'l11_liclicita'],
            ['label' => ['name' => StringHelper::convertToUtf8('Processo'),         'width' => '100px', 'align' => 'center'],   'name' => 'l20_edital'],
            ['label' => ['name' => StringHelper::convertToUtf8('Exercício'),        'width' => '100px', 'align' => 'center'],   'name' => 'l20_anousu'],
            ['label' => ['name' => StringHelper::convertToUtf8('Modalidade'),       'width' => '180px', 'align' => 'left'],     'name' => 'l03_descr'],
            ['label' => ['name' => StringHelper::convertToUtf8('Numeração'),        'width' => '100px', 'align' => 'center'],   'name' => 'l20_numero'],
            ['label' => ['name' => StringHelper::convertToUtf8('Objeto'),           'width' => '280px', 'align' => 'left'],     'name' => 'l20_objeto'],
            ['label' => ['name' => StringHelper::convertToUtf8('Situação'),         'width' => '150px',  'align' => 'left'],     'name' => 'l08_descr'],
            ['label' => ['name' => StringHelper::convertToUtf8('Data'),             'width' => '100px',  'align' => 'left'],     'name' => 'l11_data'],
            ['label' => ['name' => StringHelper::convertToUtf8('Ações'),            'width' => '110px',  'align' => 'center', 'action' => ['edit' => false, 'delete' => true, 'list' => false]], 'ignore' => true]
        ];

        $this->columnsLicitacao = [
            ['label' => ['name' => StringHelper::convertToUtf8('Código'),           'id' => 'codigo',       'width' => '6%',  'align' => 'center'],     'name' => 'l20_codigo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Processo'),         'id' => 'processo',     'width' => '7%',  'align' => 'center'],     'name' => 'l20_edital'],
            ['label' => ['name' => StringHelper::convertToUtf8('Exercício'),        'id' => 'exercicio',    'width' => '7%',  'align' => 'center'],     'name' => 'l20_anousu'],
            ['label' => ['name' => StringHelper::convertToUtf8('Modalidade'),       'id' => 'modalidade',   'width' => '16%', 'align' => 'left'],       'name' => 'l03_descr'],
            ['label' => ['name' => StringHelper::convertToUtf8('Numeração'),        'id' => 'numeracao',    'width' => '7%',  'align' => 'center'],     'name' => 'l20_numero'],
            ['label' => ['name' => StringHelper::convertToUtf8('Edital'),           'id' => 'edital',       'width' => '7%',  'align' => 'center'],     'name' => 'l20_nroedital'],
            ['label' => ['name' => StringHelper::convertToUtf8('Objeto'),           'id' => 'objeto',       'width' => '50%', 'align' => 'left'],       'name' => 'l20_objeto'],
        ];

        $this->updateSituacaoLicLicitaService = new UpdateSituacaoLicLicitaService();
        $this->insertLicLicitaSituacaoService = new InsertLicLicitaSituacaoService();
        $this->getLicLicitaSituacaoService = new GetLicLicitaSituacaoService();
        $this->updateLicLicitaSituacaoService = new UpdateLicLicitaSituacaoService();
        $this->getLastSituacaoService = new GetLastSituacaoService();
        $this->getTipoAnexoByTermo = new GetTipoAnexoByTermo();
        $this->insertLicanexopncpdocumentoService = new InsertLicanexopncpdocumentoService();
        $this->getLicanexopncpdocumentoService = new GetLicanexopncpdocumentoService();
        $this->downloadLicAnexoPncpDocumentoService = new DownloadLicAnexoPncpDocumentoService();
        $this->deleteLicAnexoPncpDocumentoService = new DeleteLicAnexoPncpDocumentoService();
        $this->deleteSituacaoService = new DeleteSituacaoService();
    }

    public function index(Request $request){
        $redirect = redirect('redirect') ?? null;
        $instit = Session::get('DB_instit');

        $tipoAnexos = $this->getTipoAnexoByTermo->execute((object) ['term' => StringHelper::convertToUtf8('Termo de Anulação')]);

        return view()->file(base_path('resources/legacy/licitacao/lic_anularlicitacoes001.php'), [
            'redirect'         => $redirect,
            'anoAtual'         => Session::get('DB_anousu') ?? date('Y'),
            'instit'           => $instit,
            'columns'          => $this->columns,
            'columnsLicitacao' => $this->columnsLicitacao,
            'basePath'         => url()->to('/'),
            'tipoAnexos'       => $tipoAnexos['data']['tipoanexos']
        ]);

    }

    public function getAnulacoes(LicSituacao $model, Request $request){
        DB::statement("SET NAMES 'UTF8'");

        $sub = DB::table('licitacao.liclicitasituacao as lic')
            ->selectRaw("
                lic.*,
                ROW_NUMBER() OVER (
                    PARTITION BY lic.l11_liclicita
                    ORDER BY (lic.l11_data || ' ' || lic.l11_hora)::timestamp DESC, l11_sequencial::integer DESC
                ) AS rn
            ");

        $query = $model->newQuery()
            ->fromSub($sub, 'situacao')
            ->join('licsituacao as sit', 'sit.l08_sequencial', '=', 'situacao.l11_licsituacao')
            ->join('liclicita as lic', 'lic.l20_codigo', '=', 'situacao.l11_liclicita')
            ->join('licitacao.cflicita', 'lic.l20_codtipocom', '=', 'licitacao.cflicita.l03_codigo')
            ->where('situacao.rn', 1)
            ->where('situacao.l11_licsituacao', 5);

        $columnsNames = $this->columns($request, $query, $this->columns);

        $this->includeColumns($columnsNames, $query);

         if(empty($request->query('order'))){
            $request->merge([
                'order' => 'l11_sequencial',
                'dir' => 'asc'
            ]);
        }

        $this->order($request, $query);

        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());

        $this->filter($query, $request, $this->columns);

        $collection = $query->paginate($show, ['*'], 'page', $page);

        $collection->getCollection()->transform(function($item){
            $item->l11_data = !empty($item->l11_data)? date('d/m/Y', strtotime($item->l11_data)) : null;
            return $item;
        });

        return $this->newCollection($collection, $this->columns);
    }

    public function store(Request $request){
        try{
            $data = $request->all();

            $idUsuario = Session::get('DB_id_usuario');

            $data['id_usuario'] = $idUsuario;
            $data['datausu'] = date('Y-m-d', (Session::get('DB_datausu') ?? time()));
            $data['l11_licsituacao'] = 5; // Situação Anulada

            $this->updateSituacaoLicLicitaService->execute((object)[
                'l20_codigo' => $data['l20_codigo'],
                'l20_licsituacao' => 5 // Situação Anulada
            ]);

            $oResult = $this->insertLicLicitaSituacaoService->execute((object)$data);

            if($oResult['status'] != 200){
                throw new \Exception($oResult['message']);
            }
            
            $files = $_FILES['arquivo'] ?? null;
            $metadados = $data['metadados'] ?? null;
            if(!empty($files['name'])){
                foreach($files['name'] as $key => $value){
                    $oResult = $this->insertLicanexopncpdocumentoService->execute((object)[
                        'id_usuario' => $data['id_usuario'],
                        'datausu'    => $data['datausu'],
                        'instit'     => Session::get('DB_instit') ?? 1,
                        'l20_codigo' => $data['l20_codigo'],
                        'tipo_documento' => $metadados[$value],
                        'file'       => [
                            'name'     => $value,
                            'type'     => $files['type'][$key],
                            'tmp_name' => $files['tmp_name'][$key],
                            'error'    => $files['error'][$key],
                            'size'     => $files['size'][$key]
                        ],
                    ]);
                }
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Licitação Anulada com Sucesso!')], 200);
        } catch(\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function get(Request $request){
        try{
            $licsituacao = $request->query('l11_sequencial');

            if(empty($licsituacao)){
                throw new \Exception('Situação da Licitação não informada.');
            }

            $oLicitacaoSituacao = (object)$this->getLicLicitaSituacaoService->execute((object)[
                'l11_sequencial' => $licsituacao
            ]);

            if($oLicitacaoSituacao->status != 200){
                throw new \Exception($oLicitacaoSituacao->message);
            }

            return response()->json(['success' => true, 'data' => $oLicitacaoSituacao->data['licsituacao']], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function update(Request $request){
        try{
            $data = $request->all();

            $idUsuario = Session::get('DB_id_usuario');

            $data['id_usuario'] = $idUsuario;
            $data['datausu'] = date('Y-m-d', (Session::get('DB_datausu') ?? time()));
            $data['l11_licsituacao'] = 5; // Situação Anulada

            $oResult = $this->updateLicLicitaSituacaoService->execute((object)$data);

            if($oResult['status'] != 200){
                throw new \Exception($oResult['message']);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Situação da Licitação atualizada com Sucesso!')], 200);
        } catch(\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function delete(Request $request){
        try{
            $data = $request->all();

            $oLicitacaoSituacao = (object)$this->getLicLicitaSituacaoService->execute((object)[
                'l11_sequencial' => $data['l11_sequencial']
            ]);

            if($oLicitacaoSituacao->status != 200){
                throw new \Exception($oLicitacaoSituacao->message);
            }
            $oLicitacaoSituacao = $oLicitacaoSituacao->data['licsituacao'];

            $oLastSituacao = (object)$this->getLastSituacaoService->execute((object)[
                'l20_codigo' => $oLicitacaoSituacao->l20_codigo,
                'l11_licsituacao' => 5 // Situação Anulada
            ]);

            if($oLastSituacao->status != 200){
                throw new \Exception($oLastSituacao->message);
            }

            $oLastSituacao = $oLastSituacao->data['licsituacao'];
            
            if(empty($oLastSituacao)){
                $oResultDelete = $this->deleteSituacaoService->execute((object)[
                    'l11_sequencial' => $data['l11_sequencial'],
                    'l20_codigo'     => $oLicitacaoSituacao->l20_codigo,
                    'term'           => StringHelper::convertToUtf8('Termo de Anulação'),
                    'l11_licsituacao' => 5 // Situação Anulada
                ]);

                if($oResultDelete['status'] != 200){
                    throw new \Exception($oResultDelete['message']);
                }

                return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Situação da Licitação removida com Sucesso!')], 200);
            }

            $idUsuario = Session::get('DB_id_usuario');
            $data['id_usuario'] = $idUsuario;
            $data['datausu'] = date('Y-m-d', (Session::get('DB_datausu') ?? time()));
            $data['l11_licsituacao'] = $oLastSituacao->l11_licsituacao;
            $data['l20_codigo'] = $oLicitacaoSituacao->l20_codigo;

            $this->updateSituacaoLicLicitaService->execute((object)[
                'l20_codigo' => $oLicitacaoSituacao->l20_codigo,
                'l20_licsituacao' => $oLastSituacao->l11_licsituacao
            ]);

            $oResult = $this->insertLicLicitaSituacaoService->execute((object)$data);

            if($oResult['status'] != 200){
                throw new \Exception($oResult['message']);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Situação da Licitação cancelada com Sucesso!')], 200);
        } catch(\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function uploadAnexo(Request $request){
        try{
            $data = [
                'l20_codigo' => $request->input('l20_codigo'),
                'tipo_documento' => $request->input('tipo_documento'),
            ];
            
            $file = $_FILES['arquivo'] ?? null;

            $idUsuario = Session::get('DB_id_usuario');

            $data['id_usuario'] = $idUsuario;
            $data['datausu'] = date('Y-m-d', (Session::get('DB_datausu') ?? time()));
            $data['instit'] = Session::get('DB_instit') ?? 1;
            $data['file'] = $file;
            
            $oResult = $this->insertLicanexopncpdocumentoService->execute((object)$data);

            if($oResult['status'] != 200){
                throw new \Exception($oResult['message']);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Upload realizado com Sucesso!')], 200);
        } catch(\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }
    
    public function getAnexos(Request $request){
        try{
            $l20_codigo = $request->query('l20_codigo');

            if(empty($l20_codigo)){
                throw new \Exception('Licitação não informada.');
            }

            $oResult = $this->getLicanexopncpdocumentoService->execute((object)[
                'l20_codigo' => $l20_codigo,
                'term'       => StringHelper::convertToUtf8('Termo de Anulação')
            ]);

            if($oResult['status'] != 200){
                throw new \Exception($oResult['message']);
            }

            return response()->json(['success' => true, 'data' => $oResult['data']['anexos']], 200);
        } catch(\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }
    
    public function downloadAnexo(Request $request){
        try{
            $l216_sequencial = $request->query('l216_sequencial');

            if(empty($l216_sequencial)){
                throw new \Exception('Licitação não informada.');
            }

            $oResult = $this->downloadLicAnexoPncpDocumentoService->execute((object)[
                'l216_sequencial' => $l216_sequencial,
            ]);

            if($oResult['status'] != 200){
                throw new \Exception($oResult['message']);
            }

            return response()->download($oResult['data']['anexo'], $oResult['data']['nome_arquivo'])->deleteFileAfterSend(true);
        } catch(\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }
    
    public function deleteAnexo(Request $request){
        try{
            $l216_sequencial = $request->query('l216_sequencial');

            if(empty($l216_sequencial)){
                throw new \Exception('Anexo não informado.');
            }

            $oResult = $this->deleteLicAnexoPncpDocumentoService->execute((object)[
                'l216_sequencial' => $l216_sequencial,
            ]);

            if($oResult['status'] != 200){
                throw new \Exception($oResult['message']);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8('Anexo removido com sucesso!')], 200);
        } catch(\Exception $e) {
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

}
