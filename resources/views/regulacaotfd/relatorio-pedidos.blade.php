@extends('layouts.app')
@section('content')
    <div class="border p-3 rounded">
        <form method="GET" action="pedidos/emitir" class="" id="form-relatorio-pedidos" target="_blank">
            <div class="form-group  row">
                <x-input-field
                    type="date"
                    label="Data Inicial Pedido:"
                    id="data_inicial"
                    endpoint=""
                    nameField="data_inicial"
                    value="{{ $selectedEndDate ?? '' }}"
                    size="3 p-1"
                    class=""
                    required
                />
                <x-input-field
                    type="date"
                    label="Data Final Pedido:"
                    id="data_final"
                    endpoint=""
                    nameField="data_final"
                    value="{{ $selectedEndDate ?? '' }}"
                    size="3 p-1"
                    class=""
                    required
                />
                <x-input-field
                    type="date"
                    label="Data Inicial Agendamento:"
                    id="data_inicial_agendamento"
                    endpoint=""
                    nameField="data_inicial_agendamento"
                    value="{{ $selectedEndDate ?? '' }}"
                    size="3 p-1"
                    class=""
                    required
                />
                <x-input-field
                    type="date"
                    label="Data Final Agendamento:"
                    id="data_final_agendamento"
                    endpoint=""
                    nameField="data_final_agendamento"
                    value="{{ $selectedEndDate ?? '' }}"
                    size="3 p-1"
                    class=""
                    required
                />

            </div>
            <div class="form-group  row">
                <x-select
                    id="status_pedido"
                    name="status_pedido"
                    label="Status Pedido"
                    size="2 p-1"
                    :options="$selectStatusPedido"
                />
                <x-select
                    id="situacao_pedido"
                    name="situacao_pedido"
                    label="Situação Pedido"
                    size="2 p-1"
                    :options="$selectSituacaoPedido"
                />
                <x-autocomplete
                    id="cgs"
                    nameField="cgs_nome"
                    idField="cgs_id"
                    name="cgs_id"
                    label="Paciente"
                    size="8 p-1"
                    placeholder="Digite aqui para buscar..."
                    endpoint="{{ url('/web/regulacao/veiculos/cgs/buscar') }}"
                    autofocus
                />
            </div>
            <div class="form-group row">
                <x-select
                    id="tipoprocedimento"
                    name="tipoprocedimento"
                    label="Tipo Procedimentos"
                    size="3 p-1"
                    :options="$selectTiposProcedimentos"
                    selected="{{ old('tipoprocedimento') ?? $procedimentoSelecionado->tf04_i_codigo ?? '' }}"
                />
                <x-autocomplete
                    id="procedimentos"
                    nameField="procedimentos_nome"
                    idField="procedimentos_id"
                    name="procedimentos_id"
                    label="Procedimentos"
                    size="9 p-1"
                    placeholder="Digite aqui para buscar..."
                    endpoint="{{ url('/web/regulacao/procedimentos/buscar') }}"
                    disabled="disabled"
                />
            </div>
            <div class="form-group row">
                <x-autocomplete
                    id="especialidades"
                    nameField="especialidades_nome"
                    idField="especialidades_id"
                    name="especialidades_id"
                    label="Especialidades"
                    size="12 p-1"
                    placeholder="Digite aqui para buscar..."
                    endpoint="{{ url('/web/regulacao/especialidades/buscar') }}"
                />
            </div>
            <div class="form-group row">
                <x-autocomplete
                    id="prestadores"
                    nameField="prestadores_nome"
                    idField="prestadores_id"
                    name="prestadores_id"
                    label="Prestadores"
                    size="12 p-1"
                    placeholder="Digite aqui para buscar..."
                    endpoint="{{ url('/web/regulacao/prestadoras/buscar') }}"
                />
            </div>
            <button type="submit" class="btn btn-success mt-3" style="width: 150px;">Imprimir</button>
        </form>

    </div>
@push('scripts')
    <script type="text/javascript">
        const form = document.getElementById('form-relatorio-pedidos');

        // Inicializar quando o DOM estiver completamente carregado
        document.addEventListener('DOMContentLoaded', function() {
            const tipoProcedimentoSelect = document.getElementById('tipoprocedimento');
            const procedimentosInput = document.getElementById('procedimentos-name');
            const procedimentosIdInput = document.getElementById('procedimentos-id');

            // Habilitar campo de procedimentos quando um tipo for selecionado
            tipoProcedimentoSelect.addEventListener('change', function () {
                if (this.value) {
                    procedimentosInput.disabled = false;
                    procedimentosIdInput.disabled = false;
                    procedimentosInput.placeholder = "Digite aqui para buscar...";
                    // Limpar o campo de procedimento quando mudar o tipo
                    procedimentosInput.value = "";
                    procedimentosIdInput.value = "";
                } else {
                    procedimentosInput.disabled = true;
                    procedimentosIdInput.disabled = true;
                    procedimentosInput.placeholder = "Selecione primeiro o tipo de procedimento";
                }
            });

            // ✅ Mensagem de sucesso
            @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Sucesso',
                text: '{{ session('success') }}',
                confirmButtonText: 'Ok'
            });
            @endif

            // ⚠️ Mensagem de aviso
            @if(session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Atenção',
                text: '{{ session('warning') }}',
                confirmButtonText: 'Ok'
            });
            @endif

            // ❌ Mensagem de erro
            @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: '{{ session('error') }}',
                confirmButtonText: 'Ok'
            });
            @endif

            // 📌 Erros de validação do Laravel
            @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Erros de Validação',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                confirmButtonText: 'Ok'
            });
            @endif
        });
    </script>
@endpush


@endsection
