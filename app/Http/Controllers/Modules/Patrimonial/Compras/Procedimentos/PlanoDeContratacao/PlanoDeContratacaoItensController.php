<?php

namespace App\Http\Controllers\Modules\Patrimonial\Compras\Procedimentos\PlanoDeContratacao;

use App\Http\Controllers\DataGridController;
use App\Models\Patrimonial\Compras\PcpcItem;
use App\Models\Patrimonial\Compras\PcPlanoContratacaoPcPcItem;
use App\Services\DbConfig\GetUnidadeCompradoraService;
use App\Services\MatUnid\GetUnidadesService;
use App\Services\PcCatalogo\GetCatalogosService;
use App\Services\PcCategoria\GetCategoriasService;
use App\Services\PcPcItem\CreatePcPcItemService;
use App\Services\PcPcItem\CreatePcPcItemsService;
use App\Services\PcPcItem\DeletePcPcItemService;
use App\Services\PcPcItem\DeletePcPcItemsService;
use App\Services\PcPcItem\GetPcPcItemService;
use App\Services\PcPcItem\UpdatePcPcItemService;
use App\Services\PcPcItem\UpdatePcPcItemsService;
use App\Services\PcPlanoContratacao\GetPcPlanoContratacaoService;
use App\Services\PcTipoProduto\GetTipoProdutosService;
use App\Support\String\StringHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;

class PlanoDeContratacaoItensController extends DataGridController {

    private GetPcPlanoContratacaoService $getPcPlanoContratacaoService;
    private GetCategoriasService $getCategoriasService;
    private GetUnidadeCompradoraService $getUnidadeCompradoraService;
    private GetUnidadesService $getUnidadesService;
    private GetCatalogosService $getCatalogosService;
    private GetTipoProdutosService $getTipoProdutosService;
    private CreatePcPcItemService $createPcPcItemService;
    private GetPcPcItemService $getPcPcItemService;
    private UpdatePcPcItemService $updatePcPcItemService;
    private DeletePcPcItemService $deletePcPcItemService;
    private CreatePcPcItemsService $createPcPcItemsService;
    private UpdatePcPcItemsService $updatePcPcItemsService;
    private DeletePcPcItemsService $deletePcPcItemsService;
    private $columns = [];
    private $columnsPcMater = [];
    private $columnsPcSubGrupo = [];


    public function __construct()
    {
        $this->getUnidadeCompradoraService = new GetUnidadeCompradoraService();
        $this->getPcPlanoContratacaoService = new GetPcPlanoContratacaoService();
        $this->getCategoriasService = new GetCategoriasService();
        $this->getUnidadesService = new GetUnidadesService();
        $this->getCatalogosService = new GetCatalogosService();
        $this->getTipoProdutosService = new GetTipoProdutosService();
        $this->createPcPcItemService = new CreatePcPcItemService();
        $this->getPcPcItemService = new GetPcPcItemService();
        $this->updatePcPcItemService = new UpdatePcPcItemService();
        $this->deletePcPcItemService = new DeletePcPcItemService();
        $this->createPcPcItemsService = new CreatePcPcItemsService();
        $this->updatePcPcItemsService = new UpdatePcPcItemsService();
        $this->deletePcPcItemsService = new DeletePcPcItemsService();

        $this->columns = [
            ['label' => ['name' => StringHelper::convertToUtf8('Ordem'),        'width' => '50px',    'align' => 'center'],    'name' => '(ROW_NUMBER() OVER (ORDER BY mpc02_codmater)) as ordem'],
            ['label' => ['name' => StringHelper::convertToUtf8('Código'),       'width' => '50px',    'align' => 'center'],    'name' => 'mpc02_codmater'],
            ['label' => ['name' => StringHelper::convertToUtf8('Descrição'),    'width' => '20%',     'align' => 'left'],      'name' => '(COALESCE(pcmater.pc01_descrmater, \'\') || \' \' || COALESCE(pcmater.pc01_complmater, \'\')) as pc01_descrmater'],
            ['label' => ['name' => StringHelper::convertToUtf8('Elemento'),     'hidden' => true],      'name' => 'o56_descr'],
            ['label' => ['name' => StringHelper::convertToUtf8('Unidade'),      'width' => '80px',    'align' => 'left'],      'name' => 'm61_descr'],
            ['label' => ['name' => StringHelper::convertToUtf8('Qtd.'),         'width' => '50px',    'align' => 'left'],      'name' => 'mpcpc01_qtdd as qtde'],
            ['label' => ['name' => StringHelper::convertToUtf8('Vlr. Unitário'),'width' => '100px',   'align' => 'left'],      'name' => 'mpcpc01_vlrunit as vlrunit'],
            ['label' => ['name' => StringHelper::convertToUtf8('Vlr. Total'),   'width' => '100px',   'align' => 'left'],      'name' => 'mpcpc01_vlrtotal as vlrtotal'],
            ['label' => ['name' => StringHelper::convertToUtf8('Status'),       'width' => '80px',    'align' => 'left'],      'name' => 'mpcpc01_is_send_pncp'],
            ['label' => ['name' => StringHelper::convertToUtf8('Ações'),        'width' => '100px',    'align' => 'center',     'action' => ['edit' => true, 'delete' => true, 'list' => false]], 'ignore' => true],
            ['label' => ['name' => 'o56_codele',                        'hidden' => true], 'name' => 'o56_codele'],
            ['label' => ['name' => 'mpc02_codigo',                      'hidden' => true], 'name' => 'mpc02_codigo'],
            ['label' => ['name' => 'mpc02_categoria',                   'hidden' => true], 'name' => 'mpc02_categoria'],
            ['label' => ['name' => 'mpc02_depto',                       'hidden' => true], 'name' => 'mpc02_depto'],
            ['label' => ['name' => 'mpc02_catalogo',                    'hidden' => true], 'name' => 'mpc02_catalogo'],
            ['label' => ['name' => 'mpc02_tproduto',                    'hidden' => true], 'name' => 'mpc02_tproduto'],
            ['label' => ['name' => 'mpc02_subgrupo',                    'hidden' => true], 'name' => 'mpc02_subgrupo'],
            ['label' => ['name' => 'mpc02_un',                          'hidden' => true], 'name' => 'mpc02_un'],
            ['label' => ['name' => 'send',                              'hidden' => true], 'name' => 'mpcpc01_is_send_pncp as send'],
            ['label' => ['name' => 'mpcpc01_codigo',                    'hidden' => true], 'name' => 'mpcpc01_codigo'],
            ['label' => ['name' => 'mpc01_pcplanocontratacao_codigo',   'hidden' => true], 'name' => 'mpc01_pcplanocontratacao_codigo'],
            ['label' => ['name' => 'mpc02_pcpcitem_codigo',             'hidden' => true], 'name' => 'mpc02_pcpcitem_codigo'],
        ];

        $this->columnsPcMater = [
            ['label' => ['name' => StringHelper::convertToUtf8('Código'),         'width' => '75px',   'align' => 'center'],    'name' => 'pc01_codmater'],
            ['label' => ['name' => StringHelper::convertToUtf8('Descrição'),      'width' => '25%',    'align' => 'left'],      'name' => 'pc01_descrmater'],
            ['label' => ['name' => StringHelper::convertToUtf8('Complemento'),    'width' => '20%',    'align' => 'left'],      'name' => 'pc01_complmater'],
            ['label' => ['name' => StringHelper::convertToUtf8('Cód. Elemento'),  'width' => '110px',  'align' => 'left'],      'name' => 'o56_codele'],
            ['label' => ['name' => StringHelper::convertToUtf8('Elemento'),       'width' => '100px',  'align' => 'left'],      'name' => 'o56_elemento'],
            ['label' => ['name' => StringHelper::convertToUtf8('Desc. Elemento'), 'width' => '15%',    'align' => 'left'],      'name' => 'substr(o56_descr,1,40) as o56_descr'],
            ['label' => ['name' => StringHelper::convertToUtf8('Sub Grupo'),      'width' => '15%',    'align' => 'left'],      'name' => 'pcsubgrupo.pc04_descrsubgrupo as pc04_descrsubgrupo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Serviço'),        'width' => '80px',   'align' => 'left'],      'name' => 'pc01_servico'],
            ['label' => ['name' => StringHelper::convertToUtf8('Veiculo'),        'width' => '80px',   'align' => 'left'],      'name' => 'pc01_veiculo']
        ];

        $this->columnsPcSubGrupo = [
            ['label' => ['name' => StringHelper::convertToUtf8('Código'),      'width' => '75px',    'align' => 'center'],    'name' => 'pc04_codsubgrupo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Descrição'),   'width' => '25%',     'align' => 'left'],      'name' => 'pc04_descrsubgrupo'],
        ];
    }

    public function index(Request $request){
        $redirect    = request('redirect') ?? null;
        $basePath    = $request->query('basePath');
        $mpc01_codigo = $request->query('mpc01_codigo', null);
        $idUsuario = Session::get('DB_id_usuario');

        if(!empty($basePath)){
            URL::forceRootUrl($basePath);
        }

        $oPlanoContratacao = $this->getPcPlanoContratacaoService->execute((object)[
            'mpc01_codigo' => $mpc01_codigo
        ])['data']['planoContratacao'];

        $categorias = $this->getCategoriasService->execute((object)[])['data']['categorias'];

        $unidades = $this->getUnidadesService->execute((object)[])['data']['unidades'];

        $catalogos = $this->getCatalogosService->execute((object)[])['data']['catalogos'];

        $departamento = $this->getUnidadeCompradoraService->execute((object)[
            'id_usuario' => $idUsuario
        ])['data']['dbdepart'];

        $tipoProdutos = $this->getTipoProdutosService->execute((object)[])['data']['tipos_produtos'];

        return view()->file(base_path('resources/legacy/compras/com_planodecontratacao002.php'), [
            'redirect'          => $redirect,
            'columns'           => $this->columns,
            'mpc01_codigo'      => $mpc01_codigo,
            'oPlanoContratacao' => $oPlanoContratacao,
            'exercicios'        => $this->getAnos(),
            'categorias'        => $categorias,
            'unidades'          => $unidades,
            'catalogos'         => $catalogos,
            'departamento'      => $departamento,
            'tipoProdutos'      => $tipoProdutos,
            'columnsPcMater'    => $this->columnsPcMater,
            'columnsPcSubGrupo' => $this->columnsPcSubGrupo
        ]);
    }

    public function getPlanoContratacaoItens($mpc01_codigo, PcpcItem $model, Request $request){
        DB::statement("SET NAMES 'UTF8'");

        $exercicio = $request->query('exercicio', null);

        $mpc02_datap = $request->query('mpc02_datap', null);
        $subgrupo = $request->query('subgrupo', null);
        $elementoDespesas = $request->query('elementoDespesas', null);

        $query = $model->newQuery();

        $columnsNames = $this->columns($request, $query, $this->columns);
        $this->includeColumns($columnsNames, $query);

        if(!empty($exercicio)){
            $this->joinsExistsExercicio($query, $mpc01_codigo, $exercicio, $mpc02_datap);
        } else {
            $this->joinsNotExistsExercicio($query, $mpc01_codigo);
        }

        if(empty($request->query('order'))){
            $request->merge([
                'order' => 'ordem',
                'dir'   => 'asc'
            ]);
        }

        if(!empty($subgrupo)){
            $query->where('pc04_codsubgrupo', $subgrupo);
        }

        if(!empty($elementoDespesas)){
            $query->where('o56_codele', $elementoDespesas);
        }

        if(!empty($subgrupo)){
            $query->where('pc04_codsubgrupo', $subgrupo);
        }

        $this->order($request, $query);

        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());

        $this->filter($query, $request, $this->columns);

        $collection = $query->paginate($show, ['*'], 'page', $page);

        $collection->getCollection()->transform(function($item){
            $item->vlrunit = !empty($item->vlrunit) ? 'R$ ' . number_format((float)$item->vlrunit, 4, ',', '.') : 'R$ 0,00';
            $item->vlrtotal = !empty($item->vlrtotal) ? 'R$ ' . number_format((float)$item->vlrtotal, 4, ',', '.') : 'R$ 0,00';
            $item->mpcpc01_is_send_pncp = ($item->mpcpc01_is_send_pncp == 1 ? 'Enviado' : StringHelper::convertToUtf8('Não Enviado'));
            return $item;
        });

        return $this->newCollection($collection, $this->columns);
    }

    function joinsExistsExercicio(&$query, $mpc01_codigo, $exercicio, $mpc02_datap){
        $instit = Session::get('DB_instit');
        $queryAssociados = (new PcpcItem())->query();
        $queryAssociados
            ->select(
                DB::raw("1 AS source_order"),
                'pcpcitem.mpc02_codigo',
                'pcmater.pc01_codmater AS mpc02_codmater',
                'pcplanocontratacaopcpcitem.mpcpc01_datap',
                'pccategoria.mpc03_codigo AS mpc02_categoria',
                'pcplanocontratacaopcpcitem.mpcpc01_qtdd AS mpc02_qtdd',
                'pcplanocontratacaopcpcitem.mpcpc01_vlrunit AS mpc02_vlrunit',
                'mpcpc01_vlrtotal AS mpc02_vlrtotal',
                'matunid.m61_codmatunid AS mpc02_un',
                DB::raw('COALESCE(pcpcitem.mpc02_depto, configuracoes.db_config.codigo) AS mpc02_depto'),
                'pccatalogo.mpc04_codigo AS mpc02_catalogo',
                'pctipoproduto.mpc05_codigo AS mpc02_tproduto',
                'pcsubgrupo.pc04_codsubgrupo AS mpc02_subgrupo',
                'mpc03_codigo',
                'mpc03_pcdesc',
                'mpc04_codigo',
                'mpc04_pcdesc',
                'mpc05_codigo',
                'pcmater.pc01_codmater AS pc01_codmater',
                DB::raw("CONCAT(COALESCE(pcmater.pc01_descrmater, ''), ' . ', COALESCE(pcmater.pc01_complmater, '')) AS pc01_descrmater"),
                'configuracoes.db_config.codigo',
                'configuracoes.db_config.nomeinst',
                'm61_codmatunid',
                'm61_descr',
                'pc04_codsubgrupo',
                'pc04_descrsubgrupo',
                'pc01_servico',
                'mpcpc01_codigo',
                'mpcpc01_is_send_pncp',
                'mpc01_pcplanocontratacao_codigo',
                'mpc02_pcpcitem_codigo',
                'o56_codele',
                DB::raw("CONCAT(o56_elemento, ' - ', o56_descr) AS o56_descr")
            )
            ->join(
                'compras.pcmater',
                'compras.pcpcitem.mpc02_codmater',
                '=',
                'compras.pcmater.pc01_codmater'
            )
            ->leftJoin(
                'compras.pccategoria',
                'compras.pcpcitem.mpc02_categoria',
                '=',
                'compras.pccategoria.mpc03_codigo'
            )
            ->leftJoin(
                'compras.pccatalogo',
                'compras.pcpcitem.mpc02_catalogo',
                '=',
                'compras.pccatalogo.mpc04_codigo'
            )
            ->leftJoin(
                'compras.pctipoproduto',
                'compras.pcpcitem.mpc02_tproduto',
                '=',
                'compras.pctipoproduto.mpc05_codigo'
            )
            ->leftJoin(
                'material.matunid',
                'compras.pcpcitem.mpc02_un',
                '=',
                'material.matunid.m61_codmatunid'
            )
            ->leftJoin(
                'configuracoes.db_config',
                'compras.pcpcitem.mpc02_depto',
                '=',
                'configuracoes.db_config.codigo'
            )
            ->leftJoin(
                'compras.pcsubgrupo',
                'compras.pcpcitem.mpc02_subgrupo',
                '=',
                'compras.pcsubgrupo.pc04_codsubgrupo'
            )
            ->join(
                'compras.pcplanocontratacaopcpcitem',
                function($join) use ($mpc01_codigo){
                    $join->on('compras.pcpcitem.mpc02_codigo', '=', 'compras.pcplanocontratacaopcpcitem.mpc02_pcpcitem_codigo')
                        ->on(DB::raw($mpc01_codigo), '=', 'compras.pcplanocontratacaopcpcitem.mpc01_pcplanocontratacao_codigo')
                    ;
                }
            )
            ->leftJoin(
                'compras.pcplanocontratacao',
                'compras.pcplanocontratacaopcpcitem.mpc01_pcplanocontratacao_codigo',
                '=',
                'compras.pcplanocontratacao.mpc01_codigo'
            )
            ->join('pcmaterele', 'pc07_codmater', '=', 'pc01_codmater')
            ->join('orcelemento', function($join) use ($exercicio){
                $join->on('o56_codele', '=', DB::raw('COALESCE(mpc02_codele, pc07_codele)'))
                    ->on('o56_anousu', '=', DB::raw(!empty($exercicio) ? $exercicio : (Session::get('DB_anousu') ?? date('Y'))));
            })
            ->orderBy(
                'compras.pcpcitem.mpc02_codmater',
                'ASC'
            )->groupBy(
                'pcpcitem.mpc02_codigo',
                'pcmater.pc01_codmater',
                'pcplanocontratacaopcpcitem.mpcpc01_datap',
                'pccategoria.mpc03_codigo',
                'pcplanocontratacaopcpcitem.mpcpc01_qtdd',
                'pcplanocontratacaopcpcitem.mpcpc01_vlrunit',
                'mpcpc01_vlrtotal',
                'matunid.m61_codmatunid',
                DB::raw('COALESCE(pcpcitem.mpc02_depto, configuracoes.db_config.codigo)'),
                'pccatalogo.mpc04_codigo',
                'pctipoproduto.mpc05_codigo',
                'pcsubgrupo.pc04_codsubgrupo',
                'mpc03_codigo',
                'mpc03_pcdesc',
                'mpc04_codigo',
                'mpc04_pcdesc',
                'mpc05_codigo',
                'pcmater.pc01_codmater',
                DB::raw("CONCAT(COALESCE(pcmater.pc01_descrmater, ''), ' . ', COALESCE(pcmater.pc01_complmater, ''))"),
                'configuracoes.db_config.codigo',
                'configuracoes.db_config.nomeinst',
                'm61_codmatunid',
                'm61_descr',
                'pc04_codsubgrupo',
                'pc04_descrsubgrupo',
                'pc01_servico',
                'mpcpc01_codigo',
                'mpcpc01_is_send_pncp',
                'mpc01_pcplanocontratacao_codigo',
                'mpc02_pcpcitem_codigo',
                'o56_codele',
                DB::raw("CONCAT(o56_elemento, ' - ', o56_descr)")
            );

        $queryLiclicitem = DB::table('liclicitem');
        $queryLiclicitem
            ->select(
                DB::raw("2 AS source_order"),
                'pcpcitem.mpc02_codigo',
                'pcmater.pc01_codmater AS mpc02_codmater',
                'pcplanocontratacaopcpcitem.mpcpc01_datap',
                DB::raw("COALESCE(pcpcitem.mpc02_categoria, pccategoria.mpc03_codigo) AS mpc02_categoria"),
                DB::raw('SUM(pcorcamval.pc23_quant) AS mpc02_qtdd'),
                DB::raw('(SUM(pcorcamval.pc23_vlrun) / COUNT(*)) AS mpc02_vlrunit'),
                DB::raw('((SUM(pcorcamval.pc23_vlrun) / COUNT(*)) * SUM(pcorcamval.pc23_quant)) AS mpc02_vlrtotal'),
                'matunid.m61_codmatunid AS mpc02_un',
                DB::raw('COALESCE(pcpcitem.mpc02_depto, configuracoes.db_config.codigo) AS mpc02_depto'),
                DB::raw('COALESCE(pcpcitem.mpc02_catalogo, pccatalogo.mpc04_codigo) AS mpc02_catalogo'),
                DB::raw('COALESCE(pcpcitem.mpc02_tproduto, pctipoproduto.mpc05_codigo) AS mpc02_tproduto'),
                'pcsubgrupo.pc04_codsubgrupo AS mpc02_subgrupo',
                'mpc03_codigo',
                'mpc03_pcdesc',
                'mpc04_codigo',
                'mpc04_pcdesc',
                'mpc05_codigo',
                'pcmater.pc01_codmater AS pc01_codmater',
                DB::raw("CONCAT(COALESCE(pcmater.pc01_descrmater, ''), ' . ', COALESCE(pcmater.pc01_complmater, '')) AS pc01_descrmater"),
                'configuracoes.db_config.codigo',
                'configuracoes.db_config.nomeinst',
                'm61_codmatunid',
                'm61_descr',
                'pc04_codsubgrupo',
                'pc04_descrsubgrupo',
                'pc01_servico',
                'mpcpc01_codigo',
                'pcplanocontratacaopcpcitem.mpcpc01_is_send_pncp',
                'mpc01_pcplanocontratacao_codigo',
                'mpc02_pcpcitem_codigo',
                'o56_codele',
                DB::raw("CONCAT(o56_elemento, ' - ', o56_descr) AS o56_descr")
            )
            ->join('liclicita', 'l20_codigo', '=', 'l21_codliclicita')
            ->join('pcprocitem', 'pc81_codprocitem', '=', 'l21_codpcprocitem')
            ->join('pcorcamitemlic', 'pc26_liclicitem', '=', 'l21_codigo')
            ->join('solicitem', 'pc11_codigo', '=', 'pc81_solicitem')
            ->join('solicitempcmater', 'pc16_solicitem', '=', 'pc11_codigo')
            ->join('solicitemunid', 'pc17_codigo', '=', 'pc11_codigo')
            ->join('matunid', 'm61_codmatunid', '=', 'pc17_unid')
            ->join('pcmater', 'pc01_codmater', '=', 'pc16_codmater')
            ->join('pcsubgrupo', 'pc04_codsubgrupo', '=', 'pc01_codsubgrupo')
            ->join('pcorcamitem', function($join) {
                $join->on('pc22_orcamitem', '=', 'pc26_orcamitem')
                    ->on('pc26_liclicitem', '=', 'l21_codigo');
            })
            ->join('pcorcam', 'pc20_codorc', '=', 'pc22_codorc')
            ->join('pcorcamforne', 'pc21_codorc', '=', 'pc20_codorc')
            ->join('pcorcamval', function($join) {
                $join->on('pc23_orcamforne', '=', 'pc21_orcamforne')
                    ->on('pc23_orcamitem', '=', 'pc22_orcamitem');
            })
            ->join('pcorcamjulg', function($join) {
                $join->on('pc24_orcamforne', '=', 'pc21_orcamforne')
                    ->on('pc24_orcamitem', '=', 'pc22_orcamitem');
            })
            ->leftJoin('pcpcitem', function($join) {
                $join->on('pcpcitem.mpc02_codmater', '=', 'pcmater.pc01_codmater')
                    ->on('pcpcitem.mpc02_un', '=', 'matunid.m61_codmatunid')
                    ->on('pcpcitem.mpc02_subgrupo', '=', 'pcsubgrupo.pc04_codsubgrupo');
            })
            ->leftJoin(
                'pccategoria',
                function($join){
                    $join->on('pccategoria.mpc03_codigo', '=', 'pcpcitem.mpc02_categoria')
                        ->orOn(
                            DB::raw('(
                                CASE
                                    WHEN l20_categoriaprocesso = 1 THEN 7
                                    WHEN l20_categoriaprocesso = 2 THEN 1
                                    WHEN l20_categoriaprocesso = 3 THEN 5
                                    WHEN l20_categoriaprocesso = 4 THEN 1
                                    WHEN l20_categoriaprocesso = 5 THEN 6
                                    WHEN l20_categoriaprocesso = 6 THEN 8
                                    WHEN l20_categoriaprocesso = 7 THEN 3
                                    WHEN l20_categoriaprocesso = 8 THEN 2
                                    WHEN l20_categoriaprocesso = 9 THEN 4
                                    WHEN l20_categoriaprocesso = 10 THEN 2
                                    WHEN l20_categoriaprocesso = 11 THEN 7
                                    ELSE 1
                                END
                            )'),
                            '=',
                            'pccategoria.mpc03_codigo'
                        );
                }
            )
            ->leftJoin(
                'pccatalogo',
                function($join){
                    $join->on('pccatalogo.mpc04_codigo', '=', 'pcpcitem.mpc02_catalogo')
                        ->orOn(
                            DB::raw('2'),
                            '=',
                            'pccatalogo.mpc04_codigo'
                        );
                }
            )
            ->leftJoin(
                'pctipoproduto',
                function($join){
                    $join->on('pctipoproduto.mpc05_codigo', '=', 'pcpcitem.mpc02_tproduto')
                        ->orOn(
                            DB::raw('(
                                CASE
                                    WHEN pc01_servico=false THEN 1
                                    WHEN pc01_servico=true THEN 2
                                END
                            )'),
                            '=',
                            'pctipoproduto.mpc05_codigo'
                        );
                }
            )
            ->leftJoin(
                'configuracoes.db_config',
                function ($join) use ($instit) {
                    $join->on('compras.pcpcitem.mpc02_depto', '=', 'configuracoes.db_config.codigo')
                        ->orOn(
                            'configuracoes.db_config.codigo',
                            '=',
                            DB::raw($instit)
                        );
                }
            )
            ->leftJoin(
                'compras.pcplanocontratacaopcpcitem',
                function($join) use ($mpc01_codigo){
                    $join->on('compras.pcpcitem.mpc02_codigo', '=', 'compras.pcplanocontratacaopcpcitem.mpc02_pcpcitem_codigo')
                        ->on(DB::raw($mpc01_codigo), '=', 'compras.pcplanocontratacaopcpcitem.mpc01_pcplanocontratacao_codigo')
                    ;
                }
            )
            ->leftJoin(
                'compras.pcplanocontratacao',
                'compras.pcplanocontratacaopcpcitem.mpc01_pcplanocontratacao_codigo',
                '=',
                'compras.pcplanocontratacao.mpc01_codigo'
            )
            ->join('pcmaterele', 'pc07_codmater', '=', 'pc01_codmater')
            ->join('orcelemento', function($join) use ($exercicio){
                $join->on('o56_codele', '=', DB::raw('COALESCE(mpc02_codele, pc07_codele)'))
                    ->on('o56_anousu', '=', DB::raw(!empty($exercicio) ? $exercicio : (Session::get('DB_anousu') ?? date('Y'))));
            });

        $queryLiclicitem
            ->where('liclicita.l20_licsituacao', 10)
            ->where('liclicita.l20_anousu', $exercicio)
            ->where('pcorcamjulg.pc24_pontuacao', 1)
            ->whereNull('compras.pcplanocontratacaopcpcitem.mpcpc01_codigo');

        $queryLiclicitem->groupBy(
            'pcpcitem.mpc02_codigo',
            'pcmater.pc01_codmater',
            'pcpcitem.mpc02_categoria',
            'pcplanocontratacaopcpcitem.mpcpc01_datap',
            'matunid.m61_codmatunid',
            'pcpcitem.mpc02_depto',
            'pcpcitem.mpc02_catalogo',
            'pcpcitem.mpc02_tproduto',
            'pcsubgrupo.pc04_codsubgrupo',
            'pccategoria.mpc03_codigo',
            'pccategoria.mpc03_pcdesc',
            'pccatalogo.mpc04_codigo',
            'pccatalogo.mpc04_pcdesc',
            'pctipoproduto.mpc05_codigo',
            'pcmater.pc01_codmater',
            DB::raw("CONCAT(COALESCE(pcmater.pc01_descrmater, ''), ' . ', COALESCE(pcmater.pc01_complmater, ''))"),
            'configuracoes.db_config.codigo',
            'configuracoes.db_config.nomeinst',
            'matunid.m61_codmatunid',
            'matunid.m61_descr',
            'pcsubgrupo.pc04_codsubgrupo',
            'pcsubgrupo.pc04_descrsubgrupo',
            'pc01_servico',
            'mpcpc01_codigo',
            'pcplanocontratacaopcpcitem.mpcpc01_is_send_pncp',
            'o56_codele',
            DB::raw("CONCAT(o56_elemento, ' - ', o56_descr)")
        );

        $subQuery1Sql = $queryAssociados->toSql();
        $subQuery1Bindings = $queryAssociados->getBindings();

        $subQuery2Sql = $queryLiclicitem->toSql();
        $subQuery2Bindings = $queryLiclicitem->getBindings();

        // Combine as subconsultas usando UNION ALL
        $combinedSql = "
            SELECT
                ROW_NUMBER() OVER (ORDER BY source_order, mpc02_codmater) AS ordem,
                mpc02_codmater,
                COALESCE(pc01_descrmater, '') as pc01_descrmater,
                COALESCE(o56_descr, '') as o56_descr,
                m61_descr,
                mpc02_qtdd AS qtde,
                mpc02_vlrunit AS vlrunit,
                mpc02_vlrtotal AS vlrtotal,
                mpcpc01_is_send_pncp,
                o56_codele,
                mpc02_codigo,
                mpc02_categoria,
                mpc02_depto,
                mpc02_catalogo,
                mpc02_tproduto,
                mpc02_subgrupo,
                mpc02_un,
                COALESCE(mpcpc01_is_send_pncp, 0) as send,
                mpcpc01_codigo,
                mpc01_pcplanocontratacao_codigo,
                mpc02_pcpcitem_codigo,
                pc04_codsubgrupo
            FROM
                (
                    SELECT * FROM ({$subQuery1Sql}) sub1
                    UNION ALL
                    {$subQuery2Sql}
                ) AS unioned
            ORDER BY
                source_order asc, ordem asc
            ";
        $bindings = array_merge($subQuery1Bindings, $subQuery2Bindings);

        // Crie uma nova consulta para a combinação
        // $combinedQuery = DB::table(DB::raw("({$combinedSql}) as combined"))
        //     ->setBindings($bindings);

        $query = (new Pcpcitem)
            ->newQuery()
            ->from(DB::raw("({$combinedSql}) as combined"))
            ->setBindings($bindings);
    }

    private function joinsNotExistsExercicio(&$query, $mpc01_codigo){
        $queryItem = (new PcpcItem())->query();
        $queryItem
            ->select(
                DB::raw("1 AS source_order"),
                'pcpcitem.mpc02_codigo',
                'pcmater.pc01_codmater AS mpc02_codmater',
                'pcplanocontratacaopcpcitem.mpcpc01_datap',
                'pccategoria.mpc03_codigo AS mpc02_categoria',
                'pcplanocontratacaopcpcitem.mpcpc01_qtdd AS mpc02_qtdd',
                'pcplanocontratacaopcpcitem.mpcpc01_vlrunit AS mpc02_vlrunit',
                'mpcpc01_vlrtotal AS mpc02_vlrtotal',
                'matunid.m61_codmatunid AS mpc02_un',
                DB::raw('COALESCE(pcpcitem.mpc02_depto, configuracoes.db_config.codigo) AS mpc02_depto'),
                'pccatalogo.mpc04_codigo AS mpc02_catalogo',
                'pctipoproduto.mpc05_codigo AS mpc02_tproduto',
                'pcsubgrupo.pc04_codsubgrupo AS mpc02_subgrupo',
                'mpc03_codigo',
                'mpc03_pcdesc',
                'mpc04_codigo',
                'mpc04_pcdesc',
                'mpc05_codigo',
                'pcmater.pc01_codmater AS pc01_codmater',
                DB::raw("CONCAT(COALESCE(pcmater.pc01_descrmater, ''), ' . ', COALESCE(pcmater.pc01_complmater, '')) AS pc01_descrmater"),
                'configuracoes.db_config.codigo',
                'configuracoes.db_config.nomeinst',
                'm61_codmatunid',
                'm61_descr',
                'pc04_codsubgrupo',
                'pc04_descrsubgrupo',
                'pc01_servico',
                'mpcpc01_codigo',
                'mpcpc01_is_send_pncp',
                'mpc01_pcplanocontratacao_codigo',
                'mpc02_pcpcitem_codigo',
                'o56_codele',
                DB::raw("CONCAT(o56_elemento, ' - ', o56_descr) AS o56_descr")
            )
            ->join(
                'compras.pcmater',
                'compras.pcpcitem.mpc02_codmater',
                '=',
                'compras.pcmater.pc01_codmater'
            )
            ->leftJoin(
                'compras.pccategoria',
                'compras.pcpcitem.mpc02_categoria',
                '=',
                'compras.pccategoria.mpc03_codigo'
            )
            ->leftJoin(
                'compras.pccatalogo',
                'compras.pcpcitem.mpc02_catalogo',
                '=',
                'compras.pccatalogo.mpc04_codigo'
            )
            ->leftJoin(
                'compras.pctipoproduto',
                'compras.pcpcitem.mpc02_tproduto',
                '=',
                'compras.pctipoproduto.mpc05_codigo'
            )
            ->leftJoin(
                'material.matunid',
                'compras.pcpcitem.mpc02_un',
                '=',
                'material.matunid.m61_codmatunid'
            )
            ->leftJoin(
                'configuracoes.db_config',
                'compras.pcpcitem.mpc02_depto',
                '=',
                'configuracoes.db_config.codigo'
            )
            ->leftJoin(
                'compras.pcsubgrupo',
                'compras.pcpcitem.mpc02_subgrupo',
                '=',
                'compras.pcsubgrupo.pc04_codsubgrupo'
            )
            ->join(
                'compras.pcplanocontratacaopcpcitem',
                function($join) use ($mpc01_codigo){
                    $join->on('compras.pcpcitem.mpc02_codigo', '=', 'compras.pcplanocontratacaopcpcitem.mpc02_pcpcitem_codigo')
                        ->on(DB::raw($mpc01_codigo), '=', 'compras.pcplanocontratacaopcpcitem.mpc01_pcplanocontratacao_codigo')
                    ;
                }
            )
            ->leftJoin(
                'compras.pcplanocontratacao',
                'compras.pcplanocontratacaopcpcitem.mpc01_pcplanocontratacao_codigo',
                '=',
                'compras.pcplanocontratacao.mpc01_codigo'
            )
            ->join('pcmaterele', 'pc07_codmater', '=', 'pc01_codmater')
            ->join('orcelemento', function($join){
                $join->on('o56_codele', '=', DB::raw('COALESCE(mpc02_codele, pc07_codele)'))
                    ->on('o56_anousu', '=', DB::raw(Session::get('DB_anousu') ?? date('Y')));
            })
            ->orderBy(
                'compras.pcpcitem.mpc02_codmater',
                'ASC'
            )
            ->groupBy(
                'pcpcitem.mpc02_codigo',
                'pcmater.pc01_codmater',
                'pcplanocontratacaopcpcitem.mpcpc01_datap',
                'pccategoria.mpc03_codigo',
                'pcplanocontratacaopcpcitem.mpcpc01_qtdd',
                'pcplanocontratacaopcpcitem.mpcpc01_vlrunit',
                'mpcpc01_vlrtotal',
                'matunid.m61_codmatunid',
                DB::raw('COALESCE(pcpcitem.mpc02_depto, configuracoes.db_config.codigo)'),
                'pccatalogo.mpc04_codigo',
                'pctipoproduto.mpc05_codigo',
                'pcsubgrupo.pc04_codsubgrupo',
                'mpc03_codigo',
                'mpc03_pcdesc',
                'mpc04_codigo',
                'mpc04_pcdesc',
                'mpc05_codigo',
                'pcmater.pc01_codmater',
                DB::raw("CONCAT(COALESCE(pcmater.pc01_descrmater, ''), ' . ', COALESCE(pcmater.pc01_complmater, ''))"),
                'configuracoes.db_config.codigo',
                'configuracoes.db_config.nomeinst',
                'm61_codmatunid',
                'm61_descr',
                'pc04_codsubgrupo',
                'pc04_descrsubgrupo',
                'pc01_servico',
                'mpcpc01_codigo',
                'mpcpc01_is_send_pncp',
                'mpc01_pcplanocontratacao_codigo',
                'mpc02_pcpcitem_codigo',
                'o56_codele',
                DB::raw("CONCAT(o56_elemento, ' - ', o56_descr)")
            );

        $subQuery1Sql = $queryItem->toSql();
        $bindings = $queryItem->getBindings();
        $combinedSql = "
            SELECT
                ROW_NUMBER() OVER (ORDER BY source_order, mpc02_codmater) AS ordem,
                mpc02_codmater,
                COALESCE(pc01_descrmater, '') as pc01_descrmater,
                COALESCE(o56_descr, '') as o56_descr,
                m61_descr,
                mpc02_qtdd AS qtde,
                mpc02_vlrunit AS vlrunit,
                mpc02_vlrtotal AS vlrtotal,
                mpcpc01_is_send_pncp,
                o56_codele,
                mpc02_codigo,
                mpc02_categoria,
                mpc02_depto,
                mpc02_catalogo,
                mpc02_tproduto,
                mpc02_subgrupo,
                mpc02_un,
                COALESCE(mpcpc01_is_send_pncp, 0) as send,
                mpcpc01_codigo,
                mpc01_pcplanocontratacao_codigo,
                mpc02_pcpcitem_codigo,
                pc04_codsubgrupo
            FROM
                (
                    {$subQuery1Sql}
                ) as base
            ORDER BY
                source_order asc, ordem asc
            ";

        $query = (new Pcpcitem)
            ->newQuery()
            ->from(DB::raw("({$combinedSql}) as combined"))
            ->setBindings($bindings);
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

    public function create(Request $request){
        try{
            $data = $request->all();

            $planoContratacaoItem = (object)$this->createPcPcItemService->execute((object)$data);

            if($planoContratacaoItem->status != 200){
                throw new \Exception($planoContratacaoItem->message);
            }

            return response()->json(['success' => true, 'data' => $planoContratacaoItem->data['pcpcitem']], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function get(Request $request){
        try{
            $mpc02_codigo = $request->query('mpc02_codigo', null);
            $mpc01_codigo = $request->query('mpc01_codigo', null);

            $pcpcitem = (object)$this->getPcPcItemService->execute((object)[
                'mpc02_codigo' => $mpc02_codigo,
                'mpc01_codigo' => $mpc01_codigo
            ]);

            if($pcpcitem->status != 200){
                throw new \Exception($pcpcitem->message);
            }

            return response()->json(['success' => true, 'data' => $pcpcitem->data['pcpcitem']], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function update(Request $request){
        try{
            $data = $request->all();

            $planoContratacaoItem = (object)$this->updatePcPcItemService->execute((object)$data);

            if($planoContratacaoItem->status != 200){
                throw new \Exception($planoContratacaoItem->message);
            }

            return response()->json(['success' => true, 'data' => $planoContratacaoItem->data['pcpcitem']], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function destroy(Request $request){
        try{
            $data = $request->all();

            $data['anousu'] = Session::get('DB_anousu') ?? date('Y');
            $data['instit'] = Session::get('DB_instit');
            $data['id_usuario'] = Session::get('DB_id_usuario');
            $data['datausu'] = date('Y-m-d', (Session::get('DB_datausu') ?? time()));

            $planoContratacaoItem = (object)$this->deletePcPcItemService->execute((object)$data);

            if($planoContratacaoItem->status != 200){
                throw new \Exception($planoContratacaoItem->message);
            }

            return response()->json(['success' => true], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function createItens(Request $request){
        try{
            $data = $request->all();

            $data['anousu'] = Session::get('DB_anousu') ?? date('Y');
            $data['instit'] = Session::get('DB_instit');
            $data['id_usuario'] = Session::get('DB_id_usuario');
            $data['datausu'] = date('Y-m-d', (Session::get('DB_datausu') ?? time()));

            $planoContratacaoItem = (object)$this->createPcPcItemsService->execute((object)$data);

            if($planoContratacaoItem->status != 200){
                throw new \Exception($planoContratacaoItem->message);
            }

            return response()->json(['success' => true, 'data' => $planoContratacaoItem->data['pcpcitem']], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function updateItens(Request $request){
        try{
            $data = $request->all();

            $data['anousu'] = Session::get('DB_anousu') ?? date('Y');
            $data['instit'] = Session::get('DB_instit');
            $data['id_usuario'] = Session::get('DB_id_usuario');
            $data['datausu'] = date('Y-m-d', (Session::get('DB_datausu') ?? time()));

            $planoContratacaoItem = (object)$this->updatePcPcItemsService->execute((object)$data);

            if($planoContratacaoItem->status != 200){
                throw new \Exception($planoContratacaoItem->message);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8($planoContratacaoItem->message)], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

    public function deleteItens(Request $request){
        try{
            $data = $request->all();

            $data['anousu'] = Session::get('DB_anousu') ?? date('Y');
            $data['instit'] = Session::get('DB_instit');
            $data['id_usuario'] = Session::get('DB_id_usuario');
            $data['datausu'] = date('Y-m-d', (Session::get('DB_datausu') ?? time()));

            $planoContratacaoItem = (object)$this->deletePcPcItemsService->execute((object)$data);

            if($planoContratacaoItem->status != 200){
                throw new \Exception($planoContratacaoItem->message);
            }

            return response()->json(['success' => true, 'message' => StringHelper::convertToUtf8($planoContratacaoItem->message)], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }

}
