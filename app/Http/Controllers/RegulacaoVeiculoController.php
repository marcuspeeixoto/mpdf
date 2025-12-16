<?php

namespace App\Http\Controllers;

use App\Repositories\Saude\TFD\DTO\StatusPedidoRegulacaoDTO;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Repositories\Saude\TFD\RegulacaoVeiculoRepository;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;
use Mpdf\MpdfException;


class RegulacaoVeiculoController extends Controller
{
    protected $regulacaoRepository;

    protected $iInsituicaoBase = 1;
    protected $instituicao;

    protected $selectStatus ;

    public function __construct()
    {
        $this->regulacaoRepository = new RegulacaoVeiculoRepository();
        $this->instituicao = DB::table('configuracoes.db_config')->where('codigo','=',$this->iInsituicaoBase)->first();
        $this->selectStatus =  [
            new StatusPedidoRegulacaoDTO(3, "Pedidos Agendados"),
            new StatusPedidoRegulacaoDTO(2, "Pedidos SEM Agendamento"),
            new StatusPedidoRegulacaoDTO(1, "Todos Pedidos"),
        ];
    }

    public function index(Request $request)
    {
        $selectTiposProcedimentos = $this->regulacaoRepository->getTipoTratamento();
        $selectProcedimentos = $this->regulacaoRepository->getProcedimento();
        $selectEspecialidades = $this->regulacaoRepository->getEspecialidade();
        $selectStatusPedido = $this->selectStatus;
        $query = $request->query();
        $selectVeiculos = $this->regulacaoRepository->getListaVeiculos($query);
        $veiculosSaidas = $this->regulacaoRepository->getSaidasVeiculosAtivas($query);
        $veiculosSaidas->appends($request->except('page'));
        if ($request->ajax()) {
            return view('components.table-partials.table-body', [
                'headers'=>[
                    ['label' => '#', 'field' => 'tf18_i_codigo'],
                    ['label' => 'Placa', 'field' => 've01_placa'],
                    ['label' => 'Modelo', 'field' => 've22_descr'],
                    ['label' => 'Data Saída', 'field' => 'tf18_d_datasaida'],
                    ['label' => 'Destino', 'field' => 'destino'],
                    ['label' => 'Capacidade', 'field' => 've01_quantcapacidad'],
                    ['label' => 'Ocupadas', 'field' => 'total_passageiros'],
                    ['label' => 'Vagas Livres', 'field' => 'vagas_livres'],
                ],
                'dados'=> $veiculosSaidas,
                'filters'=> [
                    ['label' => 'Placa', 'name' => 'placa', 'type' => 'text', 'placeholder' => 'Buscar placa'],
                    ['label' => 'Data Saída', 'name' => 'datasaida', 'type' => 'date', 'placeholder' => 'Buscar data saída'],
                    ['label' => 'Paciente', 'name' => 'paciente', 'type' => 'text', 'placeholder' => 'Buscar por paciente'],
                ],
                'actions' =>  [
                    ['type' => 'list-modal', 'label' => 'Passageiros', 'route' => 'regulacao.veiculos.passageiros', 'param' => 'tf18_i_codigo', 'class' => 'info'],
                    ['type' => 'link', 'label' => 'Editar', 'route' => 'regulacao.veiculo.destinos.edit', 'param' => 'tf18_i_codigo', 'class' => 'warning'],
                    ['type' => 'button', 'label' => 'Excluir', 'route' => 'regulacao.veiculos.viagens.delete', 'param' => 'tf18_i_codigo', 'method' => 'DELETE', 'class' => 'danger', 'confirm' => 'Deseja realmente excluir esta viagem?'],
                ],
                'linkPaginacao' => route('regulacao.veiculos.lista'),
                'abaTabela' => 'abaVeiculos'

            ]);
        }

        return view(
            'regulacaotfd.veiculo.index',
            compact('selectTiposProcedimentos', 'selectProcedimentos', 'selectEspecialidades' , 'selectStatusPedido', 'selectVeiculos', 'veiculosSaidas')
        );
    }

    public function create(Request $request)
    {
        return $this->index($request);
    }

    public function listaSaidas(Request $request)
    {
        $selectTiposProcedimentos = $this->regulacaoRepository->getTipoTratamento();
        $selectProcedimentos = $this->regulacaoRepository->getProcedimento();
        $selectEspecialidades = $this->regulacaoRepository->getEspecialidade();
        $selectStatusPedido = $this->selectStatus;
        $query = $request->query();
        $selectVeiculos = $this->regulacaoRepository->getListaVeiculos($query);
        $veiculosSaidas = $this->regulacaoRepository->getSaidasVeiculosAtivas($query);

        $veiculosSaidas->appends($request->except('page'));
        if ($request->ajax()) {
            return view('components.table-partials.table-body', [
                'headers'=>[
                    ['label' => '#', 'field' => 'tf18_i_codigo'],
                    ['label' => 'Placa', 'field' => 've01_placa'],
                    ['label' => 'Modelo', 'field' => 've22_descr'],
                    ['label' => 'Data Saída', 'field' => 'tf18_d_datasaida'],
                    ['label' => 'Destino', 'field' => 'destino'],
                    ['label' => 'Capacidade', 'field' => 've01_quantcapacidad'],
                    ['label' => 'Ocupadas', 'field' => 'total_passageiros'],
                    ['label' => 'Vagas Livres', 'field' => 'vagas_livres'],
                ],
                'dados'=> $veiculosSaidas,
                'filters'=> [
                    ['label' => 'Placa', 'name' => 'placa', 'type' => 'text', 'placeholder' => 'Buscar placa'],
                    ['label' => 'Data Saída', 'name' => 'datasaida', 'type' => 'date', 'placeholder' => 'Buscar data saída'],
                    ['label' => 'Paciente', 'name' => 'paciente', 'type' => 'text', 'placeholder' => 'Buscar por paciente'],
                ],
                'actions' =>  [
                    ['type' => 'list-modal', 'label' => 'Passageiros', 'route' => 'regulacao.veiculos.passageiros', 'param' => 'tf18_i_codigo', 'class' => 'info'],
                    ['type' => 'link', 'label' => 'Editar', 'route' => 'regulacao.veiculo.destinos.edit', 'param' => 'tf18_i_codigo', 'class' => 'warning'],
                    ['type' => 'button', 'label' => 'Excluir', 'route' => 'regulacao.veiculos.viagens.delete', 'param' => 'tf18_i_codigo', 'method' => 'DELETE', 'class' => 'danger', 'confirm' => 'Deseja realmente excluir esta viagem?'],

                ],
                'linkPaginacao' => route('regulacao.veiculos.lista'),
                'abaTabela' => 'abaVeiculos'
            ]);
        }

        return view(
            'regulacaotfd.veiculo.lista',
            compact('selectTiposProcedimentos', 'selectProcedimentos', 'selectEspecialidades' , 'selectStatusPedido', 'selectVeiculos' , 'veiculosSaidas')
        );
    }

    public function saidas(Request $request)
    {
        $selectTiposProcedimentos = $this->regulacaoRepository->getTipoTratamento();
        $selectProcedimentos = $this->regulacaoRepository->getProcedimento();
        $selectEspecialidades = $this->regulacaoRepository->getEspecialidade();
        $selectStatusPedido = $this->selectStatus;

        $query = $request->query();

        $selectVeiculos = $this->regulacaoRepository->getListaVeiculos($query);
        $veiculosSaidas = $this->regulacaoRepository->buscarSaidas($query);

        $dados = $query->paginate(10);

        if ($request->ajax()) {
            return view('components.table-partials.table-body', [
                'headers' => [
                    ['label' => 'Placa', 'field' => 'placa'],
                    ['label' => 'Modelo', 'field' => 'modelo'],
                ],
                'dados' => $dados,
                'actions' => [
                    ['label' => 'Editar', 'url' => 'veiculos.edit', 'param' => 'id']
                ]
            ]);
        }
        return view(
            'regulacaotfd.veiculo.lista',
            compact('selectTiposProcedimentos', 'selectProcedimentos', 'selectEspecialidades' , 'selectStatusPedido', 'selectVeiculos' , 'veiculosSaidas')
        );
    }

    public function buscarDestinos(Request $request)
    {
        $query = $request->query('query', '');
        if (empty($query)) {
            return response()->json([]);
        }
        return response()->json($this->regulacaoRepository->getDestinos($query));
    }


    public function buscarCGS(Request $request)
    {
        $query = $request->query('query', '');
        if (empty($query)) {
            return response()->json([]);
        }
        return response()->json($this->regulacaoRepository->getCGS($query));
    }

    public function cgsLista(Request $request)
    {
        return view(
            'regulacaotfd.relatorio-cgs'
        );
    }

    public function emitirRelatorioCGS(Request $request)
    {
        try {
            ini_set("pcre.backtrack_limit", "1000000000");
            ini_set("memory_limit", "1048M");
            $cgs = $this->regulacaoRepository->getListacgs($request->cgs_id);
            $html = view('regulacaotfd.relatorios.relatorio-cgs', ['instituicao' => $this->instituicao, 'cgs' => $cgs])->render();
            $mpdf = new Mpdf(['mode' => 'utf-8', 'format' => 'A4']);
            $html = mb_convert_encoding($html, 'UTF-8', 'auto');
            $mpdf->WriteHTML($html);
            return response($mpdf->Output('', 'S'), 200)->header('Content-Type', 'application/pdf');
        } catch (\Exception $e) {
            return response(['responseMessage' => 'Erro ao gerar relatório: '.$e->getMessage()], 500);
        }
    }
}
