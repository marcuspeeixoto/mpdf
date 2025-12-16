@props([
    'label',
    'id' => null,
    'name' => null,
    'type' => 'text',
    'size' => 'md-6',
    'required' => false,
    'placeholder' => '',
    'help' => '',
    'class' => '',
    'valueInput' => ''
])

@php
    $id = $id ?? $name;
    $name = $name ?? $id;
    if ($type === 'date' && !empty($valueInput)) {
        try {
            // se for Carbon, objeto Date ou string, padroniza para Y-m-d
            $valueInput = \Carbon\Carbon::parse($valueInput)->format('Y-m-d');
        } catch (\Exception $e) {
            // mantém o valor original caso não consiga converter
        }
    }
@endphp

<div class="form-group col-{{ $size }} {{ $class }}">
    <div class="col align-items-center">
        <div class="col-auto">
            <label for="{{ $id }}" class="form-label fw-semibold col-form-label-sm">
                {{ $label }}
                @if($required) <span class="text-danger">*</span> @endif
            </label>
        </div>
        <div class="col">
            <input
                type="{{ $type }}"
                class="form-control form-control-sm"
                id="{{ $id }}"
                value="{{ $valueInput }}"
                name="{{ $name }}"
                placeholder="{{ $placeholder }}"
                @if($required) required @endif
                {{ $attributes }}
            >
            @if($help)
                <div class="form-text">{{ $help }}</div>
            @endif
        </div>
    </div>
</div>
@push('scripts')
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function () {
            flatpickr('input[type="date"]:not([disabled]):not([readonly])', {
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d/m/Y",
                locale: "pt"
            });
        });
    </script>
@endpush
