<x-table
    id="saidas"
    :headers="[
        ['label' => 'Paciente', 'field' => 'z01_v_nome'],
        ['label' => 'Data Saída', 'field' => 'tf18_d_datasaida'],
        ['label' => 'Destino', 'field' => 'tf03_c_descr'],
//        ['label' => 'Data Retorno', 'field' => 'tf18_d_dataretorno']
    ]"
    :dados="$destinos"
    :filters="[
        ['label' => 'Data Saída', 'name' => 'datasaida', 'type' => 'date', 'placeholder' => 'Buscar data saída'],
        ['label' => 'Paciente', 'name' => 'paciente', 'type' => 'autocomplete', 'endpoint' => url('/web/regulacao/veiculos/cgs/buscar'), 'placeholder' => 'Buscar por paciente'],
        ['label' => 'Destino', 'name' => 'destino', 'type' => 'autocomplete', 'endpoint' => url('/web/regulacao/destinos/buscar'), 'placeholder' => 'Buscar destino'],
    ]"
    :actions="[
        ['type' => 'link', 'label' => 'Editar', 'route' => 'regulacao.veiculos.passageiros.edit', 'param' => 'tf19_i_codigo', 'class' => 'warning'],
        ['type' => 'button', 'label' => 'Excluir', 'route' => 'regulacao.veiculos.destino.delete', 'param' => 'tf19_i_codigo', 'method' => 'DELETE', 'class' => 'danger', 'confirm' => 'Deseja realmente excluir este registro?'],
    ]"
    rota="{{ route('regulacao.veiculos.solicitacoes') }}"
    abaTabela="abaSolicitacoes"
    linkPaginacao="{{ route('regulacao.veiculos.solicitacoes') }}"
/>
<button type="button" class="btn btn-success btn-sm  mt-3" data-bs-toggle="modal" data-bs-target="#modalForm">
    + Nova Solicitação
</button>
<!-- Modal -->
<div class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="modalFormLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="modalFormLabel">Nova Solicitação</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                @include('regulacaotfd.veiculo.solicitacoes-create')
            </div>
        </div>
    </div>
</div>
