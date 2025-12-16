<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 9pt;
        }

        .section {
            border: 1px solid #ccc;
            border-radius: 2px;
            padding: 8px;
            margin-bottom: 8px;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 2px;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 5px;
        }

        .col {
            flex: 1 0 50%;
        }

        .label {
            font-weight: bold;
        }
    </style>
</head>
<body>
@php
    $logoPath = base_path("imagens/files/$oDadosInstit->logo");
@endphp
<table width="100%" style="border: none;">
    <tr>
        <td>
            <img src="{{ $logoPath }}" alt="Logo" style="width: 70px;">
        </td>
        <td>
            <div style="display: inline-block; width: 50%; vertical-align: top;">
                <div><strong>{{ $oDadosInstit->nomeinst }}</strong></div>
                <div>{{ $oDadosInstit->ender }}</div>
                <div>{{ $oDadosInstit->munic }}</div>
                <div>{{ $oDadosInstit->telef }}</div>
                <div>{{ $oDadosInstit->email }}</div>
            </div>
        </td>
    </tr>
</table>
<div  style="width: 100%;">
    @if($oDados)
        <div style="display: inline-block; width: 50%; vertical-align: top; padding-top: 10px; padding-bottom: 10px;">
            <strong>
                {{ $oDados->tf01_i_situacao == 4 ? 'CANCELADO PEDIDO Nº ' : 'PEDIDO Nº ' }}
                {{ $oDados->tf01_i_codigo }}
            </strong>
        </div>
    @endif
</div>
@if($oDados)
    <table style="width: 100%; border: 1px solid #ccc; padding: 5px;">
        <thead>
            <tr>
                <th colspan="4"><strong>PACIENTE</strong></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Nome:</strong></td>
                <td>{{ $oDados->z01_v_nome }}</td>
                <td><strong>CGS:</strong></td>
                <td>{{ $oDados->z01_i_cgsund }}</td>
            </tr>
            <tr>
                <td><strong>Nascimento:</strong></td>
                <td>{{ \Carbon\Carbon::parse($oDados->z01_d_nasc)->format('d/m/Y') }}</td>
                <td><strong>RG:</strong></td>
                <td>{{ $oDados->z01_v_ident }}</td>
            </tr>
            <tr>
                <td><strong>CPF:</strong></td>
                <td>{{ $oDados->z01_v_cgccpf }}</td>
                <td><strong>Cartão SUS:</strong></td>
                <td>{{ $oDados->s115_c_cartaosus }}</td>
            </tr>
            <tr>
                <td><strong>Mãe:</strong></td>
                <td>{{ $oDados->z01_v_mae }}</td>
                <td><strong>Sexo:</strong></td>
                <td>{{ $oDados->z01_v_sexo }}</td>
            </tr>
            <tr>
                <td><strong>Endereço:</strong></td>
                <td>{{ $oDados->z01_v_ender }} {{ $oDados->z01_v_compl }}</td>
                <td><strong>Número:</strong></td>
                <td>{{ $oDados->z01_i_numero }}</td>
            </tr>
            <tr>
                <td><strong>Município:</strong></td>
                <td>{{ $oDados->z01_v_munic }}</td>
                <td><strong>UF:</strong></td>
                <td>{{ $oDados->z01_v_uf }}</td>
            </tr>
        </tbody>
    </table>
    <table style="width: 100%; border: 1px solid #ccc; padding: 5px; margin-top: 5px;">
        <thead>
            <tr>
                <th colspan="6"><strong>DADOS DO PRESTADOR</strong></th>
            </tr>
        </thead>
        <tr>
            <td class="label">Prestadora</td>
            <td class="campo">: {{ $oDados->nomeprest }}</td>
        </tr>
        <tr>
            <td class="label">Endereço</td>
            <td class="campo">: {{ $oDados->enderprest }}</td>

            <td class="label">Número</td>
            <td class="campo">: {{ $oDados->numprest }}</td>

            <td class="label">Complemento</td>
            <td class="campo">: {{ $oDados->complprest }}</td>
        </tr>
        <tr>
            <td class="label">Bairro</td>
            <td class="campo">: {{ $oDados->bairroprest }}</td>

            <td class="label">Município</td>
            <td class="campo">: {{ $oDados->municprest }}</td>

            <td class="label">UF</td>
            <td class="campo">: {{ $oDados->ufprest }}</td>
        </tr>
    </table>
    <div class="section" style="margin-top: 5px">
        <div class="section-title">OBSERVAÇÃO</div>
        <p>{{ $oDados->tf01_t_obs }}</p>
    </div>

    <div class="section">
        <div class="section-title">PROCEDIMENTOS</div>
        <p>{{ $oDados->sd63_c_nome }}</p>
    </div>
@else
    <div class="section">
       <h6>Sem informações</h6>
    </div>
@endif


</body>
</html>
