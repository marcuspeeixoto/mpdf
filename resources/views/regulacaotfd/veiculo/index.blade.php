@extends('layouts.app')
@section('content')
    <div class="container border-0 rounded-3">
        <x-tabs.ajax-tabs :tabs="[
            'abaVeiculos' => ['title' => 'Lista de Viagens', 'route' => 'regulacao.veiculos.lista'],
//            'abaSolicitacoes' => ['title' => 'Fila Solicitações de Viagens', 'route' => 'regulacao.veiculos.solicitacoes'],
        ]" />
    </div>
@endsection

