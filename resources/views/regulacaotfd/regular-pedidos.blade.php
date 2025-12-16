
@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card border-success">
        <div class="card-header bg-light">
            <strong>Regular Pedidos</strong>
        </div>
        <div class="card-body">

            {{-- Pedidos --}}
            <fieldset class="border p-3 mb-4">
                <legend class="w-auto px-2">Pedidos</legend>
                <form method="GET" action="{{ route('regular.pedido') }}">
                    <div class="row mb-2">
                        <label class="col-sm-1 col-form-label">Início:</label>
                        <div class="col-sm-3">
                            <input type="date" name="inicio" class="form-control form-control-sm">
                        </div>
                        <div class="col-sm-1">
                            <button type="button" class="btn btn-success btn-sm w-100">D</button>
                        </div>

                        <label class="col-sm-1 col-form-label">Fim:</label>
                        <div class="col-sm-3">
                            <input type="date" name="fim" class="form-control form-control-sm">
                        </div>
                        <div class="col-sm-1">
                            <button type="button" class="btn btn-success btn-sm w-100">D</button>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Especialidade:</label>
                        <div class="col-sm-6">
                            <input type="text" name="especialidade" class="form-control form-control-sm">
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-success btn-sm">Pesquisa</button>
                    </div>
                </form>
            </fieldset>

            {{-- Pacientes --}}
            <fieldset class="border p-3 mb-4">
                <legend class="w-auto px-2">Pacientes</legend>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Tipo</th>
                                <th>Pedido</th>
                                <th>Data</th>
                                <th>Urgência</th>
                                <th>Preferência</th>
                                <th>Paciente</th>
                                <th>Confirmado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="7" class="text-center"> Total de Registros: <span class="text-primary">0</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </fieldset>

            {{-- Regulador --}}
            <fieldset class="border p-3">
                <legend class="w-auto px-2">Regulador</legend>
                <div class="row mb-2">
                    <label class="col-sm-2 col-form-label">Regulador:</label>
                    <div class="col-sm-1">
                        <input type="text" value="19" readonly class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-6">
                        <input type="text" value="CARLOS PEREIRA DOS SANTOS JUNIOR" readonly class="form-control form-control-sm">
                    </div>
                </div>

                <div class="row mb-2">
                    <label class="col-sm-2 col-form-label">Especialidade:</label>
                    <div class="col-sm-6">
                        <input type="text" name="especialidade_reg" class="form-control form-control-sm">
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Unidade:</label>
                    <div class="col-sm-6">
                        <input type="text" name="unidade" class="form-control form-control-sm">
                    </div>
                </div>

                {{-- Botão Pesquisa --}}
                <button type="button" id="btnPesquisa" class="btn btn-success btn-sm">Pesquisa</button>

                {{-- Botões Regulador --}}
                <button type="button" id="btnConfirmar" class="btn btn-success btn-sm">Confirmar</button>
                <button type="button" id="btnRelatorioRegulados" class="btn btn-success btn-sm">Relatório Regulados</button>
                <button type="button" id="btnRelatorioNaoRegulados" class="btn btn-success btn-sm">Relatório Não Regulados</button>
                <button type="button" id="btnLimpar" class="btn btn-warning btn-sm text-dark">Limpar</button>

            </fieldset>
        </div>
    </div>
</div>
@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(function(){

            // Botão Pesquisa
            $("#btnPesquisa").on("click", function(){
                let dados = {
                    inicio: $("input[name=inicio]").val(),
                    fim: $("input[name=fim]").val(),
                    especialidade: $("input[name=especialidade]").val(),
                    _token: "{{ csrf_token() }}"
                };

                $.ajax({
                    url: "{{ route('pedidos.pesquisar') }}",
                    type: "POST",
                    data: dados,
                    success: function(resposta){
                        // Limpa tabela
                        $("table tbody").empty();

                        if(resposta.length > 0){
                            resposta.forEach(function(item){
                                $("table tbody").append(`
                            <tr>
                                <td>${item.tipo}</td>
                                <td>${item.pedido}</td>
                                <td>${item.data}</td>
                                <td>${item.urgencia}</td>
                                <td>${item.preferencia}</td>
                                <td>${item.paciente}</td>
                                <td>${item.confirmado}</td>
                            </tr>
                        `);
                            });
                        } else {
                            $("table tbody").append(`
                        <tr>
                            <td colspan="7" class="text-center">
                                Total de Registros: <span class="text-primary">0</span>
                            </td>
                        </tr>
                    `);
                        }
                    },
                    error: function(xhr){
                        alert("Erro ao buscar pedidos!");
                    }
                });
            });

            // Botão Confirmar
            $("#btnConfirmar").on("click", function(){
                $.post("{{ route('pedidos.confirmar') }}", { _token: "{{ csrf_token() }}" }, function(){
                    alert("Pedidos confirmados com sucesso!");
                });
            });

            // Botão Relatório Regulados
            $("#btnRelatorioRegulados").on("click", function(){
                window.open("{{ route('relatorio.regulados') }}", "_blank");
            });

            // Botão Relatório Não Regulados
            $("#btnRelatorioNaoRegulados").on("click", function(){
                window.open("{{ route('relatorio.nao_regulados') }}", "_blank");
            });

            // Botão Limpar
            $("#btnLimpar").on("click", function(){
                $("input[type=text], input[type=date]").val("");
                $("table tbody").html(`
            <tr>
                <td colspan="7" class="text-center">
                    Total de Registros: <span class="text-primary">0</span>
                </td>
            </tr>
        `);
            });

        });
    </script>

@endpush

@endsection

