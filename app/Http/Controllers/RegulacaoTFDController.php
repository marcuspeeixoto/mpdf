<?php

namespace App\Http\Controllers;

use App\Repositories\Saude\TFD\DTO\StatusPedidoRegulacaoDTO;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Repositories\Saude\TFD\RegulacaoRepository;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Mpdf\Mpdf;
use Mpdf\MpdfException;


class RegulacaoTFDController extends Controller
{
    protected $regulacaoRepository;

    protected $iInsituicaoBase = 1;
    protected $instituicao;

    protected $selectStatus ;

    public function __construct()
    {
        $this->regulacaoRepository = new RegulacaoRepository();
        $this->instituicao = DB::table('configuracoes.db_config')->where('codigo','=',$this->iInsituicaoBase)->first();
        $this->selectStatus =  [
            new StatusPedidoRegulacaoDTO(3, "Pedidos Agendados"),
            new StatusPedidoRegulacaoDTO(2, "Pedidos SEM Agendamento"),
            new StatusPedidoRegulacaoDTO(4, "Encerradas"),
            new StatusPedidoRegulacaoDTO(1, "Todos Pedidos"),
        ];
    }

    public function index(Request $request)
    {
        $mes = 1;
        $ano = Date::now()->format('Y');
        $procedimentos = $this->regulacaoRepository->getListaProcedimentosRealizados($mes, $ano);
        return view('regulacaotfd.lista-regulacao', ['procedimentos' => $procedimentos, 'instituicao' => $this->instituicao]);
    }

    public function create(Request $request)
    {
        return $this->index($request);
    }


    public function relatorioPedidos(Request $request)
    {

        $selectTiposProcedimentos = $this->regulacaoRepository->getTipoTratamento();
        $selectProcedimentos = $this->regulacaoRepository->getProcedimento();
        $selectEspecialidades = $this->regulacaoRepository->getEspecialidade();
        $selectSituacaoPedido = $this->regulacaoRepository->getSituacaoPedido();

        $selectStatusPedido = $this->selectStatus;

        return view(
            'regulacaotfd.relatorio-pedidos',
            compact('selectTiposProcedimentos', 'selectProcedimentos', 'selectEspecialidades' , 'selectStatusPedido', 'selectSituacaoPedido')
        );
    }

    public function buscaProcedimentos(Request $request)
    {
        $query = $request->query('query', '');
        if (empty($query)) {
            return response()->json([]);
        }
        return response()->json($this->regulacaoRepository->getProcedimentoBucar($query));
    }

    public function buscaEspecialidades(Request $request)
    {
        $query = $request->query('query', '');
        if (empty($query)) {
            return response()->json([]);
        }
        return response()->json($this->regulacaoRepository->getEspecialidadeBucar($query));
    }

    public function buscarPrestadoras(Request $request)
    {

        $query = $request->query('query', '');


        if (empty($query)) {
            return response()->json([]);
        }
        return response()->json($this->regulacaoRepository->getPrestadoras($query));
    }


    /**
     * @throws MpdfException
     * @throws \Throwable
     */
    public function emitirRelatorioPedidos(Request $request)
    {
        try {

            ini_set("pcre.backtrack_limit", "100000000");
            ini_set("memory_limit", "512M");

            $dataInicial = $request->data_inicial;
            $dataFinal   =  $request->data_final;

            $dataAgendamentoInicial = $request->data_inicial_agendamento;
            $dataAgendamentoFinal   =  $request->data_final_agendamento;

            $procedimentos = $this->regulacaoRepository->getListaProcedimentos($dataInicial,
                $dataFinal,
                $request->procedimentos_id ?? null,
                $request->tipoprocedimento ?? null,
                $request->prestadores_id ?? null,
                $request->status_pedido ?? null,
                $dataAgendamentoInicial,
                $dataAgendamentoFinal,
                $request->cgs_id,
                $request->especialidades_id ?? null,
                $request->situacao_pedido ?? null);


            $selectStatusPedido = collect($this->selectStatus)->where('codigo', $request->status_pedido)->first();
            $statusPedido = "Todos os Pedidos";

            if($selectStatusPedido){
                $statusPedido = $selectStatusPedido->descr;
            }

            $html = view('regulacaotfd.relatorios.relatorio-pedidos',
                ['instituicao' => $this->instituicao,
                    'procedimentos' => $procedimentos,
                    'data_inicial' => $dataInicial,
                    'data_final' => $dataFinal,
                    'statusPedido' => $statusPedido])->render();

            $mpdf = new Mpdf(['mode' => 'utf-8', 'format' => 'A4', 'orientation' => 'L']);
            $html = mb_convert_encoding($html, 'UTF-8', 'auto');
            $mpdf->WriteHTML($html);
            return response($mpdf->Output('', 'S'), 200)->header('Content-Type', 'application/pdf');
        } catch (\Exception $e) {
            return response(['responseMessage' => 'Erro ao gerar relatório: '.$e->getMessage()], 500);
        }
    }

    public function buscarMotorista(Request $request)
    {
        try {
            $query = $request->query('query', '');
            if (empty($query)) {
                return response()->json([]);
            }
            return response()->json($this->regulacaoRepository->getMotoristas($query));
        } catch (\Exception $e) {
            return response(['responseMessage' => 'Erro ao gerar relatório: '.$e->getMessage()], 500);
        }
    }
}
