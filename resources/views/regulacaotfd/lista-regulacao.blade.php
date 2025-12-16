@extends('layouts.pwa')

@section('content')
    <div class="headerpage container align-items-center justify-content-center">
        <div class="row p-2">
            <hr class="col w-50 d-inline-block justify-content-center mt-3">
            <span class="col text-center"><h3>Lista de Procedimentos</h3></span>
            <hr class="col w-50 d-inline-block mt-3">
        </div>
    </div>
    <div class="container-fluid ">
        <div class="row justify-content-center mt-2 ">
                <div class="table-responsive ">
                    {{ $procedimentos->links( 'pagination::bootstrap-4') }}
                    <table class="table table-bordered table-hover w-100 table-sm ">
                        <thead class="table-secondary">
                            <tr>
                                <th class="text-center" style="width: 50%;">Procedimentos</th>
                                <th class="text-center" style="width: 35%;">Especialidade</th>
                                <th class="text-center" style="width: 5%;">Fila</th>
                                <th class="text-center" style="width: 5%;">Agendados</th>
                                <th class="text-center" style="width: 5%;">Realizados</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($procedimentos as $procedimento)
                                <tr>
                                    <td><small>{{ $procedimento->procedimento }}</small></td>
                                    <td><small>{{ $procedimento->especialidade }}</small></td>
                                    <td class="text-center"><small>{{ $procedimento->total_pedidos }}</small></td>
                                    <td class="text-center"><small>{{ $procedimento->agendados }}</small></td>
                                    <td class="text-center"><small>{{ $procedimento->realizados }}</small></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Nenhum exame encontrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $procedimentos->links() }}
            </div>
        </div>
    </div>
    <script type="text/javascript">
        flatpickr("#data_inicio", {
            dateFormat: "d/m/Y"
        });
        flatpickr("#data_fim", {
            dateFormat: "d/m/Y"
        });
    </script>
@endsection
