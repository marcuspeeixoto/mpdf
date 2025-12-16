<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de CGS</title>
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
                <h3>Relatório de CGS</h3>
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
        <th style="text-align: center;">CGS</th>
        <th>Nome</th>
        <th style="text-align: center;">Celular</th>
        <th style="text-align: center;">Telefone</th>
    </tr>
    </thead>
    <tbody>
    @foreach($cgs as $item)
        <tr>
            <td style="width: 5%; text-align: center;">{{ $item->cgs ?? '' }}</td>
            <td style="width: 70%;">{{ $item->nomepaciente ?? '' }}</td>
            <td style="text-align: center;">{{ $item->celular ?? '' }}</td>
            <td style="text-align: center;">{{ $item->telefone ?? '' }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</main>
</body>
</html>
