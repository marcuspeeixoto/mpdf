@props([
    'tabs' => [], // ['id_da_aba' => ['title' => 'Título', 'route' => 'nome.da.rota']]
])

<div>
    <!-- Abas -->
    <ul class="nav nav-tabs " id="ajaxTabsComponent" role="tablist">
        @foreach($tabs as $id => $tab)
            <li class="nav-item " role="presentation">
                <button class="nav-link py-1 px-2 {{ $loop->first ? 'active' : '' }} "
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
    <div class="tab-content mt-1">
        @foreach($tabs as $id => $tab)
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                 id="{{ $id }}"
                 role="tabpanel">
                <div class="text-center py-4">? Carregando...</div>
            </div>
        @endforeach
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const tabs = {
                @foreach($tabs as $id => $tab)
                "{{ $id }}": "{{ route($tab['route']) }}",
                @endforeach
            };

            // Inicializa autocompletes das abas visíveis
            function initAutocompletesInTab(tabPane) {
                tabPane.querySelectorAll('[data-autocomplete]').forEach(wrapper => {
                    if (!wrapper.dataset.autocompleteInitialized) {
                        window.initAutocompleteBlade(wrapper);
                        wrapper.dataset.autocompleteInitialized = 'true';
                    }
                });
            }

            function loadTabContent(tabId, url) {
                const tabPane = document.getElementById(tabId);

                    tabPane.innerHTML = '<div class="text-left py-4">? Carregando...</div>';
                    fetch(url)
                        .then(res => res.text())
                        .then(html => {
                            tabPane.innerHTML = html;
                            tabPane.dataset.loaded = "true";

                            // Inicializa Flatpickr
                            tabPane.querySelectorAll('input[type="date"], .flatpickr').forEach(input => {
                                flatpickr(input, { dateFormat: "d/m/Y", locale: "pt" });
                            });

                            initAutocompletesInTab(tabPane);

                            tabPane.querySelectorAll('[data-ajax-table]').forEach(table => {
                                const tableId = table.dataset.tableId;
                                const rota = table.dataset.rota;
                                if (tableId && rota) {
                                    initAjaxTable(tableId, rota);
                                }
                            });


                        })
                        .catch(() => {

                            tabPane.innerHTML = '<div class="text-danger">Erro ao carregar conteúdo</div>';
                        });
            }

            // Inicializa autocompletes da aba ativa no carregamento
            document.querySelectorAll('.tab-pane.active').forEach(initAutocompletesInTab);

            // Evento de mudança de aba
            document.querySelectorAll('#ajaxTabsComponent button[data-bs-toggle="tab"]').forEach(tab => {
                tab.addEventListener('shown.bs.tab', function(e) {
                    const target = e.target.getAttribute("data-bs-target").replace('#','');
                    if(tabs[target]) loadTabContent(target, tabs[target]);
                });
            });

            // Carrega a primeira aba automaticamente
            const firstTab = document.querySelector('#ajaxTabsComponent button.nav-link.active').getAttribute("data-bs-target").replace('#','');
            if(tabs[firstTab]) loadTabContent(firstTab, tabs[firstTab]);

        });
    </script>
@endpush
