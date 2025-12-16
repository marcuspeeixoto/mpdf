<div class="passageiro mb-2  p-2 ">
    <div class="form-group  row p-1">
        <!-- Data de Saida -->
        <x-input-field
            type="date"
            label="Data Viagem:"
            id="tf18_d_datasaida"
            endpoint=""
            nameField="tf18_d_datasaida"
            valueInput="{{ old('tf18_d_datasaida', $veiculodestino->tf18_d_datasaida) }}"
            size="2"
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
            size="6"
            placeholder="Digite aqui para buscar..."
            endpoint="{{ url('/web/regulacao/veiculos/cgs/buscar') }}"
            autofocus
        />

        <div class="form-group col-3">
            <label for="Fica" class="form-label fw-semibold col-form-label-sm">
                Ida/Volta
            </label>

            <select name="fica" id="fica" class="form-select form-select-sm">
                <option value="2">Ida/Volta</option>
                <option value="1">Somente Ida</option>
                <option value="3">Somente Volta</option>
            </select>
        </div>

        <x-autocomplete
            id="cgs_acompanhante"
            nameField="cgs_nome_acompanhante"
            idField="cgs_id_acompanhante"
            name="cgs_id_acompanhante"
            label="Acompanhante"
            size="6"
            placeholder="Digite aqui para buscar..."
            endpoint="{{ url('/web/regulacao/veiculos/cgs/buscar') }}"
        />
    </div>
    <div class="form-group row p-1">
        <x-autocomplete
            id="destino"
            valueId="{{ old('tf18_i_destino', $veiculodestino->tf18_i_destino) }}"
            valueName="{{ old('tf18_i_destino', $veiculodestino->tf18_i_destino) }}"
            nameField="destino_nome"
            idField="tf18_i_destino"
            name="destino_id"
            label="Destino"
            size="12"
            placeholder="Digite aqui para buscar..."
            endpoint="{{ url('/web/regulacao/destinos/buscar') }}"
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

