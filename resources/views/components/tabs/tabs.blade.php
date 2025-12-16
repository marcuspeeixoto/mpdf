@props(['tabs' => []])

<div>
    <!-- Abas -->
    <ul class="nav nav-tabs" role="tablist">
        @foreach($tabs as $id => $tab)
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                        id="{{ $id }}-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#{{ $id }}"
                        type="button"
                        role="tab">
                    {{ $tab['title'] }}
                </button>
            </li>
        @endforeach
    </ul>

    <!-- Conteúdo das abas -->
    <div class="tab-content mt-3">
        @foreach($tabs as $id => $tab)
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                 id="{{ $id }}"
                 role="tabpanel"
                 aria-labelledby="{{ $id }}-tab"
                 data-loaded="{{ $loop->first ? 'true' : 'false' }}"
                 data-content-id="content-{{ $id }}">

                @if($loop->first)
                    {{-- primeira aba já carregada --}}
                    @if(isset($tab['view']))
                        @include($tab['view'], $tab['data'] ?? [])
                    @elseif(isset($tab['route']))
                        {!! app()->call(app('router')->getRoutes()->getByName($tab['route'])->getActionName(), $tab['params'] ?? []) !!}
                    @elseif(isset($tab['content']))
                        {!! $tab['content'] !!}
                    @endif
                @else
                    {{-- placeholder --}}
                    <div class="text-muted p-3">Clique na aba para carregar o conteúdo...</div>

                    {{-- conteúdo real fica escondido --}}
                    <template id="content-{{ $id }}">
                        @if(isset($tab['view']))
                            {!! Blade::render("@include('".$tab['view']."', ".json_encode($tab['data'] ?? []).")") !!}
                        @elseif(isset($tab['route']))
                            {!! app()->call(app('router')->getRoutes()->getByName($tab['route'])->getActionName(), $tab['params'] ?? []) !!}
                        @elseif(isset($tab['content']))
                            {!! $tab['content'] !!}
                        @endif
                    </template>
                @endif

            </div>
        @endforeach
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const tabEls = document.querySelectorAll('[data-bs-toggle="tab"]');

            tabEls.forEach(tab => {
                tab.addEventListener('shown.bs.tab', function (e) {
                    const targetId = e.target.getAttribute('data-bs-target').replace('#', '');
                    const pane = document.getElementById(targetId);

                    if (pane && pane.dataset.loaded === "false") {
                        const tplId = pane.dataset.contentId;
                        const tpl = document.getElementById(tplId);

                        if (tpl) {
                            pane.innerHTML = tpl.innerHTML;
                            pane.dataset.loaded = "true";
                        }
                    }
                });
            });
        });
    </script>
@endpush
