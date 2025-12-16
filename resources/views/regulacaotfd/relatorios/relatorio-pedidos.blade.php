<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Pedidos</title>
    <style>
        @page { margin-top: 100px; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 45px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .header h2, .header h4, .header p {
            margin: 0;
        }
        .header {
            margin-top: 45px;
        }
    </style>
</head>
<body>

{{-- Cabeçalho para todas as páginas --}}
<htmlpageheader name="myHeader">
    <header>
        <div style="height: 10px;">
            <!-- Coluna da Instituição -->
            <div style="width:43%; float:left; padding:5px; font-size:8px;">
                <b><i>{{ $instituicao->nomeinst }}</i></b><br/>
                <i>{{ $instituicao->ender }}, {{ $instituicao->numero }}</i><br/>
                <i>{{ $instituicao->munic }} - {{ $instituicao->uf }}</i><br/>
                <i>{{ $instituicao->telef }} - CNPJ: {{ $instituicao->cgc }}</i><br/>
                <i>{{ $instituicao->url }}</i>
            </div>
            <!-- Coluna dos Empenhos Vagos -->
            <div style="width:30%; float:right; font-size: 9px; padding:5px;" class="box">
                <h3>Relatório de Pedidos</h3>
                <i><strong>Data: </strong> {{ $data_inicial }} até {{ $data_final }}</i><br>
                @if($statusPedido)
                    <i><strong>Status: </strong> {{ $statusPedido ?? '' }}</i>
                @endif
            </div>
        </div>
    </header>
</htmlpageheader>
<!-- Ativa o header para todas as páginas -->
<sethtmlpageheader name="myHeader" value="on" show-this-page="1" />

<main>
{{-- Tabela de dados --}}
<table>
    <thead>
    <tr>
        <th>Pedido</th>
        <th>Paciente</th>
        <th>Procedimento</th>
        <th>Especialidade</th>
        <th>Data do Pedido</th>
        <th>Emergência</th>
        <th>Agendamento</th>
        <th>Prestador</th>
    </tr>
    </thead>
    <tbody>
    @foreach($procedimentos as $item)
        <tr>
            <td style="text-align: center;">{{ $item->codigo ?? '' }}</td>
            <td style="width: 20%;">{{ $item->cgs ?? '' }} {{ $item->nomepaciente ?? '' }} <br>Contato: {{ $item->celular ?? $item->telefone }}</td>
            <td>{{ $item->procedimento ?? '' }}</td>
            <td>{{ $item->especialidade ?? '' }}</td>
            <td style="width: 10%;">{{ \Carbon\Carbon::parse($item->datapedido ?? '')->format('d/m/Y') }}</td>
            <td style="text-align: center;">
                @if($item->emergencia)
                    @if($item->emergencia == 1)
                        Sim
                    @else
                        Não
                    @endif
                @endif
            </td>
            <td style="width: 10%; text-align: center;">
                  {{ $item->data_agendamento ? \Carbon\Carbon::parse($item->data_agendamento)->format('d/m/Y') : ''}}
            </td>
            <td style="width: 10%; text-align: center;">
                {{ $item->nomeprest ?? ' ' }}
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</main>
</body>
</html>
