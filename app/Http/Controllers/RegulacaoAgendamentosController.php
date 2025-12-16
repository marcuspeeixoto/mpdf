<?php

namespace App\Http\Controllers;

use App\Models\Configuracoes\DbConfig;
use Illuminate\Http\Request;
use App\Repositories\Saude\TFD\RegulacaoRepository;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;


class RegulacaoAgendamentosController extends Controller
{
    protected $regulacaoRepository;

    protected $iInsituicaoBase = 1;
    protected $instituicao;

    public function __construct()
    {
        $this->regulacaoRepository = new RegulacaoRepository();
        $this->instituicao = DB::table('configuracoes.db_config')->where('codigo','=',$this->iInsituicaoBase)->first();
    }

    public function index(Request $request)
    {
        return view('regulacaotfd.acesso-agendamento', [ 'instituicao' => $this->instituicao]);
    }

    public function consulta(Request $request)
    {
        $cpf = $request->cpf;
        $data_nacimento = $request->data_nascimento;
        $procedimentos = $this->regulacaoRepository->consultaPedido($cpf, $data_nacimento);
        return view('regulacaotfd.consulta-agendamento', ['procedimentos' => $procedimentos, 'instituicao' => $this->instituicao]);
    }

    public function gerarPedido(Request $request)
    {
        $pedido = $this->regulacaoRepository->emitirPedido($request->dl_pedido);
        $html = view('regulacaotfd.pedido', [ 'oDados' => $pedido, 'oDadosInstit' => $this->instituicao])->render();
        $mpdf = new Mpdf(['mode' => 'utf-8', 'format' => 'A4']);
        $mpdf->WriteHTML($html);
        return response($mpdf->Output('', 'S'), 200)->header('Content-Type', 'application/pdf');
    }


    public function regular(Request $request)
    {
        return view('regulacaotfd.regular-pedidos', [ 'instituicao' => $this->instituicao]);
    }
}
