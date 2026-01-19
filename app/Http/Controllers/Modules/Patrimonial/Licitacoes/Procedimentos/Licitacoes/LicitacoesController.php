<?php

namespace App\Http\Controllers\Modules\Patrimonial\Licitacoes\Procedimentos\Licitacoes;

use App\Http\Controllers\DataGridController;
use App\Models\Patrimonial\Licitacao\Liclicita;
use App\Services\LicLicita\GetLicLicitaService;
use App\Support\String\StringHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;

class LicitacoesController extends DataGridController {

    private GetLicLicitaService $getLicLicitaService;
    private array $columns;

    public function __construct()
    {
        $this->getLicLicitaService = new GetLicLicitaService();
        $this->columns = [
            ['label' => ['name' => StringHelper::convertToUtf8('Código'),           'id' => 'codigo',       'width' => '7%',  'align' => 'center'],     'name' => 'l20_codigo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Processo'),         'id' => 'processo',     'width' => '9%',  'align' => 'center'],     'name' => 'l20_edital'],
            ['label' => ['name' => StringHelper::convertToUtf8('Exercício'),        'id' => 'exercicio',    'width' => '9%',  'align' => 'center'],     'name' => 'l20_anousu'],
            ['label' => ['name' => StringHelper::convertToUtf8('Modalidade'),       'id' => 'modalidade',   'width' => '20%', 'align' => 'left'],       'name' => 'l03_descr'],
            ['label' => ['name' => StringHelper::convertToUtf8('Numeração'),        'id' => 'numeracao',    'width' => '12%',  'align' => 'center'],    'name' => 'l20_numero'],
            ['label' => ['name' => StringHelper::convertToUtf8('Edital'),           'id' => 'edital',       'width' => '7%',  'align' => 'center'],     'name' => 'COALESCE(l20_nroedital::text, \'\') as l20_nroedital'],
            ['label' => '',                                                                                                                             'name' => 'l20_objeto as l20_objeto_full'],
            ['label' => '',                                                                                                                             'name' => 'l20_mododisputa'],
            ['label' => ['name' => StringHelper::convertToUtf8('Objeto'),           'id' => 'objeto',       'width' => '50%', 'align' => 'left'],       'name' => 'l20_objeto'],
        ];
    }

    public function get(Request $request){
        try{
            $licitacao = $request->query('licitacao');

            if(empty($licitacao)){
                throw new \Exception('Licitação não informada.');
            }

            $oLicitacao = (object)$this->getLicLicitaService->execute((object)[
                'l20_codigo' => $licitacao
            ]);

            if($oLicitacao->status != 200){
                throw new \Exception($oLicitacao->message);
            }

            return response()->json(['success' => true, 'data' => $oLicitacao->data['licitacao']], 200);
        } catch(\Exception $e){
            return response()->json(['success' => false, 'message' => StringHelper::convertToUtf8($e->getMessage())], 500);
        }
    }
    
        public function getLicitacoes(Liclicita $model, Request $request)
    {
        $request = $request->merge([
            'filter' => $request->input('filter', 'l20_instit:' . Session::get('DB_instit')),
            'order' => $request->input('order', 'l20_codigo'),
            'dir' => $request->input('dir', 'desc'),
        ]);

        $query = $model->newQuery();
        $columns = $this->columns($request, $query, $this->columns);
        
        $indices = array_keys($columns, 'l20_objeto');

        foreach ($indices as $indice) {
            unset($columns[$indice]);
        }

        $columns = array_values($columns);

        $this->includeColumns($columns, $query);

        if ($request->input('truncate') == 'false') {
            $query->addSelect(DB::raw("l20_objeto as l20_objeto"));
        } else {
            $query->addSelect(DB::raw("CASE WHEN LENGTH(l20_objeto) > 50 THEN CONCAT(SUBSTRING(l20_objeto, 1, 100), ' ...') ELSE l20_objeto END as l20_objeto"));
        }

        $this->include($request, $query);
        $query->join('licitacao.cflicita', 'liclicita.l20_codtipocom', '=', 'licitacao.cflicita.l03_codigo');
        $this->order($request, $query);
        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());
        $this->filter($query, $request, $this->columns);
        $query->whereIn('l20_licsituacao', [0, 1]);

        return $this->newCollection(
            $query->paginate($show, $page),
            $this->columns
        );
    }

}
