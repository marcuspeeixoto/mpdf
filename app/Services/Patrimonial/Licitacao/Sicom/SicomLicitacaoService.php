<?php

namespace App\Services\Licitacao\Sicom;

use App\Repositories\Patrimonial\Licitacao\Sicom\SicomLicitacaoRepository;
use App\Support\String\StringHelper;
use Carbon\Carbon;
use Yasumi\Yasumi;
use Illuminate\Http\Request;
use Illuminate\Database\Capsule\Manager as DB;
use Exception;

class SicomLicitacaoService
{
    /**
     * @var SicomLicitacaoRepository
     */
    private $sicomLicitacaoRepository;
    private $remessaSicomService;

    public function __construct()
    {
        $this->sicomLicitacaoRepository = new SicomLicitacaoRepository();
        $this->remessaSicomService = new RemessasicomService();
    }

    public function getProcessos($agrupamento)
    {
        // Obter os processos, convertendo os dados para UTF-8
        $processos = StringHelper::convertToUtf8($this->sicomLicitacaoRepository->getProcessos($agrupamento));

        // Obter o ano atual para usar no Yasumi
        $ano = Carbon::now()->year;
        $feriados = Yasumi::create('Brazil', $ano);

        // Obter os feriados como um array de objetos Carbon e converte para array de strings no formato 'Y-m-d'
        $feriados = array_map(function ($feriado) {
            return $feriado->format('Y-m-d');
        }, $feriados->getHolidays());

        // Adicionar campo 'prazo' em cada processo
        foreach ($processos as &$processo) {
            // Verificar se a 'datareferencia' é '-'
            if ($processo->datareferencia == '-') {
                $processo->prazo = '-';
            } else {
                // Converte a 'datareferencia' para um objeto Carbon
                $dataReferencia = Carbon::createFromFormat('d/m/Y', $processo->datareferencia); // Considerando o formato dd/mm/yyyy

                // Calcular o número de dias úteis entre 'datareferencia' e a data atual
                $processo->prazo = $this->calcularDiasUteis($dataReferencia, Carbon::now(), $feriados);
            }
        }

        $criterios = [
            "nenhum" => "prazo",
            "remessa" => "remessa",
            "status" => "codigostatus",
            "data" => "datareferencia",
        ];

        if (isset($criterios[$agrupamento])) {
            usort($processos, function ($a, $b) use ($criterios, $agrupamento) {
                return $b->{$criterios[$agrupamento]} <=> $a->{$criterios[$agrupamento]};
            });
        }

        return $processos;
    }

    public function getRemessa($codigoRemessa){
        return $this->sicomLicitacaoRepository->getRemessa($codigoRemessa);
    }

    public function getRemessas($dataInicial,$dataFinal){
        return collect($this->sicomLicitacaoRepository->getRemessas($dataInicial,$dataFinal));
    }

    private function calcularDiasUteis($dataInicio, $dataFim, $feriados)
    {
        // Inicializa o contador de dias úteis
        $diasUteis = 0;

        // Itera de $dataInicio até $dataFim
        while ($dataInicio <= $dataFim) {
            // Verifica se o dia é útil (não é sábado nem domingo)
            if ($dataInicio->isWeekday()) {
                // Verifica se a data não é um feriado
                $dataStr = $dataInicio->format('Y-m-d');
                if (!in_array($dataStr, $feriados)) {
                    $diasUteis++;
                }
            }

            // Avança para o próximo dia
            $dataInicio->addDay();
        }

        return $diasUteis;
    }

    public function getCodigoRemessa(){

        $codigoRemessa = $this->remessaSicomService->getCodigoRemessa();
        return $codigoRemessa;

    }

    public function validacaoCadastroInicial(Request $request){
        parse_str($request->getContent(), $params);
        $processos = json_decode($params['processos'], true);

        $licitacoes = implode(",", array_map(function($processo) {
            return $processo['l227_licitacao'];
        }, $processos));

        // Validação cadastro inicial
        if(!empty($licitacoes)){
            $validacaoCadastroInicial = DB::select("select l20_codigo,l20_cadinicial from liclicita inner join cflicita on l03_codigo = l20_codtipocom where l20_codigo in ($licitacoes) and l20_cadinicial not in (2,3)");

            // Extrair somente os códigos encontrados
            $licitacoesInvalidas = array_column($validacaoCadastroInicial, "l20_codigo");
            $licitacoesInvalidas = implode(",", $licitacoesInvalidas);

            if (!empty($validacaoCadastroInicial)) {
                throw new Exception("Usuário: Para gerar os arquivos, é necessário realizar o cadastro do edital na rotina Licitação > Procedimentos > Cadastro de Edital > Inclusão, das seguintes licitações [$licitacoesInvalidas].");
            }

        }

    }

    public function validacaoFornecedoresHabilitados(Request $request){
        parse_str($request->getContent(), $params);
        $processos = json_decode($params['processos'], true);

        $licitacoes = array_map(function($processo) {
            return $processo['l227_licitacao'];
        }, $processos);

        $fornecedoresHabilitados = DB::table('liclicita')
            ->join('habilitacaoforn', 'habilitacaoforn.l206_licitacao', '=', 'liclicita.l20_codigo')
            ->whereIn('liclicita.l20_codigo', $licitacoes)
            ->where('liclicita.l20_statusenviosicom', 6)
            ->pluck('l20_codigo')
            ->toArray(); 

        $licitacoesNaoEncontradas = array_diff($licitacoes, $fornecedoresHabilitados);

        if (!empty($licitacoesNaoEncontradas)) {
            $licitacoesStr = implode(", ", $licitacoesNaoEncontradas);

            throw new Exception(
                "Usuário: Nas Licitações [$licitacoesStr] foi utilizada a opção Habilitação antes do Julgamento no campo Inversão de Fases. Para que os arquivos sejam gerados corretamente, será necessário habilitar o(s) fornecedor(es)"
            );
        }
        
    }

    public function validacaoParecer(Request $request)
    {
        parse_str($request->getContent(), $params);
        $processos = json_decode($params['processos'], true);

        // IDs das licitações enviadas
        $licitacoes = array_map(function ($processo) {
            return $processo['l227_licitacao'];
        }, $processos);

        if (empty($licitacoes)) {
            return;
        }

        // Cria placeholders (?, ?, ?)
        $placeholders = implode(',', array_fill(0, count($licitacoes), '?'));

        $resultado = DB::select("
            SELECT liclicita.l20_codigo
            FROM liclicita
            INNER JOIN cflicita 
                ON cflicita.l03_codigo = liclicita.l20_codtipocom
            WHERE cflicita.l03_pctipocompratribunal IN (48,49,50,51,52,53,54,110)
            AND liclicita.l20_statusenviosicom = 1
            AND liclicita.l20_licsituacao = 0
            AND liclicita.l20_codigo IN ($placeholders)
            AND NOT EXISTS (
                SELECT 1
                FROM parecerlicitacao p2
                WHERE p2.l200_licitacao = liclicita.l20_codigo
                    AND p2.l200_tipoparecer = 2
            )
        ", $licitacoes);

        if (!empty($resultado)) {

            // Extrai os códigos das licitações inválidas
            $licitacoesSemParecer = array_map(
                fn ($row) => $row->l20_codigo,
                $resultado
            );

            throw new Exception(
                "Usuário: Para gerar os arquivos das licitações (" .
                implode(', ', $licitacoesSemParecer) .
                "), é necessário cadastrar pelo menos um parecer do tipo 2 - Jurídico - Edital."
            );
        }
    }

    public function salvarRemessa(Request $request){

        parse_str($request->getContent(), $params);
        $processos = json_decode($params['processos'], true);
        $remessa = json_decode($params['remessa'], true);
        $data = $params['dataenvio'];

        $statusMap = ['Abertura Pendente' => "1",'Julgamento Pendente' => "2",'Homologação Pendente' => "3",'Envio Pendente' => "4",'Enviado' => "5",'Habilitação Pendente' => "6"];
        foreach ($processos as $processo) {


            switch ($processo['status']) {
                case $statusMap['Abertura Pendente']:
                    $this->remessaSicomService->salvarAbertura($processo, $remessa,$data);
                    break;

                case $statusMap['Julgamento Pendente']:
                    $this->remessaSicomService->salvarJulgamento($processo, $remessa,$data);
                    break;

                case $statusMap['Homologação Pendente']:
                    $this->remessaSicomService->salvarHomologacao($processo, $remessa,$data);
                    break;

                case $statusMap['Envio Pendente']:
                    $this->remessaSicomService->salvarEnvio($processo, $remessa,$data);
                    break;

                case $statusMap['Habilitação Pendente']:
                    $this->remessaSicomService->salvarHabilitacao($processo, $remessa,$data);
                    break;

                default:

                    break;
            }

            $this->updateStatus($processo);

        }

    }

    public function updateStatus($processo){

        $status = ['Abertura Pendente' => 1,'Julgamento Pendente' => 2,'Homologação Pendente' => 3,'Envio Pendente' => 4,'Enviado' => 5,'Habilitação Pendente' => 6];

        if (isset($processo["l227_licitacao"])) {

            $situacao = ['Em Andamento' => 0,'Julgada' => 1,'Homologação' => 10, 'Adjudicação' => 13];
            $inversao = ['Julgamento Antes da habilitação' => 1, 'Habilitação antes do julgamento' => 2];

            $licitacao = DB::table('licitacao.liclicita')->where('l20_codigo', $processo['l227_licitacao'])->select('l20_statusenviosicom', 'l20_licsituacao', 'l20_inversaofases')->first();
        
            $statusAtual   = $licitacao->l20_statusenviosicom;
            $situacaoAtual = $licitacao->l20_licsituacao;
            $inversaoAtual = $licitacao->l20_inversaofases;

            if($statusAtual == $status['Enviado']) return;

            /* Verificações para status atual 1- Abertura Pendente */

            if (
                $statusAtual   == $status['Abertura Pendente'] &&
                $situacaoAtual == $situacao['Em Andamento'] &&
                $inversaoAtual == $inversao['Julgamento Antes da habilitação']
            ) {
                DB::table('licitacao.liclicita')
                    ->where('l20_codigo', $processo['l227_licitacao'])
                    ->update([
                        'l20_statusenviosicom' => $status['Julgamento Pendente'],
                    ]);
            
                return;
            }
            
            if (
                $statusAtual   == $status['Abertura Pendente'] &&
                $situacaoAtual == $situacao['Em Andamento'] &&
                $inversaoAtual == $inversao['Habilitação antes do julgamento']
            ) {
                DB::table('licitacao.liclicita')
                    ->where('l20_codigo', $processo['l227_licitacao'])
                    ->update([
                        'l20_statusenviosicom' => $status['Habilitação Pendente'],
                    ]);
            
                return;
            }
            

            if (
                $statusAtual == $status['Abertura Pendente'] &&
                in_array($situacaoAtual, [$situacao['Julgada'], $situacao['Adjudicação']]) &&
                in_array($inversaoAtual, [$inversao['Habilitação antes do julgamento'], $inversao['Julgamento Antes da habilitação']])
            ) {
                DB::table('licitacao.liclicita')
                    ->where('l20_codigo', $processo['l227_licitacao'])
                    ->update(['l20_statusenviosicom' => $status['Homologação Pendente'],
                ]);
                return;
            }

            if (
                $statusAtual == $status['Abertura Pendente'] &&
                $situacaoAtual == $situacao['Homologação']  &&
                in_array($inversaoAtual, [$inversao['Habilitação antes do julgamento'], $inversao['Julgamento Antes da habilitação']])
            ) {
                DB::table('licitacao.liclicita')
                    ->where('l20_codigo', $processo['l227_licitacao'])
                    ->update(['l20_statusenviosicom' => $status['Enviado'],
                ]);
                return;
            }

            /* Verificações para status atual 2 - Julgamento Pendente */

            if (
                $statusAtual == $status['Julgamento Pendente'] &&
                in_array($situacaoAtual, [$situacao['Julgada'], $situacao['Adjudicação']]) &&
                $inversaoAtual == $inversao['Julgamento Antes da habilitação']
            ) {
                DB::table('licitacao.liclicita')
                    ->where('l20_codigo', $processo['l227_licitacao'])
                    ->update(['l20_statusenviosicom' => $status['Homologação Pendente'],
                ]);
                return;
            }

            if (
                $statusAtual == $status['Julgamento Pendente'] &&
                in_array($situacaoAtual, [$situacao['Julgada'], $situacao['Adjudicação']]) &&
                $inversaoAtual == $inversao['Habilitação antes do julgamento']
            ) {
                DB::table('licitacao.liclicita')
                    ->where('l20_codigo', $processo['l227_licitacao'])
                    ->update(['l20_statusenviosicom' => $status['Habilitação Pendente'],
                ]);
                return;
            }

            if (
                $statusAtual == $status['Julgamento Pendente'] &&
                $situacaoAtual == $situacao['Homologação']  &&
                $inversaoAtual == $inversao['Julgamento Antes da habilitação']
            ) {
                DB::table('licitacao.liclicita')
                    ->where('l20_codigo', $processo['l227_licitacao'])
                    ->update(['l20_statusenviosicom' => $status['Enviado'],
                ]);
                return;
            }

            /* Verificações para status atual 3 - Homologação Pendente ou 4 - Envio Pendente*/
            
            if( in_array($statusAtual, [$status['Homologação Pendente'], $status['Envio Pendente']]) ){
                DB::table('licitacao.liclicita')
                    ->where('l20_codigo', $processo['l227_licitacao'])
                    ->update(['l20_statusenviosicom' => $status['Enviado'],
                ]);
                return;
            }

            /* Verificações para status atual 6 - Habilitação Pendente */

            if (
                $statusAtual == $status['Habilitação Pendente'] &&
                in_array($situacaoAtual, [$situacao['Em Andamento'],$situacao['Julgada'], $situacao['Adjudicação']]) &&
                $inversaoAtual == $inversao['Habilitação antes do julgamento']
            ) {
                DB::table('licitacao.liclicita')
                    ->where('l20_codigo', $processo['l227_licitacao'])
                    ->update(['l20_statusenviosicom' => $status['Homologação Pendente'],
                ]);
                return;
            }

            if (
                $statusAtual == $status['Habilitação Pendente'] &&
                $situacaoAtual == $situacao['Homologação']  &&
                $inversaoAtual == $inversao['Habilitação antes do julgamento']
            ) {
                DB::table('licitacao.liclicita')
                    ->where('l20_codigo', $processo['l227_licitacao'])
                    ->update(['l20_statusenviosicom' => $status['Enviado'],
                ]);
                return;
            }

        }

        if (isset($processo["l227_adesao"])) {

            $statusAtual = DB::table('sicom.adesaoregprecos')
                ->where('si06_sequencial', $processo["l227_adesao"])
                ->value('si06_statusenviosicom');

            if($statusAtual == $status['Enviado']) return;

            DB::table('sicom.adesaoregprecos')
                ->where('si06_sequencial', $processo["l227_adesao"])
                ->increment('si06_statusenviosicom', 1);
        }
    }

}
