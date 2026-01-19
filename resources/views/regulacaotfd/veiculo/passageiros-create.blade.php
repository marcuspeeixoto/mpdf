<form id="criaPassageiro" action="{{ route('regulacao.veiculos.passageiros.store') }}" method="POST" data-ajax-form>
    @csrf
    <div class=" mb-2  p-2 ">

        <input type="hidden" class="form-control form-control-sm"
               name="tf18_i_codigo"
               id="tf18_i_codigo"
               value="{{ $veiculoDestino->tf18_i_codigo }}" />
        <div class="form-group  row p-1">
            <x-input-field
                type="date"
                label="Data Viagem:"
                id="tf18_d_datasaida"
                endpoint=""
                nameField="tf18_d_datasaida"
                valueInput="{{ old('tf18_d_datasaida', $veiculoDestino->tf18_d_datasaida) }}"
                readonly
                size="3"
                class=""
                required
            />
        </div>
        <div class="form-group row p-1">
            <x-autocomplete
                id="cgs"
                nameField="cgs_nome"
                idField="cgs_id"
                name="cgs_id"
                label="Paciente"
                size="5"
                placeholder="Digite aqui para buscar..."
                endpoint="{{ url('/web/regulacao/veiculos/cgs/buscar') }}"
                autofocus
                required
            />
            <div class="form-group col-2">
                <label for="Fica" class="form-label fw-semibold col-form-label-sm">
                    Ida/Volta
                </label>
                <select name="fica" id="fica" class="form-select form-select-sm">
                    <option value="2">Ida/Volta</option>
                    <option value="1">Somente Ida</option>
                    <option value="1">Somente Volta</option>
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
        </div>
        <div class="form-group row p-1">
            <x-autocomplete
                id="cgs_acompanhante"
                nameField="cgs_nome_acompanhante"
                idField="cgs_id_acompanhante"
                name="cgs_id_acompanhante"
                label="Acompanhante"
                size="12"
                placeholder="Digite aqui para buscar..."
                endpoint="{{ url('/web/regulacao/veiculos/cgs/buscar') }}"
            />
        </div>
        <div class="form-group row p-1">
            <x-autocomplete
                id="destino"
                valueId="{{ old('tf18_i_destino', $veiculoDestino->tf18_i_destino) }}"
                valueName="{{ old('tf18_i_destino', $veiculoDestino->destino->tf03_c_descr) }}"
                nameField="destino_nome"
                idField="tf18_i_destino"
                name="tf18_i_destino"
                label="Destino"
                size="12"
                placeholder="Digite aqui para buscar..."
                readonly
                required
                endpoint="{{ url('/web/regulacao/destinos/buscar') }}"
            />
        </div>
        <div class="form-group row p-1">
            <x-autocomplete
                id="prestadores"
                nameField="prestadores_nome"
                idField="prestadores_id"
                name="tf16_i_prestcentralagend"
                label="Prestador"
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
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary mt-3 btn-sm" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-success mt-3 btn-sm " form="criaPassageiro">Salvar</button>
    </div>
</form>

