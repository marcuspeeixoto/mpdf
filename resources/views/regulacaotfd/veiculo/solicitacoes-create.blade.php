<form id="criaSolicitacao" action="{{ route('regulacao.veiculos.destinos.store') }}" method="POST" data-ajax-form>
    @csrf
    @include('regulacaotfd.veiculo.solicitacoes-inputs')
    <div class="modal-footer">
        <button type="submit" class="btn btn-success mt-3 btn-sm " form="criaSolicitacao">Salvar</button>
        <button type="button" class="btn btn-secondary mt-3 btn-sm" data-bs-dismiss="modal">Cancelar</button>
    </div>
</form>
