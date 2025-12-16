@extends('layouts.pwa')

@section('content')
    <div class="headerpage container align-items-center justify-content-center">
        <div class="row p-2">
            <hr class="col w-50 d-inline-block justify-content-center mt-3">
            <span class="col text-center"><h3>Consultar Pedidos</h3></span>
            <hr class="col w-50 d-inline-block mt-3">
        </div>
    </div>
    <div class="container-fluid ">
        <li class="btn btn-secondary small">
            <a class="nav-link" href="{{ url('/pwa/regulacao/acompanhamento') }}"><strong>Nova Consulta</strong></a>
        </li>
        <div class="row justify-content-center mt-2 ">
                <div class="table-responsivetable-success ">
                    {{ $procedimentos->links( 'pagination::bootstrap-4') }}
                    <div class="d-flex flex-row align-content-center m-1 p-1">
                        <div style="padding-right: 5px;">Legenda: </div>
                        <div style="width: 7rem;" class="card bg-success-subtle text-center rounded-0 small border-0 m-1">Agendado</div>
                        <div style="width: 7rem;" class="card bg-danger-subtle text-center rounded-0 small border-0 m-1">Aguardando</div>
                        <div style="width: 7rem;" class="card bg-primary-subtle text-center rounded-0 small border-0 m-1">Realizado</div>
                    </div>
                    <table class="table table-bordered table-hover w-100 table-sm ">
                        <thead class="table-secondary">
                            <tr>
                                <th class="text-center" style="width: 5%;">Pedido</th>
                                <th class="text-center" style="width: 10%;">Data Pedido</th>
                                <th class="text-center" style="width: 35%;">Procedimentos</th>
                                <th class="text-center" style="width: 30%;">Especialidade</th>
                                <th class="text-center" style="width: 5%;">Status</th>
                                <th class="text-center" style="width: 15%;">Data Agendamento</th>
                                <th class="text-center" style="width: 15%;">Imprimir</th>
                            </tr>
                        </thead>
                        <tbody>
                        @php $data_hoje = \Carbon\Carbon::now()->format('Y-m-d'); @endphp
                            @forelse($procedimentos as $procedimento)
                                @php
                                    $status = '';
                                    if($procedimento->tf16_d_dataagendamento > $data_hoje){
                                        $status =  'table-success';
                                    }else if(!$procedimento->tf16_d_dataagendamento) {
                                        $status =  'table-danger';
                                    } else if($procedimento->tf16_d_dataagendamento < $data_hoje) {
                                        $status =  'table-primary';
                                    }

                                @endphp
{{--                                <tr class="table-secondary text-white" >--}}
                                <tr class="{{ $status }}">
                                    <td class="text-center"><small>{{ $procedimento->dl_pedido }}</small></td>
                                    <td class="text-center"><small>{{ \Carbon\Carbon::parse($procedimento->dl_data)->format('d/m/Y') }}</small></td>
                                    <td class="text-left px-3"><small>{{ $procedimento->procedimento }}</small></td>
                                    <td class="text-left px-3"><small>{{ $procedimento->especialidade }}</small></td>
                                    @if(!$procedimento->tf16_d_dataagendamento)
                                        <td class="text-center px-3"><small>AGUARDANDO NA FILA</small></td>
                                    @elseif(!$procedimento->tf16_d_dataagendamento <= $data_hoje)
                                        <td class="text-center px-3"><small>REALIZADO</small></td>
                                    @elseif($procedimento->tf16_d_dataagendamento >= $data_hoje)
                                        <td class="text-center px-3"><small>AGENDADO</small></td>
                                    @endif
{{--                                    <td class="text-center"><small>{{ \Carbon\Carbon::parse($procedimento->tf16_d_dataagendamento)->format('d/m/Y') }}</small></td>--}}
                                    @if($procedimento->tf16_d_dataagendamento)
                                        <td class="text-center"><small>{{ \Carbon\Carbon::parse($procedimento->tf16_d_dataagendamento)->format('d/m/Y') }}</small></td>
                                        <td class="text-center">
                                            <a href="{{ route('consulta.pdf.pedido', ['dl_pedido' => $procedimento->dl_pedido]) }}" target="_blank">
                                                <i class="bi bi-printer "></i>
                                            </a>
                                        </td>
                                    @else
                                        <td class="text-center">
                                            <small>-</small>
                                        </td>
                                        <td class="text-center">
                                            <small>-</small>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Nenhum dado encontrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $procedimentos->links() }}
            </div>
        </div>
    </div>
    @push('scripts')
    <script type="text/javascript">
        flatpickr("#data_inicio", {
            dateFormat: "d/m/Y"
        });
        flatpickr("#data_fim", {
            dateFormat: "d/m/Y"
        });
    </script>
    @endpush
@endsection
