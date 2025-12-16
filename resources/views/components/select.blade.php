<div class="form-group col-{{ $size }}">
    <label for="{{ $id }}" class="form-label fw-semibold col-form-label-sm">
        {{ $label }}
    </label>

    <select name="{{ $name }}" id="{{ $id }}" class="form-select form-select-sm">
        <option value=""></option>
        @foreach($options as $option)
            <option value="{{ $option->codigo }}"
                {{ (string) $selected === (string) $option->codigo ? 'selected' : '' }}>
                {{ $option->descr }}
            </option>
        @endforeach
    </select>
</div>
