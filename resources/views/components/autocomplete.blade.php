<div class="form-group  col-{{ $size }} ">
    <div class="w-100" data-autocomplete="{{ $id }}" data-endpoint="{{ $endpoint }}" >
        <label for="{{ $id }}-name" class="form-label  fw-semibold col-form-label-sm">{{ $label }}</label>
        <div class="row">
            <div class="col-3">
                <input
                    type="text"
                    id="{{ $id }}-id"
                    name="{{ $idField }}"
                    placeholder="Código"
                    value="{{ $valueId }}"
                    class="form-control border form-control-sm "
                    @if($disabled) disabled @endif
                    {{ $attributes }}>
            </div>
            <div class="col-9">
                <input
                    type="text"
                    id="{{ $id }}-name"
                    name="{{ $nameField }}"
                    placeholder="{{ $placeholder }}"
                    value="{{ $valueName }}"
                    class=" form-control border form-control-sm "
                    @if($disabled) disabled @endif
                    {{ $attributes }}>
                <div id="{{ $id }}-results"
                     class="position-absolute z-index-modal rounded-lg shadow-lg bg-white max-h-48 overflow-y-auto hidden"></div>
            </div>
        </div>

    </div>
</div>
