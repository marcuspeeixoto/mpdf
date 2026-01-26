<?php

namespace App\Http\Controllers\Modules\Patrimonial\Contratos\Procedimentos\AtribuicaoDeResponsaveis;

use App\Http\Controllers\DataGridController;
use App\Http\Requests\Modules\Patrimonial\Contratos\Procedimentos\AtribuicaoDeResponsaveis\StoreAcordoResponsavelRequest;
use App\Http\Requests\Modules\Patrimonial\Contratos\Procedimentos\AtribuicaoDeResponsaveis\UpdateAcordoResponsavelRequest;
use App\Models\Acordo;
use App\Models\AcordoResponsavel;
use App\Models\Cgm;
use App\Services\Patrimonial\Licitacao\Procedimentos\JulgamentoPorLance\FaseDeLancesService;
use App\Support\String\StringHelper;
use App\Traits\ValidatesControllerProperties;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AtribuicaoDeResponsaveisController extends DataGridController
{
    use ValidatesControllerProperties;

    private $columns;
    private $columnsCgms;

    /**
     * Construtor do controller para injeção de dependência do JulgamentoService.
     *
     * @param FaseDeLancesService $faseDeLancesService
     */
    public function __construct()
    {
        $this->columns = [
            ['label' => ['name' => StringHelper::convertToUtf8('Sequencial'),           'id' => 'codigo',           'width' => '7%',  'align' => 'center'],    'name' => 'ac16_sequencial'],
            ['label' => ['name' => StringHelper::convertToUtf8('Numeração'),            'id' => 'numeracao',        'width' => '13%', 'align' => 'center'],    'name' => 'ac16_numero'],
            ['label' => ['name' => StringHelper::convertToUtf8('Fornecedor'),           'id' => 'fornecedor',       'width' => '20%', 'align' => 'center'],    'name' => 'z01_numcgm'],
            ['label' => ['name' => StringHelper::convertToUtf8('Objeto'),               'id' => 'objeto',           'width' => '40%', 'align' => 'left'],      'name' => 'ac16_objeto'],
            ['label' => ['name' => StringHelper::convertToUtf8('Valor'),                'id' => 'valor',            'width' => '10%', 'align' => 'center'],    'name' => 'ac16_valor'],
            ['label' => ['name' => StringHelper::convertToUtf8('Data da Assinatura'),   'id' => 'dataDaAssinatura', 'width' => '10%', 'align' => 'center'],    'name' => 'ac16_dataassinatura'],
        ];

        $this->columnsCgms = [
            ['label' => ['name' => 'NumCgm',                                            'width' => '5%',  'align' => 'center'],         'name' => "cgm.z01_numcgm as z01_numcgm"],
            ['label' => ['name' => StringHelper::convertToUtf8('Nome/Razão Social'),    'width' => '20%', 'align' => 'center'],         'name' => "z01_nome"],
            ['label' => ['name' => 'CPF',                                               'width' => '7%',  'align' => 'center'],         'name' => "z01_cgccpf"],
            ['label' => ['name' => StringHelper::convertToUtf8('Endereço'),             'width' => '12%', 'align' => 'center'],         'name' => "z01_ender"],
            ['label' => ['name' => StringHelper::convertToUtf8('Município'),            'width' => '10%', 'align' => 'center'],         'name' => "z01_munic"],
            ['label' => ['name' => 'UF',                                                'width' => '5%',  'align' => 'center'],         'name' => "z01_uf"],
            ['label' => ['name' => 'CEP',                                               'width' => '5%',  'align' => 'center'],         'name' => "z01_cep"],
            ['label' => ['name' => 'Email',                                             'width' => '10%', 'align' => 'left'],           'name' => "z01_email"],
        ];

        $this->validateRequiredProperties();
    }

    /**
     * Exibe a página principal de Fase de Lances.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $contratos = Acordo::select(
                'cgm.z01_numcgm as id'
            )
            ->addSelect(DB::raw("CONCAT(z01_numcgm, ' - ', z01_nome, ' - ', z01_cgccpf) AS name"))
            ->join('cgm', 'cgm.z01_numcgm', '=', 'acordo.ac16_contratado')
            ->where('ac16_instit', Session::get('DB_instit'))
            ->orderBy('cgm.z01_numcgm', 'asc')
            ->limit(20)
            ->get()
            ->toArray();

        return view()->file(base_path('resources/legacy/acordo/aco1_atribuicaoderesponsaveis001.php'), [
            "columns" => $this->columns,
            "columnsCgms" => $this->columnsCgms,
            "contratos" => $contratos
        ]);
    }
    
    /**
     * Recupera os dados de um contrato (Acordo) com base no código informado.
     * Retorna um objeto JSON contendo os detalhes do contrato ou uma mensagem
     * de erro caso não seja possível localizar as informações solicitadas.
     */
    public function getContract(Request $request)
    {
        try {
            $acordoCodigo = $request->query('acordo');

            if (empty($acordoCodigo)) {
                throw new \Exception(
                    'O código do acordo não foi informado.'
                );
            }

            $instituicao = Session::get('DB_instit');

            $oAcordo = Acordo::where('ac16_sequencial', $acordoCodigo)
                ->join('protocolo.cgm', 'acordo.ac16_contratado', '=', 'cgm.z01_numcgm')
                ->join('acordos.acordosituacao', 'acordo.ac16_acordosituacao', '=', 'acordosituacao.ac17_sequencial')
                ->where('ac16_instit', $instituicao)
                ->where('situacao.ac17_ativo', 1)
                ->first();

            if (!$oAcordo) {
                throw new \Exception(
                    'Nenhum contrato correspondente foi encontrado para o codigo informado.'
                );
            }

            return response()->json([
                'message' => StringHelper::convertToUtf8('Contrato localizado com sucesso.'),
                'data' => $oAcordo
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'error' => StringHelper::convertToUtf8($e->getMessage())
            ], 400);
        }
    }

    /**
     * Retorna os contratos para preenchimento do datagrid, aplicando filtros,
     * ordenação, paginação e formatações específicas de exibição.
     */
    public function getDatagridContracts(Acordo $model, Request $request): JsonResource
    {
        // Configura parâmetros padrão
        $request = $request->merge([
            'filter' => $request->input('filter', 'ac16_instit:' . Session::get('DB_instit')),
            'order'  => $request->input('order', 'ac16_sequencial'),
            'dir'    => $request->input('dir', 'desc'),
        ]);

        // Inicia a query
        $query = $model->newQuery();

        // Obtém as colunas e remove índices indesejados
        $columns = $this->columns($request, $query, $this->columns);

        // Inclui colunas básicas
        $this->includeColumns($columns, $query);

        // Formatações específicas de exibição
        $query->addSelect([
            DB::raw("CONCAT(ac16_numero, '/', ac16_anousu) AS ac16_numero"),
            DB::raw("CONCAT(z01_numcgm, ' - ', z01_nome, ' - ', z01_cgccpf) AS z01_numcgm"),
            DB::raw("
                CASE 
                    WHEN ac16_dataassinatura IS NOT NULL 
                        THEN TO_CHAR(ac16_dataassinatura, 'DD/MM/YYYY') 
                    ELSE 'Sem Data'
                END AS ac16_dataassinatura
            "),
        ]);

        // Inclui filtros adicionais definidos por outras funções internas
        $this->include($request, $query);

        // Relacionamento com CGM
        $query->join(
            'protocolo.cgm',
            'acordo.ac16_contratado',
            '=',
            'cgm.z01_numcgm'
        );
        
        $query->join(
            'acordos.acordosituacao',
            'acordo.ac16_acordosituacao',
            '=',
            'acordosituacao.ac17_sequencial'
        );

        $query->where('ac17_ativo', true);

        // Ordenação
        $this->order($request, $query);

        // Paginação
        $page = (int) $request->query('page', 1);
        $show = (int) $request->query('show', $query->getModel()->getPerPage());

        // Filtro
        $this->filter($query, $request, $this->columns);

        // Retorno final formatado
        return $this->newCollection(
            $query->paginate($show, ['*'], 'page', $page),
            $this->columns
        );
    }

    /**
     * Retorna uma lista resumida de contratos para autocomplete ou filtros.
     * O resultado é limitado a 20 itens e filtrado pelo número ou ano.
     */
    public function getContracts(Request $request)
    {
        try {

            $q = trim($request->query('q', ''));

            if ($q === '') {
                throw new \Exception(
                    'O filtro de pesquisa não foi informado.'
                );
            }

            $instituicao = Session::get('DB_instit');

            $contratos = Acordo::select(
                    'acordo.ac16_sequencial as id',
                    DB::raw("CONCAT(ac16_numero, '/', ac16_anousu) AS name")
                )
                ->join('acordos.acordosituacao', 'acordo.ac16_acordosituacao', '=', 'acordosituacao.ac17_sequencial')
                ->where('ac16_instit', $instituicao)
                ->where('ac17_ativo', true)
                ->where(function ($query) use ($q) {
                    $query->where('acordo.ac16_numero', 'ILIKE', "%{$q}%")
                        ->orWhere('acordo.ac16_anousu', 'ILIKE', "%{$q}%");
                })
                ->orderBy('acordo.ac16_sequencial', 'asc')
                ->limit(20)
                ->get();

            if ($contratos->isEmpty()) {
                return response()->json([
                    'data' => [],
                    'message' => StringHelper::convertToUtf8('Nenhum contrato encontrado para o filtro informado.')
                ], 200);
            }

            return response()->json([
                'message' => StringHelper::convertToUtf8('Contratos recuperados com sucesso.'),
                'data' => $contratos
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'error' => StringHelper::convertToUtf8($e->getMessage())
            ], 400);
        }
    }

    /**
     * Retorna os dados de um CGM com CPF válido (11 dígitos) baseado no código informado.
     */
    public function getCgm(Request $request)
    {
        try {
            $cgmCodigo = trim($request->query('cgm', ''));

            if ($cgmCodigo === '') {
                throw new \Exception(
                    'O código do CGM não foi informado.'
                );
            }

            $oCgm = Cgm::where('z01_numcgm', $cgmCodigo)
                ->whereRaw("char_length(trim(z01_cgccpf)) = 11")
                ->first();

            if (!$oCgm) {
                throw new \Exception(
                    'Nenhum registro de CGM válido foi encontrado.'
                );
            }
            
            return response()->json([
                'message' => StringHelper::convertToUtf8('CGM encontrado com sucesso.'),
                'data' => $oCgm
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'error' => StringHelper::convertToUtf8($e->getMessage())
            ], 400);
        }
    }

    /**
     * Retorna os registros de CGM (com CPF válido) para uso em datagrid,
     * aplicando filtros, ordenação, paginação e formatação de campos.
     */
    public function getDatagridCgms(Cgm $model, Request $request)
    {
        // Inicia query
        $query = $model->newQuery();

        // Obtém colunas dinamicamente
        $columnsNames = $this->columns($request, $query, $this->columnsCgms);
        $this->includeColumns($columnsNames, $query);

        // CPF válido (11 dígitos)
        $query->whereRaw("char_length(trim(z01_cgccpf)) = 11");

        // Ordenação
        $this->order($request, $query);

        // Paginação
        $page = (int) $request->query('page', 1);
        $show = (int) $request->query('show', $query->getModel()->getPerPage());

        // Filtro
        $this->filter($query, $request, $this->columnsCgms);

        // Paginação final
        $collection = $query->paginate($show, ['*'], 'page', $page);

        // Formatação dos dados (CPF + campos vazios)
        $collection->getCollection()->transform(function ($item) {

            // Formata CPF
            $documento = StringHelper::formatarDocumento($item->z01_cgccpf);
            $item->z01_cgccpf = $documento['formatado'];

            // Lista de campos que devem receber '-' caso vazios
            $camposFallback = [
                'z01_ender',
                'z01_munic',
                'z01_uf',
                'z01_cep',
                'z01_email'
            ];

            foreach ($camposFallback as $campo) {
                if (empty($item->{$campo})) {
                    $item->{$campo} = '-';
                }
            }

            return $item;
        });

        return $this->newCollection($collection, $this->columnsCgms);
    }

    /**
     * Busca CGMs com CPF válido (11 dígitos) para autocomplete ou filtros.
     * Retorna até 20 resultados contendo: id e name formatado.
     */
    public function getCgms(Request $request)
    {
        try {

            $q = trim($request->query('q', ''));

            if ($q === '') {
                throw new \Exception(
                    'O filtro de pesquisa não foi informado.'
                );
            }

            $cgm = Cgm::select(
                    'z01_numcgm as id',
                    DB::raw("
                        CONCAT(
                            SUBSTRING(z01_cgccpf FROM 1 FOR 3), '.', 
                            SUBSTRING(z01_cgccpf FROM 4 FOR 3), '.', 
                            SUBSTRING(z01_cgccpf FROM 7 FOR 3), '-', 
                            SUBSTRING(z01_cgccpf FROM 10 FOR 2), 
                            ' - ',
                            z01_nome
                        ) AS name
                    ")
                )
                ->whereRaw("char_length(trim(z01_cgccpf)) = 11") // CPF válido
                ->where(function ($query) use ($q) {
                    $query->where('z01_nome', 'ILIKE', "%{$q}%")
                        ->orWhere('z01_cgccpf', 'ILIKE', "%{$q}%");
                })
                ->orderBy('z01_numcgm', 'asc')
                ->limit(20)
                ->get();

            if ($cgm->isEmpty()) {
                return response()->json([
                    'message' => StringHelper::convertToUtf8('Nenhum responsável encontrado para o filtro informado.'),
                    'data' => []
                ], 200);
            }

            return response()->json([
                'message' => StringHelper::convertToUtf8('Responsáveis encontrados com sucesso!'),
                'data' => $cgm
            ], 200);
            
        } catch (\Exception $e) {

            return response()->json([
                'error' => StringHelper::convertToUtf8($e->getMessage())
            ], 400);
        }
    }

    /**
     * Retorna os responsáveis vinculados a acordos,
     * aplicando filtros, ordenação e paginação.
     * Monta dinamicamente as colunas do datagrid
     * e formata CPF e datas antes da resposta.
     */
    public function getDatagridResponsaveis(AcordoResponsavel $model, Request $request)
    {
        // Definição das colunas do datagrid
        $columns = [
            ['label' => ['name' => StringHelper::convertToUtf8('Código'),               'id' => 'codigoAcordoResponsavel',      'width' => '5%',  'align' => 'center'], 'name' => 'ar101_codigo'],
            ['label' => ['name' => StringHelper::convertToUtf8('NumCgm'),               'id' => 'numcgmAcordoResponsavel',      'width' => '10%', 'align' => 'center'], 'name' => 'z01_numcgm'],
            ['label' => ['name' => StringHelper::convertToUtf8('CPF'),                  'id' => 'cpfAcordoResponsavel',         'width' => '10%', 'align' => 'center'], 'name' => 'z01_cgccpf'],
            ['label' => ['name' => StringHelper::convertToUtf8('Nome/Razão Social'),    'id' => 'nomeAcordoResponsavel',        'width' => '20%', 'align' => 'center'], 'name' => 'z01_nome'],
            ['label' => ['name' => StringHelper::convertToUtf8('Descrição'),            'id' => 'descricaoAcordoResponsavel',   'width' => '20%', 'align' => 'center'], 'name' => 'ar101_tipo'],
            ['label' => ['name' => StringHelper::convertToUtf8('Data Inicial'),         'id' => 'dataInicialAcordoResponsavel', 'width' => '10%', 'align' => 'center'], 'name' => 'ar101_datainicial'],
            ['label' => ['name' => StringHelper::convertToUtf8('Data Final'),           'id' => 'dataFinalAcordoResponsavel',   'width' => '10%', 'align' => 'center'], 'name' => 'ar101_datafinal'],
            ['label' => ['name' => StringHelper::convertToUtf8('Ações'),                'id' => 'acoesAcordoResponsavel',       'width' => '15%', 'align' => 'center', 'action' => ['edit' => true, 'delete' => true]], 'ignore' => true],
            ['label' => '', 'name' => 'ac16_sequencial'],
        ];

        // Mescla filtros e opções padrão sem sobrescrever $request
        $req = $request->merge([
            'filter' => $request->input('filter', 'ac16_instit:' . Session::get('DB_instit')),
            'order'  => 'acordoresponsavel.ar101_datafinal',
            'dir'    => $request->input('dir', 'asc'),
        ]);

        // Nova consulta
        $query = $model->newQuery();
        $columnsNames = $this->columns($req, $query, $columns);

        // Adiciona colunas selecionadas dinamicamente
        $this->includeColumns($columnsNames, $query);

        // Formatação de CPF
        $query->selectRaw("
            CONCAT(
                SUBSTRING(z01_cgccpf FROM 1 FOR 3), '.', 
                SUBSTRING(z01_cgccpf FROM 4 FOR 3), '.', 
                SUBSTRING(z01_cgccpf FROM 7 FOR 3), '-', 
                SUBSTRING(z01_cgccpf FROM 10 FOR 2)
            ) AS z01_cgccpf
        ");

        $query->selectRaw("
            CASE ar101_tipo
                WHEN 1 THEN '" . StringHelper::convertToUtf8('Fiscal do Contrato') . "'
                WHEN 2 THEN '" . StringHelper::convertToUtf8('Outros') . "'
                ELSE NULL
            END AS ar101_tipo
        ");

        // Formatação de datas
        $query->selectRaw("to_char(ar101_datainicial, 'DD/MM/YYYY') AS ar101_datainicial");
        $query->selectRaw("to_char(ar101_datafinal,   'DD/MM/YYYY') AS ar101_datafinal");

        // Aplica filtros adicionais
        $this->include($req, $query);

        // Relações
        $query->join('protocolo.cgm', 'acordoresponsavel.ar101_responsavel', '=', 'cgm.z01_numcgm')
            ->join('acordos.acordo', 'acordoresponsavel.ar101_acordo', '=', 'acordo.ac16_sequencial');

        // Ordenação
        $this->order($req, $query);

        // Paginação
        $page = $req->query('page', 1);
        $show = $req->query('show', $query->getModel()->getPerPage());

        $this->filter($query, $req, $columns);

        $collection = $query->paginate($show, ['*'], 'page', $page);

        return $this->newCollection($collection, $columns);
    }

    /**
     * Armazena um novo responsável de acordo,
     * valida o CGM, atualiza e-mail quando necessário
     * e registra o vínculo no banco.
     */
    public function store(StoreAcordoResponsavelRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try {
            // Dados que serão usados para criar o AcordoResponsavel
            $dadosParaCreate = collect($data)->only([
                'ar101_acordo',
                'ar101_responsavel',
                'ar101_tipo',
                'ar101_datainicial',
                'ar101_datafinal'
            ])->toArray();

            // Busca o CGM
            $cgm = Cgm::where('z01_numcgm', $data['z01_numcgm'])->first();

            if (!$cgm) {
                return response()->json([
                    'error' => StringHelper::convertToUtf8('O CGM informado não foi encontrado no sistema.')
                ], 404);
            }

            // Atualiza e-mail somente quando diferente ou inexistente
            if (empty($cgm->z01_email) || $cgm->z01_email !== $data['z01_email']) {
                $cgm->update(['z01_email' => $data['z01_email']]);
            }

            // Cria o registro do responsável
            $registro = AcordoResponsavel::create($dadosParaCreate);

            DB::commit();

            return response()->json([
                'message' => StringHelper::convertToUtf8('Responsável vinculado ao acordo com sucesso!'),
                'data' => $registro
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'error' => StringHelper::convertToUtf8($e->getMessage())
            ], 500);
        }
    }

    /**
     * Busca um responsável pelo código, carrega o CGM
     * e retorna os dados formatados para edição.
     */
    public function edit($codigo)
    {
        try {
            // Busca o registro do responsável
            $responsavel = AcordoResponsavel::where('ar101_codigo', $codigo)->first();

            if (!$responsavel) {
                return response()->json([
                    'error' => StringHelper::convertToUtf8('O responsável informado não foi encontrado.')
                ], 404);
            }

            // Busca o CGM relacionado
            $cgm = Cgm::where('z01_numcgm', $responsavel->ar101_responsavel)->first();

            if (!$cgm) {
                return response()->json([
                    'error' => StringHelper::convertToUtf8('O CGM vinculado ao responsável não foi encontrado.')
                ], 404);
            }

            if ($responsavel->ar101_tipo == 1) {
                $ar101_tipo_descricao = StringHelper::convertToUtf8('Fiscal do Contrato');
            } else if ($responsavel->ar101_tipo == 2) {
                $ar101_tipo_descricao = StringHelper::convertToUtf8('Outros');
            }

            // Monta o retorno formatado
            $data = [
                'ar101_codigo'          => $responsavel->ar101_codigo,
                'z01_numcgm'            => $cgm->z01_numcgm,
                'z01_nome'              => StringHelper::formatCnpjCpf($cgm->z01_cgccpf) . ' - ' . $cgm->z01_nome,
                'ar101_tipo'            => $responsavel->ar101_tipo,
                'ar101_tipo_descricao'  => $ar101_tipo_descricao,
                'z01_email'             => $cgm->z01_email,
                'ar101_datainicial'     => $responsavel->ar101_datainicial,
                'ar101_datafinal'       => $responsavel->ar101_datafinal,
            ];

            return response()->json([
                'message' => StringHelper::convertToUtf8('Responsável encontrado com sucesso!'),
                'data'    => $data
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'error'   => StringHelper::convertToUtf8($e->getMessage())
            ], 500);
        }
    }

    /**
     * Atualiza os dados de um responsável vinculado ao acordo,
     * incluindo sincronização do e-mail no CGM.
     */
    public function update(UpdateAcordoResponsavelRequest $request, $id)
    {
        $data = $request->validated();

        try {

            // Campos permitidos para atualização
            $dadosParaUpdate = collect($data)
                ->only([
                    'ar101_acordo',
                    'ar101_responsavel',
                    'ar101_tipo',
                    'ar101_datainicial',
                    'ar101_datafinal'
                ])
                ->toArray();

            // Verifica existência do CGM informado
            $cgm = Cgm::where('z01_numcgm', $data['z01_numcgm'])->first();

            if (!$cgm) {
                return response()->json([
                    'error' => StringHelper::convertToUtf8('O CGM informado não foi encontrado no sistema.')
                ], 404);
            }

            // Atualiza e-mail somente quando necessário
            if ($cgm->z01_email !== $data['z01_email']) {
                $cgm->update(['z01_email' => $data['z01_email']]);
            }

            // Busca e atualiza o registro do responsável
            $registro = AcordoResponsavel::findOrFail($id);
            $registro->update($dadosParaUpdate);

            return response()->json([
                'message' => StringHelper::convertToUtf8('Responsável atualizado com sucesso!'),
                'data'    => $registro
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'error'   => StringHelper::convertToUtf8($e->getMessage())
            ], 500);
        }
    }

    /**
     * Remove um responsável vinculado ao acordo
     * com base no ID informado.
     * Retorna mensagem de sucesso ou erro.
     */
    public function destroy($id)
    {
        try {

            // Busca o registro ou lança 404 automaticamente
            $registro = AcordoResponsavel::findOrFail($id);

            $ultimoRegistro = AcordoResponsavel::where('ar101_acordo', $registro->ar101_acordo)
                ->where('ar101_responsavel', $registro->ar101_responsavel)
                ->orderBy('ar101_datafinal', 'desc')
                ->first();

            if ($ultimoRegistro->ar101_codigo != $registro->ar101_codigo) {
                return response()->json([
                    'error' => StringHelper::convertToUtf8('Somente o último responsável deve ser excluído.')
                ], 400);
            }

            // Remove o registro
            $registro->delete();

            return response()->json([
                'message' => StringHelper::convertToUtf8('Registro removido com sucesso.')
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            return response()->json([
                'error' => StringHelper::convertToUtf8('Registro não encontrado.')
            ], 404);

        } catch (\Exception $e) {

            return response()->json([
                'message' => StringHelper::convertToUtf8('Ocorreu um erro ao processar a requisição.'),
                'error'   => StringHelper::convertToUtf8($e->getMessage())
            ], 500);
        }
    }
}
