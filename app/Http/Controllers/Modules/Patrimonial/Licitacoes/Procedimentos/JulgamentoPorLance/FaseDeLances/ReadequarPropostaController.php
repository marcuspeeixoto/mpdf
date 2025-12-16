<?php

namespace App\Http\Controllers\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances;

use App\Exceptions\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\JulgamentoException;
use App\Helpers\FileHelper;
use App\Support\String\StringHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\ReadequarProposta\DeletarPropostaRequest;
use App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\ReadequarProposta\SalvarPropostaRequest;
use App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\ReadequarProposta\UploadXlsxRequest;
use App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\ReadequarProposta\VerificarPropostaExistenteRequest;
use App\Models\Patrimonial\Licitacao\Liclicita;
use App\Repositories\Patrimonial\Licitacao\JulgForneRepository;
use App\Repositories\Patrimonial\Licitacao\JulgItemRepository;
use App\Repositories\Patrimonial\Licitacao\JulgLanceRepository;
use App\Repositories\Patrimonial\Licitacao\LicilicitemRepository;
use App\Repositories\Patrimonial\Licitacao\PcorcamforneRepository;
use App\Services\ExcelService;
use App\Services\Patrimonial\Licitacao\LicpropostaService;
use App\Services\Patrimonial\Licitacao\LicpropostavincService;
use App\Services\Patrimonial\Licitacao\Procedimentos\JulgamentoPorLance\FaseDeLancesService;
use App\Services\Patrimonial\Licitacao\Procedimentos\JulgamentoPorLance\ReadequarPropostaService;
use Illuminate\Support\Str;

class ReadequarPropostaController extends Controller
{
    protected $faseDeLancesService;
    protected $licilicitemRepository;
    protected $licpropostavincService;
    protected $licpropostaService;
    protected $pcorcamforneRepository;
    protected $julgitemRepository;
    protected $julgforneRepository;
    protected $julgLanceRepository;
    protected $readequarPropostaService;

    public function __construct(
        FaseDeLancesService $faseDeLancesService, 
        LicilicitemRepository $licilicitemRepository,
        LicpropostavincService $licpropostavincService,
        LicpropostaService $licpropostaService,
        PcorcamforneRepository $pcorcamforneRepository,
        JulgItemRepository $julgitemRepository,
        JulgForneRepository $julgforneRepository,
        JulgLanceRepository $julgLanceRepository,
        ReadequarPropostaService $readequarPropostaService
    )
    {
        $this->faseDeLancesService = $faseDeLancesService;
        $this->licilicitemRepository = $licilicitemRepository;
        $this->licpropostavincService = $licpropostavincService;
        $this->licpropostaService = $licpropostaService;
        $this->pcorcamforneRepository = $pcorcamforneRepository;
        $this->julgitemRepository = $julgitemRepository;
        $this->julgforneRepository = $julgforneRepository;
        $this->julgLanceRepository = $julgLanceRepository;
        $this->readequarPropostaService = $readequarPropostaService;
    }

    /**
     * Exibe a página inicial de readequar proposta.
     *
     * @return \Illuminate\View\View
     */
    public function index($licitacaoCodigo, $numeroLote)
    {
        try {

            $param = $this->faseDeLancesService->obterParametros();

            $fornecedor = $this->pcorcamforneRepository->getSupplierAndTheirDataFromCgmAndStatus($numeroLote);

            if (empty($fornecedor) OR $fornecedor == null) {
    
                $getTheLowestBidLot = $this->licilicitemRepository->getTheLowestBidLot($licitacaoCodigo, $numeroLote, $param->l13_clapercent);
                $rsitensProposta = $this->readequarPropostaService->obterItensDaReadequecaoDeProposta($licitacaoCodigo, $getTheLowestBidLot->pc21_orcamforne, $numeroLote);
                $rsProposta = $this->licpropostavincService->getLicpropostavinc($licitacaoCodigo, $getTheLowestBidLot->pc21_orcamforne);
                $fornecedor = $this->pcorcamforneRepository->getSupplierAndTheirDataFromCgm($rsProposta->l223_fornecedor);

                // Menor proposta
                $menorProposta = $this->licilicitemRepository->getLowestBidWithoutBidding($licitacaoCodigo, $numeroLote);
                $lanceVencedor = round($menorProposta->total_valor, 4);

            } else {
                
                $liclicita = Liclicita::findOrFail($licitacaoCodigo);

                if ($liclicita->l20_mododisputa != 1) {

                    $rsitensProposta = $this->readequarPropostaService->obterItensDaReadequecaoDeProposta($licitacaoCodigo, $fornecedor->pc21_orcamforne, $numeroLote);

                    // Menor proposta
                    $menorProposta = $this->licilicitemRepository->getLowestBidWithoutBidding($licitacaoCodigo, $numeroLote);
                    $lanceVencedor = round($menorProposta->total_valor, 4);

                } else {

                    $rsitensProposta = $this->readequarPropostaService->getItemsFromRequestWithoutProposal($licitacaoCodigo, $fornecedor->pc21_orcamforne, $numeroLote);
                    $lanceVencedor = $fornecedor->l32_lance;

                }
            }

            $array = $rsitensProposta->map(function ($item) {
                return ['orcamitem' => $item->pc22_orcamitem];
            })->toArray();

            $propostaExistente = $this->readequarPropostaService->verificarPropostaExistente($array);

            $temReservado = $rsitensProposta->contains(function ($item) {
                return $item->pc11_reservado === true;
            });

            $data['itens'] = $rsitensProposta;
            $data['temReservado'] = $rsitensProposta->contains(fn($item) => $item->pc11_reservado === true);
            $data['licitacaoCodigo'] = $licitacaoCodigo;
            $data['numeroLoteCodigo'] = $numeroLote;
            $data['fornecedoresDados'] = $fornecedor;
            $data['lanceVencedor'] = $lanceVencedor;
            $data['propostaExistente'] = $propostaExistente;

            return view()->file(base_path('resources/legacy/licitacao/lic_fasedelance005.php'), [
                'data' => $data
            ]);

        } catch (JulgamentoException $e) {

            return response()->json(['error' => StringHelper::convertToUtf8($e->getMessage())], 400);

        } catch (\Exception $e) {

            return response()->json(['error' => 'Erro inesperado.'], 500);

        }   
    }

    /**
     * Obtém os itens da readequação da proposta com base nos parâmetros fornecidos.
     *
     * - Recebe o código da licitação, código do fornecedor e código do lote.
     * - Chama o serviço `readequarPropostaService` para obter os itens da readequação da proposta.
     * - Retorna os itens obtidos como resposta JSON com o status HTTP 200.
     *
     * @param string $codigoLicitacao O código da licitação.
     * @param string $codigoOrcamforne O código do fornecedor (orçamento).
     * @param string $codigoLote O código do lote.
     * 
     * @return \Illuminate\Http\JsonResponse A resposta JSON com os itens da proposta.
     */
    public function obterItensDaReadequecaoDeProposta($codigoLicitacao, $codigoOrcamforne, $codigoLote)
    {

        $liclicita = Liclicita::findOrFail($codigoLicitacao);

        if ($liclicita->l20_mododisputa != 1) {
            $rsitensProposta = $this->readequarPropostaService->obterItensDaReadequecaoDeProposta($codigoLicitacao, $codigoOrcamforne, $codigoLote);
        } else {
            $rsitensProposta = $this->readequarPropostaService->getItemsFromRequestWithoutProposal($codigoLicitacao, $codigoOrcamforne, $codigoLote);
        }

        return response()->json([
            'itensProposta' => $rsitensProposta,
        ], 200);
    }

    /**
     * Verifica se uma proposta existente já foi cadastrada com base nos itens fornecidos.
     *
     * - Valida os dados recebidos na requisição usando o `VerificarPropostaExistenteRequest`.
     * - Extrai a lista de itens da proposta e verifica se a proposta já existe, consultando o serviço `readequarPropostaService`.
     * - Se a proposta existir, retorna os dados da proposta.
     * - Se ocorrer um erro, retorna uma resposta com o erro apropriado.
     *
     * @param VerificarPropostaExistenteRequest $request A requisição que contém os dados para verificar a proposta.
     * 
     * @return \Illuminate\Http\JsonResponse A resposta JSON com a proposta ou uma mensagem de erro.
     */
    public function verificarPropostaExistente(VerificarPropostaExistenteRequest $request)
    {
        $validated = $request->validated();
        
        try {
            
            $orcamItens = array_column($validated['itens'], 'orcamitem');
            $proposta = $this->readequarPropostaService->verificarPropostaExistente($orcamItens);

            return response()->json([
                'message' => 'Verificado com sucesso.',
                'proposta' => $proposta,
            ], 200);
            
        } catch (JulgamentoException $e) {

            return response()->json(['error' => StringHelper::convertToUtf8($e->getMessage())], 400);

        } catch (\Exception $e) {

            return response()->json(['error' => 'Erro inesperado.'], 500);

        }   
    }

    /**
     * Salva uma proposta com os dados fornecidos na requisição.
     *
     * - Valida os dados recebidos utilizando o `SalvarPropostaRequest`.
     * - Chama o serviço `readequarPropostaService` para salvar a proposta com os dados validados.
     * - Retorna uma resposta com o resultado da operação ou uma mensagem de erro, dependendo do caso.
     *
     * @param SalvarPropostaRequest $request A requisição contendo os dados necessários para salvar a proposta.
     * 
     * @return \Illuminate\Http\JsonResponse A resposta JSON com a proposta salva ou uma mensagem de erro.
     */
    public function salvarProposta(SalvarPropostaRequest $request)
    {
        $validated = $request->validated();

        try {

            $salvar = $this->readequarPropostaService->salvarProposta($validated['licitacao'], $validated['lote'], $validated['orcamforne'], $validated['itens']);

            return response()->json([
                'message' => StringHelper::convertToUtf8('Readequeção de proposta salva com sucesso.'),
                'salvar' => $salvar,
            ], 200);

        } catch (JulgamentoException $e) {

            return response()->json(['error' => StringHelper::convertToUtf8($e->getMessage())], 400);

        } catch (\Exception $e) {

            return response()->json(['error' => 'Erro inesperado.'], 500);

        }   
    }

    /**
     * Deleta uma proposta com base nos itens fornecidos na requisição.
     *
     * - Valida os dados recebidos utilizando o `DeletarPropostaRequest`.
     * - Chama o serviço `readequarPropostaService` para deletar a proposta com os itens fornecidos.
     * - Retorna uma resposta com o resultado da operação ou uma mensagem de erro, dependendo do caso.
     *
     * @param DeletarPropostaRequest $request A requisição contendo os itens da proposta a ser deletada.
     * 
     * @return \Illuminate\Http\JsonResponse A resposta JSON com o resultado da exclusão ou uma mensagem de erro.
     */
    public function deletarProposta(DeletarPropostaRequest $request)
    {
        $validated = $request->validated();

        try {

            $salvar = $this->readequarPropostaService->deletarProposta($validated['itens'], $validated['lote']);

            return response()->json([
                'message' => StringHelper::convertToUtf8('Readequeção de proposta deletada com sucesso.'),
                'salvar' => $salvar,
            ], 200);

        } catch (JulgamentoException $e) {

            return response()->json(['error' => StringHelper::convertToUtf8($e->getMessage())], 400);

        } catch (\Exception $e) {

            return response()->json(['error' => 'Erro inesperado.'], 500);

        }   
    }

    /**
     * Faz o upload de um arquivo XLSX, sanitiza o nome e move para um diretório temporário.
     * Valida o arquivo, gera um nome único e chama `importarItens` para processá-lo.
     * Retorna erro em caso de falha no upload ou movimentação do arquivo.
     *
     * @param UploadXlsxRequest $request Requisição com o arquivo enviado.
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response Resposta do processamento.
     */
    public function uploadXlsx(UploadXlsxRequest $request)
    {
        $validated = $request->validated();
        $caminhoCompletoArquivo = null;

        try {

            $file = $request->file('xlsx_file');
            
            $originalName = $file->getClientOriginalName();
            $sanitizedName = FileHelper::sanitizeFileName($originalName);
            
            $filename = 'uploaded_' . time() . '_' . $sanitizedName;
            
            $filename = Str::slug(pathinfo($filename, PATHINFO_FILENAME), '_') . '.' . $file->getClientOriginalExtension();
                        
            $file->move(base_path('tmp'), $filename);

            $caminhoCompletoArquivo = base_path('tmp/' . $filename);
            
            if (!file_exists($caminhoCompletoArquivo)) {
                throw new \Exception("Arquivo não foi movido corretamente: {$caminhoCompletoArquivo}");
            }

            $result = $this->importarItens($caminhoCompletoArquivo);
            
            // Remove o arquivo após processamento bem-sucedido
            $this->removeTemporaryFile($caminhoCompletoArquivo);
            
            return $result;
            
        } catch (\Exception $e) {

            // Remove o arquivo em caso de erro
            if ($caminhoCompletoArquivo) {
                $this->removeTemporaryFile($caminhoCompletoArquivo);
            }

            return response()->json([
                'success' => false,
                'message' => 'Erro no upload: ' . $e->getMessage()
            ], 500);

        }
    }

    /**
     * Importa os dados de um arquivo XLSX e os processa.
     * Extrai informações do fornecedor, formata o CNPJ e processa os itens da planilha.
     * Divide os dados em lotes para otimizar o processamento.
     * Retorna erro específico ou inesperado, conforme necessário.
     *
     * @param string $caminhoCompletoArquivo Caminho do arquivo XLSX.
     * @return \Illuminate\Http\JsonResponse Resposta do processamento.
     */
    private function importarItens($caminhoCompletoArquivo)
    {
        try {

            $excelService = new ExcelService();

            $aDadosImportar = [];
            $aDadosPlanilha = $excelService->importFile($caminhoCompletoArquivo);

            $aDadosPlanilhaFilter = collect($aDadosPlanilha)
                    ->map(fn($item) => is_array($item) ? array_filter($item) : $item)
                    ->filter()
                    ->toArray();

            $codigoLicitacao = $this->extractNumber($aDadosPlanilhaFilter[1]['A']);
            $codigoProposta = $aDadosPlanilhaFilter[2]['B'];
            $codigoLote = $aDadosPlanilhaFilter[3]['B'];
            $codigoFornecedor = $aDadosPlanilhaFilter[4]['B'];
            $cnpjFormatado = $aDadosPlanilhaFilter[5]['B'];
            $razaoSocialFormatado = $aDadosPlanilhaFilter[6]['B'];

            // Usando preg_replace para remover todos os caracteres não numéricos
            $cnpj = preg_replace('/\D/', '', $cnpjFormatado);

            $itens = $this->extractItemsAuto($aDadosPlanilhaFilter);

            return response()->json([
                'licitacao' => $codigoLicitacao,
                'proposta' => $codigoProposta,
                'lote' => $codigoLote,
                'fornecedor' => $codigoFornecedor,
                'cnpj' => $cnpj,
                'razao_social' => $razaoSocialFormatado,
                'itens' => $itens,
            ], 200);

        } catch (JulgamentoException $e) {

            return response()->json(['error' => StringHelper::convertToUtf8($e->getMessage())], 400);

        } catch (\Exception $e) {

            return response()->json(['error' => 'Erro inesperado.'], 500);

        }   
    }

    /**
     * Remove arquivo temporário de forma segura
     *
     * @param string $filePath Caminho do arquivo a ser removido
     * @return void
     */
    private function removeTemporaryFile($filePath)
    {
        try {
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        } catch (\Exception $e) {
            throw new \Exception("Falha ao remover arquivo temporário: {$filePath}");
        }
    }

    /**
     * Extrai e estrutura itens de um array bidimensional com base em um cabeçalho identificado automaticamente.
     *
     * Esta função busca no array a linha que contém o cabeçalho (identificado quando a coluna 'A' contém a palavra 'Ordem').
     * A partir desse cabeçalho, a função cria um mapeamento automático entre as colunas e nomes de campos,
     * convertendo os nomes dos cabeçalhos em slugs (formato padronizado com underscores).
     *
     * Em seguida, a função percorre as linhas subsequentes, coletando apenas as que representam itens válidos:
     * - O processamento para quando encontrar uma linha cuja coluna 'H' contenha a palavra 'TOTAL'.
     * - Apenas linhas cuja coluna 'A' seja numérica são consideradas itens válidos.
     *
     * Cada item extraído é transformado em um array associativo com os campos mapeados, organizados e retornados em uma coleção reindexada.
     *
     * @param array $array Array de dados bidimensional (por exemplo, planilha convertida em array).
     * @return array Lista de itens estruturados, cada um como um array associativo com nomes de campos derivados do cabeçalho.
     */
    private function extractItemsAuto($array) {
        $collection = collect($array);
        
        // Encontrar cabeçalho
        $headerIndex = $collection->search(fn($row) => ($row['A'] ?? '') === 'Ordem');
        if ($headerIndex === false) return [];
        
        $headers = $collection[$headerIndex];
        
        // Criar mapeamento automático baseado nos cabeçalhos encontrados
        $fieldMap = collect($headers)
            ->filter() // Remove vazios
            ->mapWithKeys(fn($value, $key) => [$key => Str::slug($value, '_')])
            ->toArray();
        
        return $collection
            ->slice($headerIndex)
            ->takeWhile(fn($row) => !str_contains($row['H'] ?? '', 'TOTAL'))
            ->filter(fn($row) => is_numeric($row['A'] ?? ''))
            ->map(fn($row) => collect($fieldMap)->mapWithKeys(fn($field, $col) => 
                [$field => $row[$col] ?? '']
            )->toArray())
            ->values()
            ->toArray();
    }

    /**
     * Extrai um número inteiro localizado no final de uma string.
     *
     * Esta função utiliza uma expressão regular para buscar um ou mais dígitos 
     * consecutivos que estejam no final do texto fornecido. Se um número for encontrado, 
     * ele será retornado. Caso contrário, a função retorna null.
     *
     * @param string $text A string de entrada da qual se deseja extrair o número final.
     * @return int|null O número inteiro extraído do final da string ou null se nenhum número for encontrado.
     */
    private function extractNumber($text) {
        preg_match('/(\d+)$/', $text, $matches);
        return $matches[1] ?? null;
    }
}
