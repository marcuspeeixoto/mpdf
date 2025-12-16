@extends('layouts.app')
@section('content')
    <div class="border p-3 rounded">
        <form method="GET" action="emitir" class="" id="form-relatorio-pedidos" target="_blank">
            <div class="form-group  row">
                <x-autocomplete
                    id="cgs"
                    nameField="cgs_nome"
                    idField="cgs_id"
                    name="cgs_id"
                    label="Paciente"
                    size="12 p-3"
                    placeholder="Digite aqui para buscar..."
                    endpoint="{{ url('/web/regulacao/veiculos/cgs/buscar') }}"
                    autofocus
                />
            </div>
            <button type="submit" class="btn btn-success mt-3" style="width: 150px;">Imprimir</button>
        </form>
    </div>
@endsection
