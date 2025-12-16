@extends('layouts.app')
@section('content')
    <div class="container mt-3">
        <fieldset class="border p-2 rounded ">
            <legend class="float-none w-auto px-2 text-success fw-bold fs-6">
                Editar Viagem
            </legend>
            <form id="solicitacao-edit" action="{{ route('regulacao.veiculos.viagem.update', $veiculoDestino->tf18_i_codigo) }}" method="POST" data-ajax-form>
                @csrf
                @method('PUT')
                <fieldset class="border p-2 rounded">
                    <legend class="float-none w-auto px-2 text-success fw-bold fs-6">
                        Destino
                    </legend>
                    <div class="row">
                        <div class="col-md-2">
                            <x-input-field
                                type="text"
                                label="Código Viagem:"
                                id="tf18_i_codigo"
                                endpoint=""
                                nameField="tf18_i_codigo"
                                :valueInput="$veiculoDestino->tf18_i_codigo"
                                size="8"
                                class=""
                                readonly
                            />
                        </div>
                        <div class="col-md-10">
                            <x-autocomplete
                                id="tf18_i_destino"
                                valueId="{{ old('tf18_i_destino', $veiculoDestino->tf18_i_destino) }}"
                                valueName="{{ old('destino.tf03_c_descr', $veiculoDestino->destino->tf03_c_descr) }}"
                                nameField="destino_nome"
                                idField="tf18_i_destino"
                                name="destino_id"
                                label="Destino"
                                size="12"
                                placeholder="Digite aqui para buscar..."
                                endpoint="{{ url('/web/regulacao/destinos/buscar') }}"
                            />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="col-md-12">
                                <label for="tf18_i_veiculo" class="form-label  fw-semibold col-form-label-sm">Veículo</label>
                                <select name="tf18_i_veiculo" id="tf18_i_veiculo" class="form-select border form-select-sm" required>
                                    <option value="">Selecione...</option>
                                    @foreach($veiculos as $veiculo)
                                        <option value="{{ $veiculo->ve01_codigo }}" {{ $veiculoDestino->tf18_i_veiculo === $veiculo->ve01_codigo ? 'selected' : '' }}>
                                            {{ $veiculo->ve01_codigo." ".$veiculo->marca." ".$veiculo->descricao." ".$veiculo->cor." PLACA: ".$veiculo->placa  }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="info-veiculo" class="col-8 p-1 small d-flex justify-content-between">
                                <strong>Capacidade:</strong> <span id="info-capacidade">0</span>
                                <strong>Ocupados:</strong> <span id="info-ocupacao">0</span>
                                <strong>Disponíveis:</strong> <span id="info-disponiveis">0</span>
                                <span id="info-descricao" class="fw-bold"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <x-autocomplete
                                id="tf18_i_motorista"
                                valueId="{{ old('tf18_i_destino', $veiculoDestino->tf18_i_motorista) }}"
                                valueName="{{ old('destino.tf03_c_descr', optional(optional($veiculoDestino->motorista)->cgm)->z01_nome) }}"
                                nameField="tf18_i_motorista_nome"
                                idField="tf18_i_motorista"
                                name="tf18_i_motorista_id"
                                label="Motorista"
                                size="12"
                                placeholder="Digite aqui para buscar..."
                                endpoint="{{ url('/web/regulacao/motoristas/buscar') }}"
                            />
                        </div>
                    </div>
                </fieldset>
                <fieldset class="border p-2 rounded mt-2">
                    <legend class="float-none w-auto px-2 text-success fw-bold fs-6">
                        Saída/Retorno
                    </legend>
                    <div class="row">
                        <div class="col-md-3">
                            <x-input-field
                                type="date"
                                label="Data Saída:"
                                id="tf18_d_datasaida"
                                endpoint=""
                                nameField="tf18_d_datasaida"
                                :valueInput="$veiculoDestino->tf18_d_datasaida"
                                size="12"
                                class=""
                                required
                            />
                        </div>
                        <div class="col-md-3">
                                <x-input-field
                                    type="time"
                                    label="Hora Saída:"
                                    id="tf18_c_horasaida"
                                    endpoint=""
                                    nameField="tf18_c_horasaida"
                                    :valueInput="$veiculoDestino->tf18_c_horasaida"
                                    size="8"
                                    class=""
                                    required
                                />
                        </div>
                        <div class="col-md-3">
                            <x-input-field
                                type="date"
                                label="Data Retorno:"
                                id="tf18_d_dataretorno"
                                endpoint=""
                                nameField="tf18_d_dataretorno"
                                :valueInput="$veiculoDestino->tf18_d_dataretorno"
                                size="12"
                                class=""
                                required
                            />
                        </div>
                        <div class="col-md-3">
                            <x-input-field
                                type="time"
                                label="Hora Retorno:"
                                id="tf18_c_horaretorno"
                                endpoint=""
                                nameField="tf18_c_horaretorno"
                                :valueInput="$veiculoDestino->tf18_c_horaretorno"
                                size="8"
                                class=""
                                required
                            />
                        </div>

                    </div>
                </fieldset>
            </form>
            {{-- Lista de passageiros --}}
            <fieldset class="border p-2 rounded mt-2">
                <legend class="float-none w-auto px-2 text-success fw-bold fs-6">
                    Passageiros
                </legend>
                <div id="tableContainer" class="table-responsive" style="max-height: 180px; overflow-y: auto;">
                    <table class="table table-sm table-striped align-middle table-condensed">
                        <thead class="table-light" style="position: sticky; top: 0; z-index: 5;">
                        <tr>
                            <th>Nome</th>
                            <th>Tipo Passageiro</th>
                            <th>Ida/Volta</th>
                            <th>Local Saída</th>
                            <th>Telefone</th>
                            <th>Ações</th>
                        </tr>
                        </thead>
                        <tbody id="lista-passageiros">
                        @foreach($veiculoDestino->passageiros as $index => $pass)
                            <tr>
                                <td class="p-2">
                                    {{$pass->cgs->z01_v_nome}}
                                </td>
                                <td>
                                    {{ $pass->tf19_i_tipopassageiro == 1 ? 'Paciente' : 'Acompanhante' }}
                                </td>
                                <td>
                                    @php
                                        $opcoes = [
                                            1 => 'Somente Ida',
                                            2 => 'Ida/Volta',
                                            3 => 'Somente Volta',
                                        ];
                                    @endphp
                                    {{ $opcoes[$pass->tf19_i_fica] ?? 'Não informado' }}
                                </td>
                                <td>
                                    {{ $pass->tf19_c_localsaida  }}
                                </td>
                                <td>
                                    {{ $pass->cgs->z01_v_telcel  }}
                                </td>
                                <td>
                                    <div class="d-flex justify-content-between w-100">
                                        <div class="col-6">
                                            <a href="{{ route('regulacao.veiculos.passageiros.edit', $pass->tf19_i_codigo) }}"
                                               class="btn btn-sm  btn-xs btn-success">
                                                Editar
                                            </a>
                                        </div>
                                        <div class="col-6">
                                            <form method="POST"
                                                  action="{{ route('regulacao.veiculos.destino.delete', $pass->tf19_i_codigo) }}"
                                                  data-ajax-form-delete >
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-sm remover-passageiro  btn-xs">Excluir</button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-success btn-sm  mt-3" data-bs-toggle="modal" data-bs-target="#modalForm">
                    + Adicionar Passageiro
                </button>
            </fieldset>
            <div class="mt-4">
                <button type="submit" class="btn btn-success mt-3 btn-sm" form="solicitacao-edit">Salvar</button>
                <a href="{{ url('web/regulacao/veiculo/saida') }}" class="btn btn-primary mt-3 btn-sm">Lista de Pedidos</a>
            </div>
        </fieldset>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="modalFormLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="modalFormLabel">Adicionar Passageiro</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    @include('regulacaotfd.veiculo.passageiros-create')
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const select = document.querySelector('#tf18_i_veiculo');
            const destino = document.querySelector('#tf18_i_codigo');
            const descrEl = document.querySelector('#info-descricao');
            const capEl   = document.querySelector('#info-capacidade');
            const ocupEl  = document.querySelector('#info-ocupacao');
            const dispEl  = document.querySelector('#info-disponiveis');
            const tableContainer = document.querySelector('#tableContainer');

            // Utilitário para esperar renderização
            function nextRender() {
                return new Promise(resolve => requestAnimationFrame(() => resolve()));
            }

            // Atualiza dados do veículo (capacidade / ocupados / disponíveis)
            async function atualizarInfoVeiculo(id) {
                if (!id) {
                    descrEl.textContent = '—';
                    capEl.textContent = ocupEl.textContent = dispEl.textContent = '0';
                    return;
                }

                try {
                    const baseUrl = "{{ url('web/regulacao/veiculos/capacidade') }}";
                    const res = await fetch(`${baseUrl}/${id}/${destino.value}`);
                    const data = await res.json();

                    if (data.ok) {
                        capEl.textContent = data.capacidade;
                        ocupEl.textContent = data.ocupacao;
                        dispEl.textContent = data.disponiveis;
                    } else {
                        descrEl.textContent = 'Erro ao carregar';
                        capEl.textContent = ocupEl.textContent = dispEl.textContent = '-';
                    }
                } catch (err) {
                    descrEl.textContent = 'Falha de conexão';
                    capEl.textContent = ocupEl.textContent = dispEl.textContent = '-';
                }
            }

            async function atualizarTelefone(id) {
                try {
                    const baseUrl = "{{ url('web/regulacao/veiculos/capacidade') }}";
                    const res = await fetch(`${baseUrl}/${id}/${destino.value}`);
                    const data = await res.json();

                    if (data.ok) {
                        capEl.textContent = data.capacidade;
                        ocupEl.textContent = data.ocupacao;
                        dispEl.textContent = data.disponiveis;
                    } else {
                        descrEl.textContent = 'Erro ao carregar';
                        capEl.textContent = ocupEl.textContent = dispEl.textContent = '-';
                    }
                } catch (err) {
                    descrEl.textContent = 'Falha de conexão';
                    capEl.textContent = ocupEl.textContent = dispEl.textContent = '-';
                }
            }

            // Atualiza sempre que mudar o select de veículo
            select.addEventListener('change', () => atualizarInfoVeiculo(select.value));

            // Se já tiver veículo selecionado, atualiza automaticamente
            if (select.value) atualizarInfoVeiculo(select.value);

            // 🧹 Excluir passageiro via AJAX
            document.addEventListener('click', async function (e) {
                const btn = e.target.closest('.remover-passageiro');
                if (!btn) return;

                const row = btn.closest('tr');
                const form = btn.closest('form[data-ajax-form-delete]');
                if (!form) {
                    console.error("❌ Formulário de exclusão não encontrado.");
                    Swal.fire("Erro!", "Formulário de exclusão não encontrado nesta linha.", "error");
                    return;
                }

                const confirmacao = await Swal.fire({
                    title: "Confirmação",
                    text: form.dataset.confirm || "Tem certeza que deseja excluir?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Sim, excluir!",
                    cancelButtonText: "Cancelar"
                });
                if (!confirmacao.isConfirmed) return;

                try {
                    const fd = new FormData(form);
                    if (!fd.has('_method')) fd.append('_method', 'DELETE');

                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            "X-Requested-With": "XMLHttpRequest",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        body: fd
                    });

                    let data;
                    const ct = res.headers.get('content-type') || '';
                    if (ct.includes('application/json')) {
                        data = await res.json();
                    } else {
                        const text = await res.text();
                        data = { success: res.ok ? 'Excluído com sucesso.' : null, error: res.ok ? null : text };
                    }

                    if (res.ok && data.success) {
                        await Swal.fire("Excluído!", data.success, "success");
                        row.style.transition = "opacity .3s";
                        row.style.opacity = "0";
                        setTimeout(() => row.remove(), 300);

                        // 🔁 Recarrega apenas a tabela de passageiros
                        const urlAtual = window.location.href;
                        const response = await fetch(urlAtual, { headers: { "X-Requested-With": "XMLHttpRequest" }});
                        const html = await response.text();

                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, "text/html");
                        const novaTabela = doc.querySelector('#tableContainer')?.innerHTML;

                        if (novaTabela) {
                            tableContainer.innerHTML = novaTabela;
                            await nextRender();

                            // Atualiza info de veículo (capacidade/ocupação/disponíveis)
                            if (select.value) {
                                await atualizarInfoVeiculo(select.value);
                            }
                        }

                    } else {
                        Swal.fire("Erro!", data.error || "Falha ao excluir.", "error");
                    }

                } catch (err) {
                    console.error("Erro ao processar exclusão:", err);
                    Swal.fire("Erro!", "Não foi possível processar a exclusão.", "error");
                }
            });
        });
    </script>

@endsection


