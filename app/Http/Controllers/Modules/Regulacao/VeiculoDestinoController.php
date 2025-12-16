<?php

namespace App\Http\Controllers\Modules\Regulacao;

use App\Http\Controllers\Controller;
use App\Http\Requests\Modules\Regulacao\StoreVeiculoDestinoRequest;
use App\Http\Requests\Modules\Regulacao\UpdateVeiculoDestinoRequest;
use App\Models\Regulacao\PassageiroVeiculo;
use App\Models\Regulacao\VeiculoDestino;
use App\Repositories\Saude\TFD\RegulacaoVeiculoRepository;
use App\Services\Regulacao\VeiculoDestinoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class VeiculoDestinoController extends Controller
{
    protected $service;
    protected $regulacaoRepository;

    public function __construct(VeiculoDestinoService $service)
    {
        $this->regulacaoRepository = new RegulacaoVeiculoRepository();
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $veiculodestino = new VeiculoDestino();
        $query = $request->query();
        $destinos = $this->service->listarTodosPassageirosSemVeiculoFiltro($query);
        $destinos->appends($request->except('page'));
        if ($request->ajax()) {
            return view('components.table-partials.table-body', [
                'headers' => [
                    ['label' => 'Paciente', 'field' => 'z01_v_nome'],
                    ['label' => 'Data Saída', 'field' => 'tf18_d_datasaida'],
                    ['label' => 'Destino', 'field' => 'tf03_c_descr'],
//                    ['label' => 'Data Retorno', 'field' => 'tf18_d_dataretorno']
                ],
                'filters'=>[
                                ['label' => 'Data Saída', 'name' => 'datasaida', 'type' => 'date', 'placeholder' => 'Buscar data saída'],
                                ['label' => 'Paciente', 'name' => 'paciente', 'type' => 'autocomplete', 'endpoint' => url('/web/regulacao/veiculos/cgs/buscar'), 'placeholder' => 'Buscar por paciente'],
                                ['label' => 'Destino', 'name' => 'destino', 'type' => 'autocomplete', 'endpoint' => url('/web/regulacao/destinos/buscar'), 'placeholder' => 'Buscar destino'],
                            ],
                'actions'=>[
                                ['type' => 'link', 'label' => 'Editar', 'route' => 'regulacao.veiculos.passageiros.edit', 'param' => 'tf19_i_codigo', 'class' => 'warning'],
                                ['type' => 'button', 'label' => 'Excluir', 'route' => 'regulacao.veiculos.destino.delete', 'param' => 'tf19_i_codigo', 'method' => 'DELETE', 'class' => 'danger', 'confirm' => 'Deseja realmente excluir este registro?'],
                            ],
                'dados' => $destinos,
                'linkPaginacao' =>  route('regulacao.veiculos.solicitacoes') ,
                'abaTabela' => 'abaSolcitacoes'
            ] );
        }
        return view('regulacaotfd.veiculo.solicitacoes', compact('destinos', 'veiculodestino'));
    }

    public function create()
    {
        $veiculodestino = new VeiculoDestino();
        $destinos = $this->service->listarTodosPassageirosSemVeiculo();
        return view('regulacaotfd.veiculo.solicitacoes-create', compact('destinos', 'veiculodestino'));
    }

    public function passageiroCreate(VeiculoDestino $veiculoDestino)
    {
        $destinos = $this->service->listarTodosPassageirosSemVeiculo();
        return view('regulacaotfd.veiculo.passageiros-create', compact('destinos', 'veiculoDestino'));
    }

    public function store(StoreVeiculoDestinoRequest $request)
    {
        try {
                $this->service->criarDestinoComPassageiros($request->all());
                if ($request->ajax()) {
                    $destinos = $this->service->listarTodosPassageirosSemVeiculo();
                    $htmlTable = view('components.table-partials.table-body', [
                        'headers' => [
                            ['label' => 'Paciente', 'field' => 'z01_v_nome'],
                            ['label' => 'Data Saída', 'field' => 'tf18_d_datasaida'],
                            ['label' => 'Destino', 'field' => 'tf03_c_descr'],
//                            ['label' => 'Data Retorno', 'field' => 'tf18_d_dataretorno']
                        ],
                        'filters'=>[
                            ['label' => 'Data Saída', 'name' => 'datasaida', 'type' => 'date', 'placeholder' => 'Buscar data saída'],
                            ['label' => 'Paciente', 'name' => 'paciente', 'type' => 'autocomplete', 'endpoint' => url('/web/regulacao/veiculos/cgs/buscar'), 'placeholder' => 'Buscar por paciente'],
                            ['label' => 'Destino', 'name' => 'destino', 'type' => 'autocomplete', 'endpoint' => url('/web/regulacao/destinos/buscar'), 'placeholder' => 'Buscar destino'],
                        ],
                        'actions'=>[
                            ['type' => 'link', 'label' => 'Editar', 'route' => 'regulacao.veiculos.passageiros.edit', 'param' => 'tf19_i_codigo', 'class' => 'warning'],
                            ['type' => 'button', 'label' => 'Excluir', 'route' => 'regulacao.veiculos.destino.delete', 'param' => 'tf19_i_codigo', 'method' => 'DELETE', 'class' => 'danger', 'confirm' => 'Deseja realmente excluir este registro?'],
                        ],
                        'dados' => $destinos,
                        'linkPaginacao' =>  route('regulacao.veiculos.solicitacoes') ,
                        'abaTabela' => 'abaSolicitacoes'
                    ])->render();
                    return response()->json([
                        'success' => 'Destino e passageiros salvos com sucesso!',
                        'tabela'  => $htmlTable,
                        'target'  => 'abaSolicitacoes'
                    ]);
                }
        }  catch (ValidationException $e) {
            // Retorna no mesmo formato do Laravel FormRequest
            return response()->json([
                'message' => 'Erro ao salvar destino.',
                'errors'  => $e->errors(),
            ], 422);
        }catch (\Throwable $e) {
                return response()->json([
                'error' => 'Erro ao salvar destino. ' ,
                'debug' => app()->environment('local') ? $e->getMessage() : null
                ], 500);
        }
    }

    public function show(VeiculoDestino $veiculodestino)
    {
        return view('regulacaotfd.veiculo.viagens-edit', compact('veiculodestino'));
    }

    public function edit(VeiculoDestino $veiculoDestino)
    {
        $veiculos = $this->regulacaoRepository->getVeiculos('');
        $destinos = $this->regulacaoRepository->getDestinos('')->pluck('descr', 'id');;
        $veiculoDestino->load('destino', 'passageiros', 'passageiros.cgs', 'passageiros.pedido', 'passageiros.destino',
            'passageiros.pedido.agendamentoPrestadora.prestadoraCentralAgend.prestadora', 'passageiros.pedido.agendamentoPrestadora.prestadoraCentralAgend.prestadora.cgm',
            'passageiros.pedido.acompanhante.cgs', 'motorista.cgm');
        return view('regulacaotfd.veiculo.viagens-edit', compact('veiculoDestino', 'veiculos', 'destinos'));
    }

    public function update(UpdateVeiculoDestinoRequest $request, VeiculoDestino $veiculodestino)
    {
        $this->service->atualizarDestinoPassageiros($veiculodestino, $request->validated());
        if ($request->ajax()) {
            return response()->json([
                'success' => 'Destino e passageiros atualizados com sucesso!'
            ]);
        }
        return redirect()->route('regulacao.veiculos.solicitacoes')
            ->with('success', 'Destino e passageiros atualizados com sucesso!');
    }

    public function destroy(VeiculoDestino $veiculodestino)
    {
        $this->service->excluirDestino($veiculodestino);

        return redirect()->route('regulacaotfd.veiculo.solicitacoes')
            ->with('success', 'Destino removido com seus passageiros!');
    }

    /**
     * @throws \Throwable
     */
    public function excluirPassageiro(Request $request, PassageiroVeiculo $passageiroVeiculo)
    {
        try {
            $this->service->excluirPassageiroDestino($passageiroVeiculo);
            if ($request->ajax()) {
                $destinos = $this->service->listarTodosPassageirosSemVeiculo();
                $htmlTable = view('components.table-partials.table-body', [
                    'headers' => [
                        ['label' => 'Paciente', 'field' => 'z01_v_nome'],
                        ['label' => 'Data Saída', 'field' => 'tf18_d_datasaida'],
                        ['label' => 'Destino', 'field' => 'tf03_c_descr'],
//                        ['label' => 'Data Retorno', 'field' => 'tf18_d_dataretorno']
                    ],
                    'filters'=>[
                        ['label' => 'Data Saída', 'name' => 'datasaida', 'type' => 'date', 'placeholder' => 'Buscar data saída'],
                        ['label' => 'Paciente', 'name' => 'paciente', 'type' => 'autocomplete', 'endpoint' => url('/web/regulacao/veiculos/cgs/buscar'), 'placeholder' => 'Buscar por paciente'],
                        ['label' => 'Destino', 'name' => 'destino', 'type' => 'autocomplete', 'endpoint' => url('/web/regulacao/destinos/buscar'), 'placeholder' => 'Buscar destino'],
                    ],
                    'actions'=>[
                        ['type' => 'link', 'label' => 'Editar', 'route' => 'regulacao.veiculos.passageiros.edit', 'param' => 'tf19_i_codigo', 'class' => 'warning'],
                        ['type' => 'button', 'label' => 'Excluir', 'route' => 'regulacao.veiculos.destino.delete', 'param' => 'tf19_i_codigo', 'method' => 'DELETE', 'class' => 'danger', 'confirm' => 'Deseja realmente excluir este registro?'],
                    ],
                    'dados' => $destinos,
                    'linkPaginacao' =>  route('regulacao.veiculos.solicitacoes') ,
                    'abaTabela' => 'abaSolicitacoes'
                ])->render();
                return response()->json([
                    'success' => 'Registro Excluido com sucesso!',
                    'tabela'  => $htmlTable,
                    'target'  => 'saidas'
                ]);
            }
            return redirect()->route('regulacao.veiculos.solicitacoes')
                ->with('success', 'Destino e passageiros cadastrados com sucesso!');
        }  catch (ValidationException $e) {
            // Retorna no mesmo formato do Laravel FormRequest
            return response()->json([
                'message' => 'Erro ao salvar destino.',
                'errors'  => $e->errors(),
            ], 422);
        }catch (\Throwable $e) {
            return response()->json([
                'error' => 'Erro ao salvar destino. ' ,
                'debug' => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function buscarSaidas(Request $request)
    {
        $veiculodestino = new VeiculoDestino();
        $query = $request->query();
        $destinos = $this->service->listarTodosPassageirosSemVeiculoFiltro($query);
        if ($request->ajax()) {
            return view('components.table-partials.table-body', [
                'headers' => [
                    ['label' => 'Paciente', 'field' => 'z01_v_nome'],
                    ['label' => 'Data Saída', 'field' => 'tf18_d_datasaida'],
                    ['label' => 'Destino', 'field' => 'tf03_c_descr'],
//                    ['label' => 'Data Retorno', 'field' => 'tf18_d_dataretorno']
                ],
                'filters'=>[
                    ['label' => 'Data Saída', 'name' => 'datasaida', 'type' => 'date', 'placeholder' => 'Buscar data saída'],
                    ['label' => 'Paciente', 'name' => 'paciente', 'type' => 'autocomplete', 'endpoint' => url('/web/regulacao/veiculos/cgs/buscar'), 'placeholder' => 'Buscar por paciente'],
                    ['label' => 'Destino', 'name' => 'destino', 'type' => 'autocomplete', 'endpoint' => url('/web/regulacao/destinos/buscar'), 'placeholder' => 'Buscar destino'],
                ],
                'actions'=>[
                    ['type' => 'link', 'label' => 'Editar', 'route' => 'regulacao.veiculos.passageiros.edit', 'param' => 'tf19_i_codigo', 'class' => 'warning'],
                    ['type' => 'button', 'label' => 'Excluir', 'route' => 'regulacao.veiculos.destino.delete', 'param' => 'tf19_i_codigo', 'method' => 'DELETE', 'class' => 'danger', 'confirm' => 'Deseja realmente excluir este registro?'],
                ],
                'dados' => $destinos,
                'linkPaginacao' =>  route('regulacao.veiculos.solicitacoes') ,
                'abaTabela' => 'abaSolicitacoes'
            ])->render();
        }
        return view('regulacaotfd.veiculo.solicitacoes', compact('destinos', 'veiculodestino'));
    }

    public function passageiroStore(Request $request)
    {
        try {
            $this->service->criarSolicitacoesPassageiros($request->all());
            if ($request->ajax()) {
                return response()->json([
                    'ok' => true,
                    'success' => 'Passageiro salvo com sucesso!',
                    'debug' => $request->all(),
                ]);
            }
            return redirect()->route('regulacao.veiculos.passageiros.create')
                ->with('success', 'Passageiros cadastrados com sucesso!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'ok' => false,
                    'errors' => $e->errors(),
                    'message' => 'Erro de validação.',
                ], 422);
            }
            return back()->withErrors($e->errors());

        } catch (\Throwable $e) {
            Log::error('Erro ao salvar passageiro:', [
                'erro' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Erro ao salvar: ' . $e->getMessage(),
                ], 500);
            }

            return back()->withErrors(['message' => $e->getMessage()]);
        }
    }

    public function updateViagem(Request $request, VeiculoDestino $veiculodestino)
    {
        try {
            $messages = [
                'required' => 'O campo :attribute é obrigatório.',
                'date'     => 'O campo :attribute deve ser uma data válida.',
            ];

            $attributes = [
                'tf18_i_destino' => 'Destino',
                'tf18_i_motorista' => 'Motorista',
                'tf18_i_veiculo' => 'Veículo',
                'tf18_d_datasaida' => 'Data Saída',
                'tf18_d_dataretorno' => 'Data Retorno',
                'tf18_c_horasaida' => 'Hora Saída',
                'tf18_c_horaretorno' => 'Hora Retorno',
            ];
            // Validação dos campos obrigatórios
            $validator = \Validator::make($request->all(), [
                'tf18_i_veiculo'     => 'required|integer',
                'tf18_i_destino'     => 'required|integer',
                'tf18_d_datasaida'   => 'required|date',
                'tf18_c_horasaida'   => 'required|string|max:10',
                'tf18_d_dataretorno' => 'required|date',
                'tf18_c_horaretorno' => 'required|string|max:10',
            ], $messages, $attributes);

            // Validação customizada combinando data + hora
            $validator->after(function ($validator) use ($request) {
                try {
                    $saida   = strtotime($request->tf18_d_datasaida . ' ' . $request->tf18_c_horasaida);
                    $retorno = strtotime($request->tf18_d_dataretorno . ' ' . $request->tf18_c_horaretorno);

                    if ($saida === false || $retorno === false) {
                        $validator->errors()->add('tf18_d_datasaida', 'Data ou hora inválida.');
                        return;
                    }

                    if ($saida > $retorno) {
                        $validator->errors()->add(
                            'tf18_d_datasaida',
                            'A data/hora de saída não pode ser maior que a data/hora de retorno.'
                        );
                    }
                } catch (\Exception $e) {
                    $validator->errors()->add('tf18_d_datasaida', 'Erro ao validar data/hora: ' . $e->getMessage());
                }
            });

            // Se falhar, lança exceção para cair no catch (ValidationException)
            if ($validator->fails()) {
                throw new ValidationException($validator);
            }

            $this->service->updateViagem($veiculodestino->tf18_i_codigo, $request->all());

            if ($request->ajax()) {
                return response()->json([
                    'success' => 'Viagem atualizado com sucesso!'
                ]);
            }
            return redirect()->route('regulacao.veiculos.solicitacoes')
                ->with('success', 'Viagem atualizado com sucesso!');

        }  catch (ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'ok' => false,
                    'errors' => $e->errors(),
                    'debug' => $request->all(),
                ], 422);
            }
            throw $e;

        }catch (\Throwable $e) {
            // Outros erros do servidor
            if ($request->ajax()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Erro ao salvar: ' . $e->getMessage(),
                    'debug' => $request->all(),
                ], 500);
            }

            // Para requisição normal (não AJAX)
            return back()->withErrors(['message' => $e->getMessage()]);
        }
    }

    public function storeViagem(Request $request)
    {
        try {

            $messages = [
                'required' => 'O campo :attribute é obrigatório.',
                'date'     => 'O campo :attribute deve ser uma data válida.',
            ];

            $attributes = [
                'tf18_i_destino' => 'Destino',
                'tf18_i_motorista' => 'Motorista',
                'tf18_i_veiculo' => 'Veículo',
                'tf18_d_datasaida' => 'Data Saída',
                'tf18_d_dataretorno' => 'Data Retorno',
                'tf18_c_horasaida' => 'Hora Saída',
                'tf18_c_horaretorno' => 'Hora Retorno',
            ];

            // Validação dos campos obrigatórios
            $validator = \Validator::make($request->all(), [
                'tf18_i_veiculo'     => 'required|integer',
                'tf18_i_destino'     => 'required|integer',
                'tf18_d_datasaida'   => 'required|date',
                'tf18_c_horasaida'   => 'required|string|max:10',
                'tf18_d_dataretorno' => 'required|date',
                'tf18_c_horaretorno' => 'required|string|max:10',
            ], $messages, $attributes);

            // Validação customizada combinando data + hora
            $validator->after(function ($validator) use ($request) {
                try {
                    $saida   = strtotime($request->tf18_d_datasaida . ' ' . $request->tf18_c_horasaida);
                    $retorno = strtotime($request->tf18_d_dataretorno . ' ' . $request->tf18_c_horaretorno);

                    if ($saida === false || $retorno === false) {
                        $validator->errors()->add('tf18_d_datasaida', 'Data ou hora inválida.');
                        return;
                    }

                    if ($saida > $retorno) {
                        $validator->errors()->add(
                            'tf18_d_datasaida',
                            'A data/hora de saída não pode ser maior que a data/hora de retorno.'
                        );
                    }
                } catch (\Exception $e) {
                    $validator->errors()->add('tf18_d_datasaida', 'Erro ao validar data/hora: ' . $e->getMessage());
                }
            });

            $this->service->validarSaidaVeiculo($request->tf18_i_veiculo, $request->tf18_d_datasaida);

            // Se falhar, lança exceção para cair no catch (ValidationException)
            if ($validator->fails()) {
                if ($request->ajax()) {
                    return response()->json([
                        'ok' => false,
                        'errors' => $validator->errors(),
                    ], 422);
                }
                return back()->withErrors($validator)->withInput();
            }

            $veiculoDestino = $this->service->criarDestinoComPassageiros($request->all());

            $veiculoDestino->load('destino', 'passageiros', 'passageiros.cgs', 'passageiros.pedido', 'passageiros.destino',
                'passageiros.pedido.agendamentoPrestadora.prestadoraCentralAgend.prestadora', 'passageiros.pedido.agendamentoPrestadora.prestadoraCentralAgend.prestadora.cgm',
                'passageiros.pedido.acompanhante.cgs', 'motorista.cgm');

            if ($request->ajax()) {
                return response()->json([
                    'ok' => true,
                    'message' => 'Viagem criada com sucesso!',
                    'redirect' => route('regulacao.veiculo.destinos.edit', $veiculoDestino->tf18_i_codigo),
                ]);
            }

        }  catch (ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'ok' => false,
                    'errors' => $e->errors(),
                    'debug' => $request->all(),
                ], 422);
            }
            throw $e;

        }catch (\Throwable $e) {
            // Outros erros do servidor
            if ($request->ajax()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Erro ao salvar: ' . $e->getMessage(),
                    'debug' => $request->all(),
                ], 500);
            }

            // Para requisição normal (não AJAX)
            return back()->withErrors(['message' => $e->getMessage()]);
        }
    }

    public function capacidadeVeiculo(Request $request, $veiculo, $destino)
    {
        try {

            $capacidade = $this->regulacaoRepository->getCapacidadeVeiculo($veiculo, $destino);

            return response()->json([
                'ok' => true,
                'capacidade' => $capacidade->capacidade,
                'ocupacao' => $capacidade->ocupacao,
                'disponiveis' => $capacidade->disponiveis
            ]);

        }catch (\Throwable $e) {
            // Outros erros do servidor
            if ($request->ajax()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Erro ao salvar: ' . $e->getMessage(),
                    'debug' => $request->all(),
                ], 500);
            }

            // Para requisição normal (não AJAX)
            return back()->withErrors(['message' => $e->getMessage()]);
        }
    }


    public function passageiros($viagemId, Request $request)
    {
        $passageiros = PassageiroVeiculo::with('cgs')
            ->where('tf19_i_veiculodestino', $viagemId)
            ->get();

        // Se for AJAX, retorna só a partial do modal
        if ($request->ajax()) {
            return view('components.modals.passageiros-list', compact('passageiros'));
        }

        // Se alguém acessar direto a rota (não esperado)
        return abort(404);

    }


    public function createViagem()
    {
        $veiculoDestino = new VeiculoDestino();
        $veiculos = $this->regulacaoRepository->getVeiculos('');
        $destinos = $this->service->listarTodosPassageirosSemVeiculo();
        return view('regulacaotfd.veiculo.viagens-create', compact('destinos', 'veiculoDestino', 'veiculos'));
    }

    public function excluirViagem(Request $request, VeiculoDestino $veiculoDestino)
    {
        try {
            $this->service->excluirViagem($veiculoDestino);
            $veiculodestino = new VeiculoDestino();
            $query = $request->query();
            $destinos = $this->service->listarTodosPassageirosSemVeiculoFiltro($query);
            if ($request->ajax()) {
                $htmlTable = view('components.table-partials.table-body', [
                    'headers' => [
                        ['label' => 'Paciente', 'field' => 'z01_v_nome'],
                        ['label' => 'Data Saída', 'field' => 'tf18_d_datasaida'],
                        ['label' => 'Destino', 'field' => 'tf03_c_descr'],
//                        ['label' => 'Data Retorno', 'field' => 'tf18_d_dataretorno']
                    ],
                    'filters'=>[
                        ['label' => 'Data Saída', 'name' => 'datasaida', 'type' => 'date', 'placeholder' => 'Buscar data saída'],
                        ['label' => 'Paciente', 'name' => 'paciente', 'type' => 'autocomplete', 'endpoint' => url('/web/regulacao/veiculos/cgs/buscar'), 'placeholder' => 'Buscar por paciente'],
                        ['label' => 'Destino', 'name' => 'destino', 'type' => 'autocomplete', 'endpoint' => url('/web/regulacao/destinos/buscar'), 'placeholder' => 'Buscar destino'],
                    ],
                    'actions'=>[
                        ['type' => 'link', 'label' => 'Editar', 'route' => 'regulacao.veiculos.passageiros.edit', 'param' => 'tf19_i_codigo', 'class' => 'warning'],
                        ['type' => 'button', 'label' => 'Excluir', 'route' => 'regulacao.veiculos.destino.delete', 'param' => 'tf19_i_codigo', 'method' => 'DELETE', 'class' => 'danger', 'confirm' => 'Deseja realmente excluir este registro?'],
                    ],
                    'dados' => $destinos,
                    'linkPaginacao' =>  route('regulacao.veiculos.solicitacoes') ,
                    'abaTabela' => 'abaSolicitacoes'
                ])->render();
                return response()->json([
                    'success' => 'Registro Excluido com sucesso!',
                    'tabela'  => $htmlTable,
                    'target'  => 'saidas'
                ]);
            }
            return view('regulacaotfd.veiculo.solicitacoes', compact('destinos', 'veiculodestino'));
        }  catch (ValidationException $e) {
            // Retorna no mesmo formato do Laravel FormRequest
            return response()->json([
                'message' => 'Erro ao excluir viagem.',
                'errors'  => $e->errors(),
            ], 422);
        }catch (\Throwable $e) {
            return response()->json([
                'error' => 'Erro ao excluir viagem '.$e->getMessage() ,
                'debug' => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function passageiroEdit(Request $request, PassageiroVeiculo $passageiro)
    {
        $veiculos = $this->regulacaoRepository->getVeiculos('');
        $destinos = $this->regulacaoRepository->getDestinos('')->pluck('descr', 'id');;
        $passageiro->load('destino', 'cgs', 'pedido', 'pedido.agendamentoPrestadora.prestadoraCentralAgend.prestadora.cgm', 'pedido.acompanhante.cgs');
        return view('regulacaotfd.veiculo.solicitacoes-edit', compact('passageiro', 'veiculos', 'destinos'));
    }

    public function passageiroUpdate(Request $request, PassageiroVeiculo $passageiro)
    {
        try {

            $messages = [
                'required' => 'O campo :attribute é obrigatório.',
                'date'     => 'O campo :attribute deve ser uma data válida.',
            ];

            $attributes = [
                'cgs_acompanhante' => 'Acompanhante',
                'id_prestador' => 'Prestador',
                'tf16_c_horaagendamento' => 'Hora',
                'id_destino' => 'Destino',
                'cgs_paciente' => 'CGS Paciente',
            ];
            // Validação dos campos obrigatórios
            $validator = \Validator::make($request->all(), [
                'id_prestador'     => 'required|integer',
                'tf16_c_horaagendamento'     => 'required',
                'id_destino'     => 'required',
                'cgs_paciente'     => 'required',
            ], $messages, $attributes);


            // Se falhar, lança exceção para cair no catch (ValidationException)
            if ($validator->fails()) {
                throw new ValidationException($validator);
            }

            $passageiro = $this->service->updatePassageiroViagem($passageiro->tf19_i_codigo, $request->all());
            $passageiro->load('destino', 'cgs', 'pedido', 'pedido.agendamentoPrestadora.prestadoraCentralAgend.prestadora.cgm', 'pedido.acompanhante.cgs');

            if ($request->ajax()) {
                return response()->json([
                    'success' => 'Viagem atualizado com sucesso!'
                ]);
            }
            return redirect()->route('regulacao.veiculos.passageiros.edit')
                ->with('success', 'Viagem atualizado com sucesso!');

        }  catch (ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'ok' => false,
                    'errors' => $e->errors(),
                    'debug' => $request->all(),
                ], 422);
            }
            throw $e;

        }catch (\Throwable $e) {
            // Outros erros do servidor
            if ($request->ajax()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Erro ao salvar: ' . $e->getMessage(),
                    'debug' => $request->all(),
                ], 500);
            }

            // Para requisição normal (não AJAX)
            return back()->withErrors(['message' => $e->getMessage()]);
        }
    }
}

