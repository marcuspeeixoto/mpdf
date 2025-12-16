<x-table
    id="saidas"
    :headers="[
        ['label' => '#', 'field' => 'tf18_i_codigo'],
        ['label' => 'Placa', 'field' => 've01_placa'],
        ['label' => 'Modelo', 'field' => 've22_descr'],
        ['label' => 'Data Saida', 'field' => 'tf18_d_datasaida'],
        ['label' => 'Destino', 'field' => 'destino'],
        ['label' => 'Capacidade', 'field' => 've01_quantcapacidad'],
        ['label' => 'Ocupadas', 'field' => 'total_passageiros'],
        ['label' => 'Vagas Livres', 'field' => 'vagas_livres'],
    ]"
    :dados="$veiculosSaidas"
    :filters="[
        ['label' => 'Placa', 'name' => 'placa', 'type' => 'text', 'placeholder' => 'Buscar placa'],
        ['label' => 'Data Saída', 'name' => 'datasaida', 'type' => 'date', 'placeholder' => 'Buscar data saída'],
        ['label' => 'Paciente', 'name' => 'paciente', 'type' => 'autocomplete', 'endpoint' => url('/web/regulacao/veiculos/cgs/buscar'), 'placeholder' => 'Buscar por paciente'],
        ['label' => 'Destino', 'name' => 'destino', 'type' => 'autocomplete', 'endpoint' => url('/web/regulacao/destinos/buscar'), 'placeholder' => 'Buscar destino'],
    ]"
    :actions="[
        ['type' => 'list-modal', 'label' => 'Passageiros', 'route' => 'regulacao.veiculo.destinos.edit', 'param' => 'destino', 'class' => 'info'],
        ['type' => 'link', 'label' => 'Editar', 'route' => 'regulacao.veiculo.destinos.edit', 'param' => 'destino', 'class' => 'warning'],
        ['type' => 'button', 'label' => 'Excluir', 'route' => 'regulacao.veiculos.viagens.delete', 'param' => 'tf18_i_codigo', 'method' => 'DELETE', 'class' => 'danger', 'confirm' => 'Deseja realmente excluir esta viagem?'],
    ]"
    rota="{{ route('regulacao.veiculos.lista') }}"
    abaTabela="abaVeiculos"
    linkPaginacao="{{ route('regulacao.veiculos.lista') }}"
/>

<!-- Modal Passageiros -->
<div class="modal fade" id="modalList" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Lista de Passageiros</h5>
                <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <div id="modalListBody" class="text-center py-1">
                    <div class="spinner-border text-success" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<a href="{{ url('web/regulacao/veiculos/viagens/create') }}" class="btn btn-primary btn-sm">+ Nova Viagem</a>



