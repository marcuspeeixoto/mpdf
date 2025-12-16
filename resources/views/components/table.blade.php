@props([
    'headers',
    'dados',
    'filters' => [],
    'actions' => [],
    'rota',
    'id' => 'table', // id único por instância
])

<div>
    <!-- 🔎 Form de busca (fica fixo, não é recarregado) -->
    @if(count($filters) > 0)
        <form id="filterForm-{{ $abaTabela }}" class="mb-2" action="{{ $linkPaginacao }}"  method="GET"  >
            <div class="row g-12 d-flex align-items-center">
                @foreach($filters as $filter)
                        @if($filter['type'] === 'text')
                        <div class="col-md-4">
                            <label for="{{ $filter['name'] }}" class="form-label fw-semibold col-form-label-sm">
                                {{ $filter['label'] }}
                            </label>
                            <input type="text" name="{{ $filter['name'] }}" value="{{ request($filter['name']) }}"
                                   class="form-control form-control-sm" placeholder="{{ $filter['placeholder'] ?? $filter['label'] }}">
                        </div>
                        @elseif($filter['type'] === 'date')
                        <div class="col-md-2">
                            <label for="{{ $filter['name'] }}" class="form-label fw-semibold col-form-label-sm ">
                                {{ $filter['label'] }}
                            </label>
                            <input type="date" name="{{ $filter['name'] }}" value="{{ request($filter['name']) }}"
                                   class="w-10 form-control form-control-sm">
                        </div>
                        @elseif($filter['type'] === 'select')
                        <div class="col-md-4">
                            <label for="{{ $filter['name'] }}" class="form-label fw-semibold col-form-label-sm">
                                {{ $filter['label'] }}
                            </label>
                            <select name="{{ $filter['name'] }}" class="form-control form-control-sm ">
                                <option value="">-- {{ $filter['placeholder'] ?? $filter['label'] }} --</option>
                                @foreach($filter['options'] as $value => $text)
                                    <option value="{{ $value }}" @selected(request($filter['name']) == $value)>
                                        {{ $text }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @elseif($filter['type'] === 'autocomplete')
                        <div class="col-md-4">
                            <x-autocomplete
                                id="{{ $filter['name'].$abaTabela }}"
                                nameField="{{ $filter['name'].'nome' }}"
                                idField="{{ $filter['name'].'id_field' }}"
                                name="{{ $filter['name'].'id' }}"
                                label="{{ $filter['label'] }}"
                                size="12"
                                placeholder="{{ $filter['placeholder'] ?? '' }}"
                                endpoint="{{ $filter['endpoint'] }}"
                            />
                        </div>
                        @endif

                @endforeach

                <div class="pt-2 col-md-2 align-self-end">
                    <button type="submit" class="btn btn-success btn-sm">Buscar</button>
                    <button type="button" class="btn btn-secondary btn-sm" id="btnReset-{{ $abaTabela }}">Limpar</button>
                </div>
            </div>
        </form>
    @endif

    <!-- 📦 Container da tabela (este sim será recarregado via AJAX) -->
    <div  id="tableContainer-{{ $abaTabela }}"
         data-ajax-table
         data-table-id="{{ $abaTabela }}"
         data-rota="{{ $rota }}">
        @include('components.table-partials.table-body', [
            'headers' => $headers,
            'dados'   => $dados,
            'actions' => $actions
        ])
    </div>
</div>
@once
    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                initAjaxTable("{{ $abaTabela }}", "{{ $linkPaginacao }}");
            });
        </script>
    @endpush
@endonce

