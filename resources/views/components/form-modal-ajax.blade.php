<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true"
     data-reload="{{ $modalReload }}" data-modal>
    <div class="modal-dialog modal-xl">
        <div class="modal-content p-2">
            <div class="modal-header">
                <h5 class="modal-title">{{ $modalTitle }}</h5>
            </div>
            <x-ajax-form
                formAjaxId="{{ $formAjaxId }}"
                formAjaxAction="{{ route('regulacao.veiculos.destinos.store') }}"
                formAjaxMethod="{{ $modalMethod }}"
                formAjaxSubmitLabel="{{ $formAjaxSubmitLabel }}">
                {{ $slot }}
            </x-ajax-form>
        </div>
    </div>
</div>


