<table class="table table-sm table-bordered table-striped  table-light table-condensed" >
    <thead class="table-light">
    <tr>
        @foreach($headers as $header)
            <th class="text-center">{{ $header['label'] }}</th>
        @endforeach
        @if(count($actions) > 0)
            <th class="text-center">Ações</th>
        @endif
    </tr>
    </thead>
    <tbody class="">
    @forelse($dados as $row)
        <tr class="">
            @foreach($headers as $header)
                <td class="text-center">
                    @if(\Carbon\Carbon::hasFormat(data_get($row, $header['field']), 'Y-m-d H:i:s'))
                        {{ \Carbon\Carbon::parse(data_get($row, $header['field']))->format('d/m/Y H:i:s') }}
                    @elseif(\Carbon\Carbon::hasFormat(data_get($row, $header['field']), 'Y-m-d'))
                        {{ \Carbon\Carbon::parse(data_get($row, $header['field']))->format('d/m/Y') }}
                    @else
                        {{ data_get($row, $header['field']) }}
                    @endif
                </td>
            @endforeach

            @if(count($actions) > 0)
                <td class="text-center">
                    @foreach($actions as $action)
                        @if($action['type'] === 'link')
                            <a href="{{ route($action['route'], $row->{$action['param']}) }}"
                               class="btn btn-sm btn-xs btn-{{ $action['class'] ?? 'primary' }}">
                                {{ $action['label'] }}
                            </a>
                        @elseif($action['type'] === 'button')
                            <form method="POST"
                                  action="{{ route($action['route'], $row->{$action['param']}) }}"
                                  style="display:inline;"
                                  data-ajax-form-delete
                                  data-confirm="{{ $action['confirm'] ?? 'Tem certeza que deseja excluir?' }}">
                                @csrf
                                @method($action['method'] ?? 'DELETE')
                                <button type="submit" class="btn  btn-sm btn-xs btn-{{ $action['class'] ?? 'danger' }}">
                                    {{ $action['label'] }}
                                </button>
                            </form>
                        @elseif($action['type'] === 'list-modal')
                            <button
                                type="button"
                                class="btn btn-sm btn-xs btn-{{ $action['class'] ?? 'info' }}"
                                data-id="{{ $row->{$action['param']} }}"
                                data-action="{{ route($action['route'], $row->{$action['param']}) }}"
                                onclick="openListModal(this)">
                                {{ $action['label'] }}
                            </button>
                        @endif
                    @endforeach
                </td>
            @endif
        </tr>
    @empty
        <tr>
            <td colspan="{{ count($headers) + (count($actions) > 0 ? 1 : 0) }}" class="text-center">
                Nenhum registro encontrado
            </td>
        </tr>
    @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-center">
    @php
        $filtros = request()->except('page');
        if (isset($abaTabela)) $filtros['abaTabela'] = $abaTabela;
    @endphp

    @if($linkPaginacao)
        {!! $dados->withPath($linkPaginacao)->appends($filtros)->fragment($abaTabela ?? '')->links() !!}
    @else
        {!! $dados->appends($filtros)->fragment($abaTabela ?? '')->links() !!}
    @endif
</div>
