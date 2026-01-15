@extends('layouts.app')
@section('content')
    <div class="container mt-3">
        <fieldset class="border p-2 rounded ">
            <legend class="float-none w-auto px-2 text-success fw-bold fs-6">
                Alteração Dados do Passageiro
            </legend>
            <form id="editarSolicitacao"
                  action="{{ route('regulacao.veiculos.passageiros.update', $passageiro->tf19_i_codigo) }}"
                  method="POST" data-ajax-form>
                @csrf
                @method('PUT')
                <div class="passageiro mb-2 p-1">
                        <div class="form-group row p-1">
                            {{-- Paciente --}}
                            <div class="form-group col-5">
                                <label class="form-label fw-semibold col-form-label-sm">
                                    Paciente
                                </label>
                                <div class="form-group row">
                                    <input type="hidden" class="form-control form-control-sm"
                                           name="cgs_paciente"
                                           value="{{ $passageiro->tf19_i_cgsund }}" />
                                    <div class="col-10 d-flex align-items-center">
                                        <strong>{{ optional($passageiro->cgs)->z01_v_nome }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-2">
                                <label for="Fica" class="form-label fw-semibold col-form-label-sm">
                                    Ida/Volta
                                </label>
                                <select name="fica" id="fica" class="form-select form-select-sm">
                                    <option value="2" {{  $passageiro->tf19_i_fica ===  2 ? 'selected' : '' }}>Ida/Volta</option>
                                    <option value="1" {{  $passageiro->tf19_i_fica ===  1 ? 'selected' : '' }}>Somente Ida</option>
                                    <option value="3" {{  $passageiro->tf19_i_fica ===  3 ? 'selected' : '' }}>Somente Volta</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <x-input-field
                                    type="text"
                                    label="Local Saída:"
                                    id="tf19_c_localsaida"
                                    endpoint=""
                                    nameField="tf19_c_localsaida"
                                    valueInput="{{  $passageiro->tf19_c_localsaida }}"
                                    size="12"
                                    class=""
                                    required
                                />
                            </div>
                            {{-- Destino --}}
                            <div class="form-group col-2">
                                <label class="form-label fw-semibold col-form-label-sm">
                                    Destino
                                </label>
                                <div class="form-group row">
                                    <input type="hidden" class="form-control form-control-sm"
                                           name="id_destino"
                                           value="{{ optional($passageiro->destino)->tf18_i_codigo }}" />
                                    <div class="col-10 d-flex align-items-center">
                                        <strong>{{ optional(optional($passageiro->destino)->destino)->tf03_c_descr }}</strong>
                                    </div>
                                </div>
                            </div>
                            {{-- Data Saída --}}
                            <div class="form-group col-1">
                                <label class="form-label fw-semibold col-form-label-sm">
                                    Data Saída
                                </label>
                                <h6>
                                    @php
                                        $dataSaida = optional($passageiro->destino)->tf18_d_datasaida;
                                    @endphp
                                    {{ $dataSaida ? \Carbon\Carbon::parse($dataSaida)->format('d/m/Y') : '' }}
                                </h6>
                            </div>
                        </div>
                    {{-- Acompanhante --}}
                    <div class="form-group row p-1">
                        <x-autocomplete
                            id="cgs_acompanhante"
                            valueId="{{ old('cgs_acompanhante', optional(optional($passageiro->pedido)->acompanhante)->tf13_i_cgsund) }}"
                            valueName="{{ old('cgs_acompanhante', optional(optional(optional($passageiro->pedido)->acompanhante)->cgs)->z01_v_nome) }}"
                            nameField="cgs_acompanhante_fild"
                            idField="cgs_acompanhante"
                            name="cgs_acompanhante"
                            label="Acompanhante"
                            size="12"
                            placeholder="Digite aqui para buscar..."
                            endpoint="{{ url('/web/regulacao/veiculos/cgs/buscar') }}"
                        />
                    </div>
                    {{-- Prestador e Hora Consulta --}}
                    <div class="form-group row p-1">
                        <input type="hidden" name="tf16_i_codigo" value="{{ optional(optional($passageiro->pedido)->agendamentoPrestadora)->tf16_i_codigo }}">

                        @if($passageiro->pedido->agendamentoPrestadora->tf16_i_prestcentralagend)
                            <x-autocomplete
                                id="prestadores"
                                valueId="{{ old('id_prestador', optional(optional(optional(optional($passageiro->pedido)->agendamentoPrestadora)->prestadoraCentralAgend)->prestadora)->tf25_i_codigo) }}"
                                valueName="{{ old('id_prestador', optional(optional(optional(optional(optional($passageiro->pedido)->agendamentoPrestadora)->prestadoraCentralAgend)->prestadora)->cgm)->z01_nome) }}"
                                nameField="prestadores_nome"
                                idField="prestadores_id"
                                name="prestadores_id"
                                label="Prestadores"
                                size="10"
                                placeholder="Digite aqui para buscar..."
                                endpoint="{{ url('/web/regulacao/prestadoras/buscar') }}"
                            />
                        @else
                            <div class="col-md-6">
                                <x-input-field
                                    type="text"
                                    label="Prestador:"
                                    id="prestadores_nome"
                                    endpoint=""
                                    nameField="prestadores_nome"
                                    valueInput="{{  $passageiro->pedido->agendamentoPrestadora->tf16_c_nomeprestadora }}"
                                    size="12"
                                    class=""

                                />
                            </div>
                        @endif
                        <x-input-field
                            type="time"
                            label="Hora Consulta:"
                            id="tf16_c_horaagendamento"
                            valueInput="{{ old('tf16_c_horaagendamento', optional(optional($passageiro->pedido)->agendamentoPrestadora)->tf16_c_horaagendamento) }}"
                            endpoint=""
                            nameField="tf16_c_horaagendamento"
                            size="2"
                            class=""
                            required
                        />
                    </div>
                </div>
                <div class="p-2">
                    <button type="submit" class="btn btn-success mt-3 pl-3 btn-sm" form="editarSolicitacao">Alterar</button>
                    <a href="{{ route('regulacao.veiculo.destinos.edit', $passageiro->tf19_i_veiculodestino) }}" class="btn btn-secondary mt-3 btn-sm">Cancelar</a>
                </div>
            </form>
        </fieldset>
    </div>
@endsection
