@extends('layouts.app')
@section('content')
    <div class="container mt-3">
        <fieldset class="border p-2 rounded ">
            <legend class="float-none w-auto px-2 text-success fw-bold fs-6">
                Criar Nova Viagem
            </legend>
            <form id="viagem-create" action="{{ route('regulacao.veiculos.viagem.store') }}" method="POST" data-ajax-form>
                @csrf
                <fieldset class="border p-2 rounded">
                    <legend class="float-none w-auto px-2 text-success fw-bold fs-6">
                        Destino
                    </legend>
                    <div class="row">
                        <div class="col-md-4">
                            <x-autocomplete
                                id="tf18_i_destino"
                                nameField="destino_nome"
                                idField="tf18_i_destino"
                                name="destino_id"
                                label="Destino"
                                size="12"
                                placeholder="Digite aqui para buscar..."
                                endpoint="{{ url('/web/regulacao/destinos/buscar') }}"
                            />
                        </div>
                        <div class="col-md-4">
                            <label for="tf18_i_veiculo" class="form-label  fw-semibold col-form-label-sm">Veículo</label>
                            <select name="tf18_i_veiculo" id="tf18_i_veiculo" class="form-select border form-select-sm" required>
                                <option value="">Selecione...</option>
                                @foreach($veiculos as $veiculo)
                                    <option value="{{ $veiculo->ve01_codigo }}" >
                                        {{ $veiculo->ve01_codigo." ".$veiculo->marca." ".$veiculo->descricao." ".$veiculo->cor." PLACA: ".$veiculo->placa  }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <x-autocomplete
                                id="tf18_i_motorista"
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
                                size="12"
                                class=""
                                required
                            />
                        </div>
                        <div class="col-md-2">
                                <x-input-field
                                    type="time"
                                    label="Hora Saída:"
                                    id="tf18_c_horasaida"
                                    endpoint=""
                                    nameField="tf18_c_horasaida"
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
                                size="12"
                                class=""
                                required
                            />
                        </div>
                        <div class="col-md-2">
                            <x-input-field
                                type="time"
                                label="Hora Retorno:"
                                id="tf18_c_horaretorno"
                                endpoint=""
                                nameField="tf18_c_horaretorno"
                                size="8"
                                class=""
                                required
                            />
                        </div>
                    </div>
                </fieldset>

            {{-- Lista de passageiros --}}
            <fieldset class="border p-2 rounded mt-2">
                <legend class="float-none w-auto px-2 text-success fw-bold fs-6">
                    Passageiro
                </legend>
                <div id="tableContainer" class="" >
                        <div class="form-group row p-1">
                            <x-autocomplete
                                id="cgs"
                                nameField="cgs_nome"
                                idField="cgs_id"
                                name="cgs_id"
                                label="Paciente"
                                size="6"
                                placeholder="Digite aqui para buscar..."
                                endpoint="{{ url('/web/regulacao/veiculos/cgs/buscar') }}"
                                autofocus
                            />
                            <div class="form-group col-2">
                                <label for="Fica" class="form-label fw-semibold col-form-label-sm">
                                    Ida/Volta
                                </label>
                                <select name="fica" id="fica" class="form-select form-select-sm">
                                    <option value="2">Ida/Volta</option>
                                    <option value="1">Somente Ida</option>
                                    <option value="3">Somente Volta</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <x-input-field
                                    type="text"
                                    label="Local Saída:"
                                    id="tf19_c_localsaida"
                                    endpoint=""
                                    nameField="tf19_c_localsaida"
                                    size="12"
                                    class=""
                                    required
                                />
                            </div>
                            <div class="col-md-2">
                                <x-input-field
                                    type="text"
                                    label="Contato:"
                                    id="z01_v_telcel"
                                    endpoint=""
                                    nameField="z01_v_telcel"
                                    size="12"
                                    class=""
                                    required
                                />
                            </div>
                        </div>
                        <div  class="form-group row p-1">
                            <x-autocomplete
                                id="cgs_acompanhante"
                                nameField="cgs_nome_acompanhante"
                                idField="cgs_id_acompanhante"
                                name="cgs_id_acompanhante"
                                label="Acompanhante"
                                size="5"
                                placeholder="Digite aqui para buscar..."
                                endpoint="{{ url('/web/regulacao/veiculos/cgs/buscar') }}"
                            />
                        </div>
                        <div class="form-group row p-1">
                            <x-autocomplete
                                id="prestadores"
                                nameField="prestadores_nome"
                                idField="prestadores_id"
                                name="tf16_i_prestcentralagend"
                                label="Prestadores"
                                size="8"
                                placeholder="Digite aqui para buscar..."
                                endpoint="{{ url('/web/regulacao/prestadoras/buscar') }}"
                            />
                            <x-input-field
                                type="time"
                                label="Hora Consulta:"
                                id="tf16_c_horaagendamento"
                                endpoint=""
                                nameField="tf16_c_horaagendamento"
                                size="4"
                                class=""
                                required
                            />
                        </div>
                </div>
            </fieldset>
            <div class="mt-4">
                <button type="submit" class="btn btn-success mt-3 btn-sm" form="viagem-create">Salvar</button>
                <a href="{{ url('web/regulacao/veiculo/saida') }}" class="btn btn-primary mt-3 btn-sm">Lista de Pedidos</a>
            </div>
            </form>
        </fieldset>
    </div>
@endsection
@push('scripts')
    <script>
        window.addEventListener('autocomplete-selected-cgs_acompanhante', function (e) {
            const paciente = e.detail;

            let z01_v_telcel = document.getElementById('z01_v_telcel');
            console.log(paciente);
            if (paciente) {
                z01_v_telcel.value = paciente.item.z01_v_telcel ?? '';
            }
        });
    </script>
@endpush
