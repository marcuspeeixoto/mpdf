<?php

    use App\Support\String\StringHelper;

    // Gera um identificador único (UUID) hexadecimal de 32 caracteres.
    $uuid = bin2hex(random_bytes(16));

    // Define o ID do componente, utilizando um valor padrão caso não esteja definido nas variáveis do componente.
    $id = isset($variaveisComponents['id'])
        ? $variaveisComponents['id']
        : 'server-side-grid';

    // Define $multiSelect com o valor de 'multiSelect' ou false se não existir.
    $multiSelect = isset($variaveisComponents['multiSelect'])
        ? $variaveisComponents['multiSelect']
        : false;

    // Define $rowClick com o valor de 'multiSelect' ou false (possível erro lógico).
    $rowClick = isset($variaveisComponents['rowClick'])
        ? $variaveisComponents['rowClick']
        : false;

    // Define $rowClickFunction com o valor de 'rowClickFunction' ou false se não existir.
    $rowClickFunction = isset($variaveisComponents['rowClickFunction'])
        ? $variaveisComponents['rowClickFunction']
        : false;

    // Define $rowDoubleClick com o valor de 'multiSelect' ou false (possível erro lógico).
    $rowDoubleClick = isset($variaveisComponents['rowDoubleClick'])
        ? $variaveisComponents['rowDoubleClick']
        : false;

    $loadFunction = isset($variaveisComponents['loadFunction'])
        ? $variaveisComponents['loadFunction']
        : null;

    // Define $rowDoubleClickFunction com o valor de 'rowDoubleClickFunction' ou false se não existir.
    $rowDoubleClickFunction = isset($variaveisComponents['rowDoubleClickFunction'])
        ? $variaveisComponents['rowDoubleClickFunction']
        : false;

    // Define a classe CSS do componente, com um valor padrão caso não esteja definido.
    $class = isset($variaveisComponents['class'])
        ? $variaveisComponents['class']
        : 'grid-container-3b7d7b0517f09';

    // Define as colunas do grid. Caso não haja definição, utiliza um array padrão com três elementos "#".
    $columns = isset($variaveisComponents['columns'])
        ? $variaveisComponents['columns']
        : ['#', '#', '#'];

    // Define a URL da API que será usada pelo grid, com valor padrão vazio.
    $apiUrl = isset($variaveisComponents['apiUrl'])
        ? $variaveisComponents['apiUrl']
        : '';

    // Define o número de registros por página no grid. O padrão é 10.
    $perPage = isset($variaveisComponents['perPage'])
        ? $variaveisComponents['perPage']
        : 10;

    // Define se a altura da tabela de listegem será automatica ou limitada
    $fixedHeight = isset($variaveisComponents['fixedHeight'])
        ? $variaveisComponents['fixedHeight']
        : '';

    // Indica se a funcionalidade de busca está habilitada. O padrão é true (desabilitado).
    $search = isset($variaveisComponents['search'])
        ? $variaveisComponents['search']
        : false;

    // Indica se a funcionalidade de ordenação está habilitada. O padrão é true (desabilitado).
    $sort = isset($variaveisComponents['sort'])
        ? $variaveisComponents['sort']
        : false;

    // Indica se a funcionalidade de fixedHeader está habilitada. O padrão é true (desabilitado).
    $fixedHeader = isset($variaveisComponents['fixedHeader'])
        ? $variaveisComponents['fixedHeader']
        : false;

    // Sanitiza o valor do ID, transformando-o para minúsculas e removendo caracteres não alfanuméricos.
    $idSanitize = preg_replace('/[^A-Za-z0-9]/', '', $id);

    // Extrai os rótulos ("label") das colunas, caso existam. Caso contrário, resultará em um array vazio.
    $labels = array_column($columns, 'label');

    // Extrai os nomes das colunas, caso existam. Caso contrário, resultará em um array vazio.
    $columnsNames = array_column($columns, 'name');

    // Define a mensagem exibida quando a tabela está vazia na primeira carga. O padrão é 'Mensagem de teste'.
    $emptyTableFirstLoadMessage = isset($variaveisComponents['emptyTableFirstLoadMessage'])
        ? StringHelper::convertToUtf8($variaveisComponents['emptyTableFirstLoadMessage'])
        : 'Nenhum item foi encontrado';

    // Define $editFunction com o valor de 'multiSelect' ou false (possível erro lógico).
    $editFunction = isset($variaveisComponents['editFunction'])
        ? $variaveisComponents['editFunction']
        : false;

    // Define $deleteFunction com o valor de 'multiSelect' ou false (possível erro lógico).
    $deleteFunction = isset($variaveisComponents['deleteFunction'])
        ? $variaveisComponents['deleteFunction']
        : false;

    // Define $listFunction com o valor de 'multiSelect' ou false (possível erro lógico).
    $listFunction = isset($variaveisComponents['listFunction'])
        ? $variaveisComponents['listFunction']
        : false;

    // Define $observerFunction com o valor de 'observerFunction' ou false (possível erro lógico).
    $observerFunction = isset($variaveisComponents['observerFunction'])
        ? $variaveisComponents['observerFunction']
        : false;

    $infiniteScroll = isset($variaveisComponents['infiniteScroll'])
        ? $variaveisComponents['infiniteScroll']
        : false;

    // Inclui o arquivos CSS
    includeOnceAsset('css', '/libs/renderComponents/src/components/tables/gridJs/serverSideGrid/serverSide.css');
    includeOnceAsset('css', '/libs/renderComponents/src/components/tables/gridJs/mermaid.min.css');
    includeOnceAsset('css', '/libs/renderComponents/src/components/icons/cursor-arrow-rays/cursor-arrow-rays.css');
    includeOnceAsset('css', '/libs/renderComponents/src/components/icons/cursor-arrow-ripple/cursor-arrow-ripple.css');
    includeOnceAsset('css', '/libs/renderComponents/src/components/icons/pencil-square/pencil-square.css');
    includeOnceAsset('css', '/libs/renderComponents/src/components/icons/list-bullet/list-bullet.css');

    // Inclui o arquivos JavaScript
    includeOnceAsset('js', '/libs/renderComponents/src/components/tables/gridJs/serverSideGrid/serverSide.js');
    includeOnceAsset('js', '/libs/renderComponents/src/components/tables/gridJs/gridjs.umd.js');
?>

<style>
    <?php if(!empty($fixedHeight)): ?>
        #<?=$idSanitize?> .gridjs-wrapper {
            max-height: <?=$fixedHeight?> !important;
        }
    <?php endif; ?>

    <?php if(!empty($infiniteScroll)): ?>
        #<?=$idSanitize?> .gridjs-pages{
            visibility: hidden;
        }
    <?php endif; ?>

</style>

<div id="gridjsContent<?=$uuid?>" class="<?=$class?> <?=(empty($apiUrl))?'hidden-gridjs-component':''?>">
    <div id="contentBox-0a0a" class="content-box-gridjs-component">

        <!-- Header da tabela -->
        <div class="row-gridjs-component">

            <!-- Barra de pesquisa -->
            <div class="search-input-container-gridjs-component">
                <?php if($search): ?>
                    <svg class="search-icon-gridjs-component" width="20" height="20" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" />
                    </svg>

                    <input id="searchInput<?=$uuid?>" type="text" class="search-input-gridjs-component" placeholder="Pesquisar em todas as colunas...">
                <?php endif; ?>


            </div>

            <!-- Botão de configurações da tabela -->
            <div style="display: flex;">

                <div style="display: flex; align-content: center; align-items: center; justify-content: center; margin-right: 20px;">
                    <?php if($rowClick): ?>
                        <span class="tooltip-8653X">
                            <icon id="iconRowClick" class="icon cursor-arrow-rays"></icon>
                            <span class="tooltip-text-8653X">
                                <?= StringHelper::convertToUtf8('Esta tabela permite a execução de ações ao clicar em suas linhas.') ?>
                            </span>
                        </span>
                    <?php endif; ?>

                    <?php if($rowDoubleClick): ?>
                        <span class="tooltip-8653X">
                            <icon id="iconRowDoubleClick" class="icon cursor-arrow-ripple"></icon>
                            <span class="tooltip-text-8653X">
                                <?= StringHelper::convertToUtf8('Esta tabela permite a execução de ações ao dar um duplo clique em suas linhas.') ?>
                            </span>
                        </span>
                    <?php endif; ?>
                </div>

                <?php if(!empty($columnsNames)): ?>
                    <!-- Botão de configurações -->
                    <button id="dropdownToggleButton<?=$uuid?>" class="dropdown-settings-button-gridjs-component" type="button">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                        </svg>

                        <?= StringHelper::convertToUtf8('Configurações') ?>
                    </button>

                    <!-- Menu dropdown -->
                    <div id="dropdownToggle<?=$uuid?>" class="dropdown-settings-menu-gridjs-component hidden-gridjs-component">

                        <div class="clear-filter-gridjs-component" onclick="cleanFilters<?=$uuid?>()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 1.664 1.664M21 21l-1.5-1.5m-5.485-1.242L12 17.25 4.5 21V8.742m.164-4.078a2.15 2.15 0 0 1 1.743-1.342 48.507 48.507 0 0 1 11.186 0c1.1.128 1.907 1.077 1.907 2.185V19.5M4.664 4.664 19.5 19.5" />
                            </svg>
                            <span class="tooltip-gridjs-component">Limpar filtros</span>
                        </div>

                        <!-- Pesquisa por colunas -->
                        <div class="content-search-column-gridjs-component">
                            <div class="label-search-column-gridjs-component">
                                <span class="span-label-search-column-gridjs-component">
                                    Pesquisa por colunas:
                                </span>

                                <div id="warningLabelColumn<?=$uuid?>" class="warning-label-search-column-gridjs-component hidden-gridjs-component">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg>
                                    Selecione alguma coluna para a pesquisa
                                </div>

                                <div id="warningLabelSearch<?=$uuid?>" class="warning-label-search-input-gridjs-component hidden-gridjs-component">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg>
                                    <?= StringHelper::convertToUtf8('Busque um termo relacionado à coluna selecionada.') ?>
                                </div>
                            </div>

                            <div class="sub-content-search-column-gridjs-component">
                                <select class="select-column-search-gridjs-component" id="selectColumnSearch<?=$uuid?>">
                                    <option value="">Selecione</option>

                                    <?php foreach ($columns as $i => $column): ?>
                                        <?php
                                            if(!empty($column['ignore']) || !empty($column['label']['hidden'])) {
                                                continue;
                                            }

                                            $value = $column['name'];
                                            if(strpos(strtolower($value), ' as ') !== false) {
                                                $valueExploded = explode(' as ', $value);
                                                if(!empty($valueExploded[1])) {
                                                    $value = trim($valueExploded[1]);
                                                }
                                            }

                                        ?>
                                        <option value="<?= $value ?>">
                                            <?php
                                                if (is_array($column['label']) && isset($column['label']['name'])) {
                                                    echo $column['label']['name'];
                                                } else {
                                                    echo $column['label'];
                                                }
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <div class="search-column-input-container-gridjs-component">
                                    <svg class="search-column-icon-gridjs-component" width="20" height="20" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" />
                                    </svg>

                                    <input type="text" id="inputColumnSearch<?=$uuid?>" placeholder="Pesquisar na coluna selecionada..." class="input-column-search-gridjs-component">
                                </div>
                            </div>
                        </div>

                        <!-- Acordion de checkbox de vizibilidade -->
                        <div class="accordion-settings-menu">
                            <div class="accordion-item">
                                <div class="accordion-header-gridjs-component" onclick="toggleAccordionGridjsComponent(event)">
                                    <span>Visibilidade das Colunas</span>

                                    <div class="icon-toggle">
                                        <svg class="icon-expand" xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>

                                        <svg class="icon-collapse hidden-gridjs-component" xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="accordion-content-gridjs-component hidden-gridjs-component">
                                    <ul class="dropdown-list-gridjs-component">
                                        <?php foreach ($columns as $i => $column): ?>
                                            <?php
                                                if(!empty($column['ignore']) || !empty($column['label']['hidden'])) {
                                                    continue;
                                                }
                                                $value = $column['name'];
                                                if(strpos(strtolower($value), ' as ') !== false) {
                                                    $valueExploded = explode(' as ', $value);
                                                    if(!empty($valueExploded[1])) {
                                                        $value = trim($valueExploded[1]);
                                                    }
                                                }
                                            ?>
                                            <li>
                                                <div class="dropdown-item-gridjs-component">
                                                    <?php
                                                        $displayLabel = is_array($column['label']) && isset($column['label']['name']) ? $column['label']['name'] : $column['label'];
                                                    ?>
                                                    <input class="checkbox-settings-menu-gridjs-component" id="checkbox-item-<?=$i?>" type="checkbox" data-label="<?=$displayLabel?>" name="gridColumns<?=$uuid?>" value="<?= $value ?>" checked>

                                                    <label for="checkbox-item-<?=$i?>" class="label-settings-menu-gridjs-component">
                                                        <?=$displayLabel?>
                                                    </label>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php endif; ?>
            </div>
        </div>
    </div>

    <div id="<?=$id?>"></div>
</div>

<div id="gridEmptyContent<?=$uuid?>" class="<?=(empty($apiUrl))?'':'hidden-gridjs-component'?>">
    <div class="empty-table-gridjs-component">
        <div class="icon-container-empty-table-gridjs-component">
            <svg class="search-icon-empty-table-gridjs-component" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" />
            </svg>
        </div>

        <div id="title-empty-table-gridjs-component-<?=$idSanitize?>" class="title-empty-table-gridjs-component">
            <?= !empty($emptyTableFirstLoadMessage) ? StringHelper::convertToUtf8($emptyTableFirstLoadMessage) : 'Nenhum registro encontrado'; ?>
        </div>

        <div class="message-empty-table-gridjs-component">
            <?= StringHelper::convertToUtf8($emptyTableFirstLoadMessage) ?>
        </div>
    </div>
</div>


<div id="auxiliarySpansServerSideGrid<?=$uuid?>">

</div>

<script>
    let grid<?=$uuid?>;
    let selectedData<?=$uuid?> = [];
    let totalRegistros<?=$uuid?> = 0;
    const totalPerPage<?=$uuid?> = <?= $perPage ?>;
    let urlApiBase<?=$uuid?> = '<?= $apiUrl ?>';
    let gridColumns<?= $uuid ?> = [];
    let labels<?= $uuid ?> = <?=json_encode($labels)?>;

    const target<?= $uuid ?> = document.getElementById('<?= $id ?>');
    let timeoutId<?= $uuid ?> = null;

    let currentPage<?=$uuid?> = 0;
    let allData<?=$uuid?> = [];
    let cleanupGridJsInfiniteScroll<?=$uuid?> = null;

    function initializeGrid<?=$uuid?>(url = null) {
        let elapsedTime = 0;

        if (isGridJsAvailable()) {
            const gridElement<?=$uuid?> = document.getElementById('<?=$id?>');
            gridElement<?=$uuid?>.innerHTML = '';
            const gridOptions = createGridOptions<?=$uuid?>(url);

            // cria e renderiza o grid
            grid<?=$uuid?> = new gridjs.Grid(gridOptions).render(gridElement<?=$uuid?>);

            <?php if($rowClick): ?>
                setupRowClickEvent<?=$uuid?>();
            <?php endif; ?>

            <?php if($rowDoubleClick): ?>
                setupDoubleClickEvent<?=$uuid?>();
            <?php endif; ?>

            setTimeout(() => {
                <?php if(!empty($loadFunction)): ?>;
                    <?= $loadFunction ?>('<?=$uuid?>', grid<?=$uuid?>, gridElement<?=$uuid?>);
                <?php endif; ?>
                <?php if(!empty($infiniteScroll)): ?>
                    cleanupGridJsInfiniteScroll<?=$uuid?> = gridJsInfiniteScroll<?=$uuid?>(grid<?=$uuid?>, {
                        target: document.getElementById('<?=$id?>'),
                        threshold: 150,
                        perPage: <?= $perPage ?>
                    });
                <?php endif; ?>
            }, 2000);
        } else if (elapsedTime < maxDuration) {
            elapsedTime += checkInterval;
            setTimeout(initializeGrid<?=$uuid?>, checkInterval);
        } else {
            console.error('Grid.js não foi carregado após 10 segundos.');
        }
    }

    function isGridJsAvailable()
    {
        return typeof gridjs !== 'undefined' && typeof gridjs.Grid !== 'undefined';
    }

    function createGridOptions<?=$uuid?>(url = null)
    {
        // Filtrando itens vazios ou nulos
        let labelsFilter = labels<?= $uuid ?>.filter(item => item !== undefined && item !== null && item !== "");

        // Converte para o formato padronizado
        let formattedColumns = formatColumns(labelsFilter)

        // Converte para formato Grid.js usando a função convertToGridJsColumns
        gridColumns<?= $uuid ?> = convertToGridJsColumns(formattedColumns);

        <?php if($rowClick): ?>
            addCustomColumn<?=$uuid?>(gridColumns<?= $uuid ?>);
        <?php endif; ?>

        const options = {
            columns: gridColumns<?= $uuid ?>,
            search: false,
            <?= ($fixedHeader) ? 'fixedHeader: true' : 'fixedHeader: false'; ?>,
            <?= ($sort) ? 'sort: true' : 'sort: false'; ?>,
            language: getLanguageOptions<?=$uuid?>()
        };

        if(!url){
            urlApiBase<?=$uuid?> = '<?=$apiUrl?>';
        } else {
            urlApiBase<?=$uuid?> = url;
        }

        if (urlApiBase<?=$uuid?>.trim()) {
            options.server = getServerOptions<?=$uuid?>(urlApiBase<?=$uuid?>);

            <?php if($sort): ?>
                options.sort = getSortOptions<?=$uuid?>(urlApiBase<?=$uuid?>);
            <?php endif; ?>

            options.pagination = getPaginationOptions<?=$uuid?>(urlApiBase<?=$uuid?>);
        } else {
            options.data = [];
        }

        return options;
    }

    function generateUUID() {
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
            const r = Math.random() * 16 | 0;
            const v = (c === 'x') ? r : (r & 0x3 | 0x8);
            return v.toString(16);
        });
    }

    function toNameClass(text) {
        return text
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .replace(/[^a-zA-Z0-9\s]/g, "")
            .trim()
            .toLowerCase()
            .replace(/\s+/g, "_");
    }

    function convertToGridJsColumns(columnsConfig) {
        return columnsConfig.map(col => {
            const isNumeric = typeof cell === 'number' || (typeof cell === 'string' && /^\d+$/.test(cell));
            const alignment = col.align || (isNumeric ? 'center' : 'left');

            if (!col.label) {
                console.error("Erro: Parâmetro 'label' é obrigatório para colunas Grid.js");
                return null;
            }

            if(col.action) {
                return {
                    id: col.id || col.name || '',
                    name: gridjs.html(`<div style="text-align: ${alignment};">${col.label}</div>`),
                    width: col.width || 'auto',
                    sort: false,
                    formatter: (_, row) => {
                        const actions = [];
                        if (col.action.edit) {
                            actions.push(
                                gridjs.h('button', {
                                    className: 'btn-UU78HH solid-UU78HH info-UU78HH sm-UU78HH btn-edit',
                                    onClick: () => {
                                        <?= $editFunction ?>(row)
                                    }
                                }, [
                                    gridjs.h('i', {
                                        className: 'icon pencil-square'
                                    }),
                                ])
                            );
                        }

                        if (col.action.delete) {
                            actions.push(
                                gridjs.h('button', {
                                    className: 'btn-UU78HH solid-UU78HH danger-UU78HH sm-UU78HH btn-delete',
                                    onClick: () => {
                                        <?= $deleteFunction ?>(row)
                                    }
                                }, [
                                    gridjs.h('i', {
                                        className: 'icon trash'
                                    }),
                                ])
                            );
                        }

                        if(col.action.list){
                            actions.push(
                                gridjs.h('button', {
                                    className: 'btn-UU78HH solid-UU78HH success-UU78HH sm-UU78HH btn-list',
                                    onClick: () => {
                                        <?= $listFunction ?>(row)
                                    }
                                }, [
                                    gridjs.h('i', {
                                        className: 'icon list-bullet'
                                    }),
                                ])
                            );
                        }

                        return gridjs.h('div', { className: 'div-content-button-UU78HH' }, actions);
                    }
                };
            }

            return {
                id: col.id || col.name || '',
                name: gridjs.html(col.label),
                label: gridjs.html(`<div style="text-align: ${alignment};">${col.label}</div>`),
                width: col.width || 'auto',
                sort: col.sort !== undefined ? col.sort : true,
                hidden: col.hidden ? col.hidden : false,
                formatter: (cell) => {
                    let uuid = generateUUID();

                    return gridjs.html(`
                        <span class="content-cell-${toNameClass(col.label)}" style="display: flex; justify-content: ${alignment}">
                            <p id="resumo-tooltip-${uuid}">${cell}</p>
                            <span id="text-tooltip-${uuid}" class="tooltip-default-K835A" style="display: none; white-space: break-spaces; max-width: 500px;">${cell}</span>
                        </span>
                    `);
                }
            };
        }).filter(col => col !== null); // Remove colunas inválidas (sem label)
    }

    function formatColumns(labelsFilter) {
        return labelsFilter.map(item => {
            if(item.action){
                return {
                    id: generateUUID(),
                    label: item.label || item.name || '',
                    width: item.width || 'auto',
                    align: item.align || 'center',
                    sort: item.sort !== undefined ? item.sort : true,
                    action: item.action
                };
            }
            // Se for string, converte para objeto com label
            if (typeof item === 'string') {
                return { id:generateUUID(), name:item, label: item, align: 'center' };
            }
            // Se for objeto, garante que tenha propriedade label
            else if (typeof item === 'object') {
                // Se tiver propriedade 'name', usa como label
                if(item.hidden){
                    return {
                        id: generateUUID(),
                        name: item.name,
                        label: item.name,
                        width: 'auto',
                        align: 'center',
                        sort: false,
                        hidden: true
                    };
                }
                else if (item.name) {
                    return {
                        id: generateUUID(),
                        name: item.name,
                        label: item.name,
                        width: item.width || 'auto',
                        align: item.align || 'center',
                        sort: item.sort !== undefined ? item.sort : true
                    };
                }
                // Se não tiver nem name, usa o primeiro valor como label
                else {
                    const firstKey = Object.keys(item)[0];
                    return {
                        id: generateUUID(),
                        name: firstKey || '',
                        label: firstKey || '',
                        width: item.width || 'auto',
                        align: item.align || 'center',
                        sort: item.sort !== undefined ? item.sort : true
                    };
                }
            }
            return null;
        }).filter(col => col !== null);
    }

    function addCustomColumn<?=$uuid?>(itemArray, toggleFunction = "toggleSelection<?=$uuid?>", iconClass = "icon m-8653X", columnWidth = '35px') {
        // Adiciona um item customizado ao início do array
        itemArray.unshift({
            name: gridjs.html(`<i onclick="${toggleFunction}(this)" class="${iconClass}"></i>`),
            sort: false,
            width: columnWidth,
            align: 'center'
        });
    }

    function getLanguageOptions<?=$uuid?>(customMessages = {})
    {
        // Definição das mensagens padrão
        const defaultMessages = {
            search: { placeholder: 'Digite uma palavra-chave...' },
            sort: { sortAsc: 'Ordenar coluna em ordem crescente', sortDesc: 'Ordenar coluna em ordem decrescente' },
            pagination: {
                previous: 'Anterior',
                next: '<?=StringHelper::convertToUtf8('Próximo')?>',
                navigate: (page, pages) => `Página ${page} de ${pages}`,
                page: (page) => `Página ${page}`,
                showing: 'Exibindo',
                of: 'de',
                to: 'a',
                results: 'resultados',
            },
            loading: 'Carregando...',
            noRecordsFound: '<?= !empty($emptyTableFirstLoadMessage) ? $emptyTableFirstLoadMessage : 'Nenhum registro correspondente encontrado'; ?>',
            error: 'Ocorreu um erro ao buscar os dados',
        };

        // Função para mesclar objetos profundamente
        const mergeDeep = (target, source) => {
            const isObject = obj => obj && typeof obj === 'object' && !Array.isArray(obj);

            if (!source) return target;

            const output = Object.assign({}, target);

            if (isObject(target) && isObject(source)) {
                Object.keys(source).forEach(key => {
                    if (isObject(source[key])) {
                        if (!(key in target))
                            Object.assign(output, { [key]: source[key] });
                        else
                            output[key] = mergeDeep(target[key], source[key]);
                    } else {
                        Object.assign(output, { [key]: source[key] });
                    }
                });
            }

            return output;
        };

        // Mescla as mensagens personalizadas com as padrão
        return mergeDeep(defaultMessages, customMessages);
    }

    function getServerOptions<?=$uuid?>(url)
    {
        return {
            url: url.includes('?') ? url : url + '?',
            method: 'GET',
            then: data => {
                return processGridData<?=$uuid?>(data)
            },
            total: (data) => {
                totalRegistros<?=$uuid?> = (data.meta && data.meta.total) ? data.meta.total : 0;
                return totalRegistros<?=$uuid?>;
            },
            handle: (res) => res.json(),
        };
    }

    function getSortOptions<?=$uuid?>(url)
    {
        return {
            multiColumn: false,
            server: {
                url: (prev, columns) => {

                    if (!columns.length) {
                        return prev;
                    }

                    const col = columns[0];
                    const dir = col.direction === 1 ? 'asc' : 'desc';
                    const colName = <?=json_encode($columnsNames)?>[col.index].split(" as ")[0];

                    return `${prev}&order=${colName}&dir=${dir}`;
                },
            },
        };
    }

    function formatGridUrl<?=$uuid?>(baseUrl, page, resetScroll = true) {
        <?php if(!empty($infiniteScroll)): ?>
            if(cleanupGridJsInfiniteScroll<?=$uuid?> && resetScroll) {
                cleanupGridJsInfiniteScroll<?=$uuid?>.reset();
            }
        <?php endif; ?>

        const url = new URL(baseUrl, window.location.origin);
        const search = document.getElementById('searchInput<?=$uuid?>').value.trim();
        const column = document.getElementById("selectColumnSearch<?=$uuid?>").value;
        const searchTerm = document.getElementById("inputColumnSearch<?=$uuid?>").value.trim().toLowerCase();

        url.searchParams.set('show', totalPerPage<?=$uuid?>);
        url.searchParams.set('page', page + 1);

        if(search) {
            url.searchParams.set('search', search);
        }

        if(column && searchTerm){
            url.searchParams.set('search', `${column}:${searchTerm}`);
        }

        return url.toString();
    }

    function getPaginationOptions<?=$uuid?>(url) {
        return {
            enabled: true,
            limit: <?= $perPage ?>,
            server: {
                url: (prev, page, perPage) => formatGridUrl<?=$uuid?>(url, page, perPage),
            },
        };
    }

    function setupRowClickEvent<?=$uuid?>() {
        let selectedRow = null;

        grid<?=$uuid?>.on('rowClick', (event, row) => {
            const target = event.target;

            if(target.closest('button')){
                const buttonClick = target.closest('button');
                <?php if(!empty($editFunction)): ?>
                    if(buttonClick.classList.contains('btn-edit')){
                        <?= $editFunction ?>(row)
                        return false;
                    }
                <?php endif; ?>
                <?php if(!empty($deleteFunction)): ?>
                    if(buttonClick.classList.contains('btn-delete')){
                        <?= $deleteFunction ?>(row)
                        return false;
                    }
                <?php endif; ?>
                <?php if(!empty($listFunction)): ?>
                    if(buttonClick.classList.contains('btn-list')){
                        <?= $listFunction ?>(row)
                        return false;
                    }
                <?php endif; ?>
            }

            const rowElement = event.target.closest('tr');
            const isSelected = rowElement.classList.contains('gridjs-tr-selected');

            <?php if (!$multiSelect): ?>
                // Remove a seleção anterior (visualmente e no array)
                if (selectedRow && selectedRow !== rowElement) {
                    selectedRow.classList.remove('gridjs-tr-selected');
                    selectedRow.classList.remove('rowSelected<?=$idSanitize?>');

                    // Remove o ícone marcado
                    const prevIcon = selectedRow.querySelector('td:first-child i');
                    if (prevIcon && prevIcon.classList.contains('check-8653X')) {
                        prevIcon.classList.replace('check-8653X', 'circle-8653X');
                    }

                    // Limpa o array
                    selectedData<?=$uuid?> = [];
                }
                selectedRow = rowElement;
            <?php endif; ?>

            rowElement.classList.toggle('gridjs-tr-selected');
            rowElement.classList.toggle('rowSelected<?=$idSanitize?>');

            const iconElement = rowElement.querySelector('td:first-child i');
            if (iconElement) {
                if (iconElement.classList.contains('circle-8653X')) {
                    iconElement.classList.replace('circle-8653X', 'check-8653X');
                } else {
                    iconElement.classList.replace('check-8653X', 'circle-8653X');
                }
            }

            const index = selectedData<?=$uuid?>.findIndex(r => r._id === row._id); // usa _id único de Grid.js

            if (rowElement.classList.contains('gridjs-tr-selected')) {
                if (index === -1) selectedData<?=$uuid?>.push(row);
            } else {
                if (index !== -1) selectedData<?=$uuid?>.splice(index, 1);
            }

            <?php if ($rowClickFunction): ?>
                const store = grid<?=$uuid?>.config?.store?.state?.data;
                const allRows = store?._rows ?? [];

                const selectedRows = allRows.filter(r => selectedData<?=$uuid?>.some(sel => sel._id === r._id)).map(r => ({
                    _id: r._id,
                    cells: r.cells.map(c => c.data)
                }));

                <?= $rowClickFunction ?>(selectedRows);
            <?php endif; ?>
        });
    }

    function setupDoubleClickEvent<?=$uuid?>() {
        <?php if($rowDoubleClick): ?>
            let clickTimeout;

            grid<?=$uuid?>.on('rowClick', (event, row) => {
                if (clickTimeout) {
                    clearTimeout(clickTimeout);
                    clickTimeout = null;
                    <?php if($rowDoubleClickFunction): ?>
                        <?=$rowDoubleClickFunction?>(row);
                    <?php endif; ?>
                } else {
                    clickTimeout = setTimeout(() => { clickTimeout = null; }, 300);
                }
            });
        <?php endif; ?>
    }

    function refreshGrid<?=$idSanitize?>(url = null)
    {
        if (grid<?=$uuid?>) {
            grid<?=$uuid?>.destroy();

            <?php if(!empty($infiniteScroll)): ?>
                if(cleanupGridJsInfiniteScroll<?=$uuid?>) {
                    cleanupGridJsInfiniteScroll<?=$uuid?>.clean();
                    cleanupGridJsInfiniteScroll<?=$uuid?> = null;
                }
            <?php endif; ?>

            initializeGrid<?=$uuid?>(url);
        }
    }

    function getSelectedCodigo() {
        const selectedRows = document.querySelectorAll('.rowSelected<?=$idSanitize?>');
        return selectedRows;
    }

    function cleanFilters<?=$uuid?>()
    {
        <?php if($rowClick): ?>
            // addCustomColumn<?=$uuid?>(processColumnsUpdate<?=$uuid?>());
        <?php endif; ?>

        checkboxes.forEach(checkbox => {
            checkbox.checked = true;
        });

        grid<?=$uuid?>.updateConfig({
            columns: processColumnsUpdate<?=$uuid?>(),
            server: {
                url: `<?=$apiUrl?>?`,
                then: data => {
                    return processGridData<?=$uuid?>(data)
                },
                total: data => {
                    totalRegistros<?=$uuid?> = data.meta.total || 0;
                    return data.meta.total || 0;
                }
            }
        }).forceRender();
    }

function toggleSelection<?=$uuid?>(event) {
    const gridContainer = document.getElementById(`gridjsContent<?=$uuid?>`);
    if (!gridContainer) {
        console.error("Grid container not found!");
        return;
    }

    const allIcons = gridContainer.querySelectorAll(".gridjs-tbody .gridjs-tr span>.icon");
    if (allIcons.length === 0) return;

    // Verifica se todas estão selecionadas
    const areAllSelected = Array.from(allIcons).every(icon =>
        icon.classList.contains("check-8653X")
    );

    // Alterna ícones e classes de seleção
    allIcons.forEach(icon => {
        const row = icon.closest(".gridjs-tr");
        if (!row) return;

        if (areAllSelected) {
            icon.classList.remove("check-8653X");
            icon.classList.add("circle-8653X");
            row.classList.remove("gridjs-tr-selected", "rowSelected<?=$idSanitize?>");
        } else {
            icon.classList.remove("circle-8653X");
            icon.classList.add("check-8653X");
            row.classList.add("gridjs-tr-selected", "rowSelected<?=$idSanitize?>");
        }
    });

    <?php if($rowClickFunction): ?>
        const selectedTrs = Array.from(gridContainer.querySelectorAll(".gridjs-tbody .gridjs-tr.gridjs-tr-selected"));
        const store = grid<?=$uuid?>.config?.store?.state?.data;
        const allRows = store?._rows ?? [];

        const selectedRows = selectedTrs.map((tr, index) => {
            const rowIndex = Array.from(tr.parentNode.children).indexOf(tr);
            const rowObj = allRows[rowIndex];

            if (!rowObj) return null;

            return {
                _id: rowObj._id ?? null,
                cells: rowObj.cells.map(c => c.data)
            };
        }).filter(Boolean);

        <?= $rowClickFunction ?>(selectedRows);
    <?php endif; ?>
}


    function debounce<?=$uuid?>(func, delay)
    {
        let timeoutId;
        return function (...args) {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(() => {
                func(...args);
            }, delay);
        };
    }

    function gridJsInfiniteScroll<?=$uuid?>(grid, {
        target,
        threshold = 100,
        debounceDelay = 200,
        perPage = <?= $perPage ?>
    } = {}) {
        let gridWrapper = null;
        let isLoading = false;
        let currentPage = 1;
        let lastScrollTop = 0;

        function appendLoadingRow() {
            const wrapper = target.querySelector('.gridjs-wrapper');
            if (wrapper && !wrapper.querySelector('.gridjs-loading-footer')) {
                const footer = document.createElement('div');
                footer.className = 'gridjs-loading-footer';
                footer.innerHTML = `
                    <div>
                        <span>
                            <span class="gridjs-loading-spinner"></span>
                            Carregando...
                        </span>
                    </div>
                `;
                wrapper.appendChild(footer);
            }
        }

        function removeLoadingRow() {
            const footer = target.querySelector('.gridjs-loading-footer');
            if (footer) footer.remove();
        }

        function debounce(fn, delay) {
            let timer;
            return (...args) => {
                clearTimeout(timer);
                timer = setTimeout(() => fn(...args), delay);
            };
        }

        const onScroll = debounce(() => {
            if (!gridWrapper || isLoading) return;
            const { scrollTop, scrollHeight, clientHeight } = gridWrapper;
            if (scrollTop + clientHeight >= scrollHeight - threshold) {
                goToNextPage();
            }
        }, debounceDelay);

        function vnodeToDOM(vnode) {
            if (vnode == null) return document.createTextNode('');

            if (typeof vnode === 'string' || typeof vnode === 'number') {
                return document.createTextNode(String(vnode));
            }

            if (Array.isArray(vnode)) {
                const fragment = document.createDocumentFragment();
                vnode.forEach(child => fragment.appendChild(vnodeToDOM(child)));
                return fragment;
            }

            if (typeof vnode.type === 'function') {
                return vnodeToDOM(vnode.type(vnode.props || {}));
            }

            const el = document.createElement(vnode.type);
            if (vnode.props) {
                for (const [key, value] of Object.entries(vnode.props)) {
                    if (key === 'className') el.className = value;
                    else if (key === 'children') continue;
                    else if (key.startsWith('on') && typeof value === 'function') {
                        el.addEventListener(key.slice(2).toLowerCase(), value);
                    } else if (value !== false && value != null) {
                        el.setAttribute(key, value);
                    }
                }

                const children = vnode.props.children;
                if (children != null) {
                    if (Array.isArray(children)) {
                        children.forEach(c => el.appendChild(vnodeToDOM(c)));
                    } else {
                        el.appendChild(vnodeToDOM(children));
                    }
                }
            }

            return el;
        }

        function renderRowWithGridFormatters(rowData) {
            const tr = document.createElement('tr');
            tr.classList.add('gridjs-tr');

            const rowId = generateUUID();
            tr.dataset.rowId = rowId;

            const store = grid.config?.store?.state?.data;
            const rowCells = [];

            grid.config.columns.forEach((col, i) => {
                const td = document.createElement('td');
                td.classList.add('gridjs-td');
                td.style.textAlign = col.align || 'left';

                if (col.hidden) td.style.display = 'none';

                const cellId = generateUUID();
                td.dataset.cellId = cellId;

                let formattedValue = rowData[i];

                try {
                    if (typeof col.formatter === 'function') {
                        const fakeRow = {
                            _id: rowId,
                            cells: grid.config.columns.map((c, idx) => ({
                                _id: generateUUID(),
                                data: rowData[idx]
                            })),
                        };

                        formattedValue = col.formatter(formattedValue, { row: fakeRow, column: col });
                    }
                } catch (err) {
                    console.warn(`Erro ao aplicar formatter na coluna "${col.name || col.label}":`, err);
                }

                // Renderização segura e flexível
                if (formattedValue == null) {
                    td.textContent = '';
                } else if (typeof formattedValue === 'object' && formattedValue.type === 'div' && formattedValue.props) {
                    td.appendChild(vnodeToDOM(formattedValue));
                } else if (typeof formattedValue === 'object' && formattedValue.props?.content) {
                    td.innerHTML = formattedValue.props.content;
                } else if (formattedValue instanceof Node) {
                    td.appendChild(formattedValue);
                } else if (typeof formattedValue === 'string' && /<[^>]+>/.test(formattedValue)) {
                    td.innerHTML = formattedValue;
                } else {
                    td.textContent = String(formattedValue);
                }

                rowCells.push({ _id: cellId, data: formattedValue, column: col });
                tr.appendChild(td);
            });

            try {
                if (store && Array.isArray(store._rows)) {
                    const newRow = {
                        _id: generateUUID(),
                        cells: grid.config.columns.map((col, index) => ({
                            _id: generateUUID(),
                            data: rowData[index]
                        })),
                    };

                    store._rows.push(newRow);

                    tr.dataset.rowId = newRow._id;
                    tr.addEventListener('click', (event) => {
                        grid.emit('rowClick', event, newRow);
                    });
                }
            } catch (err) {
                console.warn('Erro ao registrar nova linha no Grid.js store:', err);
            }

            return tr;
        }

        async function goToNextPage() {
            if (isLoading) return;

            const store = grid<?= $uuid ?>.config?.store?.state?.data;
            const reachedEnd = store && store._rows.length >= totalRegistros<?=$uuid?>;

            if (reachedEnd) {
                removeLoadingRow();
                return;
            }

            isLoading = true;
            appendLoadingRow();

            lastScrollTop = gridWrapper.scrollTop;

            const server = grid.config.server;
            const url = formatGridUrl<?=$uuid?>(new URL(server.url, window.location.origin), currentPage, false);

            try {
                const response = await fetch(url);
                const json = await response.json();
                const newRows = processGridData<?=$uuid?>(json);
                const tbody = target.querySelector('.gridjs-tbody');

                if (tbody && Array.isArray(newRows)) {
                    newRows.forEach(row => tbody.appendChild(renderRowWithGridFormatters(row)));
                }

                currentPage++;
                gridWrapper.scrollTop = lastScrollTop;

                if (store && store._rows.length >= totalRegistros<?=$uuid?>) {
                    removeLoadingRow();
                }
            } catch (err) {
                console.error(err);
                removeLoadingRow();
            } finally {
                updateGridSummary(target);
                isLoading = false;
            }
        }


        // Observer para reaplicar scroll listener se wrapper mudar
        const observer = new MutationObserver(() => {
            const newWrapper = target.querySelector('.gridjs-wrapper, .gridjs-scrollable');
            if (newWrapper && newWrapper !== gridWrapper) {
                if (gridWrapper) gridWrapper.removeEventListener('scroll', onScroll);
                gridWrapper = newWrapper;
                gridWrapper.addEventListener('scroll', onScroll);
            }
        });

        observer.observe(target, { childList: true, subtree: true });

        return {
            clean: () => {
                observer.disconnect();
                if (gridWrapper) gridWrapper.removeEventListener('scroll', onScroll);
            },
            reset: () => {
                currentPage = 1;
                isLoading = false;
                lastScrollTop = 0;
                gridWrapper = null;
            }
        }
    }

    function processGridData<?=$uuid?>(data) {
        if(typeof data.data == 'undefined'){
            return [];
        }

        let dataColumns = JSON.parse(`<?=json_encode($columns, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)?>`).map((col, index) => {
            if (col.name && col.name.includes(' as ')) {
                col.name = col.name.split(' as ')[1].trim();
            }
            if (!col.id) col.id = col.name || `col_${index}`;
            return col;
        });
    
        const columnsToRemove = dataColumns
            .map((col, index) => (col.label === "" || col.label === null ? index : -1))
            .filter(index => index !== -1);

        const columnNamesToRemove = columnsToRemove.map(index => {
            const fullName = dataColumns[index].name;
            if (fullName.includes(' as ')) {
                return fullName.split(' as ')[1].trim();
            }
            return fullName;
        });

        // Filtra os dados
        const filteredData = data.data.map(item => {
            const filteredItem = {};
            Object.keys(item).forEach(key => {
                if (!columnNamesToRemove.includes(key)) {
                    filteredItem[key] = item[key];
                }
            });
            return Object.values(filteredItem);
        });

        const auxiliaryContainer = document.getElementById('auxiliarySpansServerSideGrid<?=$uuid?>');

        <?php if(!empty($infiniteScroll)): ?>
            allData<?= $uuid ?> = [...allData<?= $uuid ?>, ...data.data];
        <?php else: ?>
            allData<?= $uuid ?> = [...data.data];
            if (auxiliaryContainer) auxiliaryContainer.innerHTML = "";
        <?php endif; ?>

        allData<?= $uuid ?>.forEach((rowData) => {
            const values = Object.values(rowData);
            const hiddenSpan = document.createElement('span');
            hiddenSpan.classList.add('hidden');

            dataColumns.forEach((col) => {
                if (rowData.hasOwnProperty(col.name)) {
                    hiddenSpan.setAttribute(`data-${col.name}`, rowData[col.name]);
                }
            });

            if (auxiliaryContainer) auxiliaryContainer.appendChild(hiddenSpan);
        });

        return filteredData.map(item => {
            <?php if($rowClick): ?>
                item.unshift(gridjs.html('<i data-uuid="<?=$uuid?>" class="icon circle-8653X"></i>'));
            <?php endif; ?>
            return item;
        });
    }
    
    function processColumnsUpdate<?=$uuid?>(){
        const checkboxes = document.querySelectorAll("input[name='gridColumns<?=$uuid?>']:checked");
        const selectedDataColumns = Array.from(checkboxes).map(checkbox => checkbox.getAttribute('data-label'));
        const labelsOrigin = [];
        const response = [];
        labels<?= $uuid ?>.forEach((item) => {
            if(!item.hidden && item.name){
                labelsOrigin.push(item.name)
            }
        });

        gridColumns<?= $uuid ?>.forEach((value) => {
            if(labelsOrigin.includes(value.name.props.content)){
                if(selectedDataColumns.includes(value.name.props.content)){
                    delete value.hidden;
                } else {
                    value.hidden = true;
                }
            } else {
                value.sort = false;
            }

            response.push(value);
        });

        return response;
    }

    document.addEventListener('DOMContentLoaded', function() {
        initializeGrid<?=$uuid?>();

        <?php if(!empty($columnsNames)): ?>

            const dropdownToggleButton<?=$uuid?> = document.getElementById("dropdownToggleButton<?=$uuid?>");
            const dropdownToggle<?=$uuid?> = document.getElementById("dropdownToggle<?=$uuid?>");

            const selectColumnSearch = document.getElementById("selectColumnSearch<?=$uuid?>");
            const inputColumnSearch = document.getElementById("inputColumnSearch<?=$uuid?>");

            <?php if($search): ?>
                const inputSearch = document.getElementById("searchInput<?=$uuid?>");
            <?php endif; ?>

            dropdownToggleButton<?=$uuid?>.addEventListener("click", function(event) {
                dropdownToggle<?=$uuid?>.classList.toggle("hidden-gridjs-component");
                event.stopPropagation();
            });

            window.addEventListener("click", function(event) {
                if (!dropdownToggleButton<?=$uuid?>.contains(event.target) && !dropdownToggle<?=$uuid?>.contains(event.target)) {
                    dropdownToggle<?=$uuid?>.classList.add("hidden-gridjs-component");
                }
            });

            <?php if($search): ?>
                function updateGridWithSearch<?=$uuid?>(event)
                {
                    const searchTerm = inputSearch.value.toLowerCase();
                    const url = new URL(urlApiBase<?=$uuid?>, window.location.origin);
                    url.searchParams.set('search', searchTerm);
                    
                    grid<?=$uuid?>.updateConfig({
                        columns: processColumnsUpdate<?=$uuid?>(),
                        server: {
                            url: url.toString(),
                            then: data => {
                                return processGridData<?=$uuid?>(data);
                            },
                            total: data => {
                                totalRegistros<?=$uuid?> = data.meta.total || 0;
                                return data.meta.total || 0;
                            }
                        }
                    }).forceRender();
                }
            <?php endif; ?>

            function updateGridWithColumnSearch<?=$uuid?>()
            {
                const column = selectColumnSearch.value;
                const searchTerm = inputColumnSearch.value.toLowerCase();
                const url = new URL(urlApiBase<?=$uuid?>, window.location.origin);

                document.getElementById("warningLabelColumn<?=$uuid?>").classList.add("hidden-gridjs-component");
                document.getElementById("warningLabelSearch<?=$uuid?>").classList.add("hidden-gridjs-component");
                
                inputColumnSearch.classList.remove("border-color-red-gridjs-component");
                selectColumnSearch.classList.remove("border-color-red-gridjs-component");

                if (column != "" && searchTerm != "") {

                    url.searchParams.set('search', `${column}:${searchTerm}`);

                    grid<?=$uuid?>.updateConfig({
                        columns: processColumnsUpdate<?=$uuid?>(),
                        server: {
                            url: url.toString(),
                            then: data => {
                                return processGridData<?=$uuid?>(data)
                            },
                            total: data => {
                                totalRegistros<?=$uuid?> = data.meta.total;
                                return data.meta.total || 0;
                            }
                        }
                    }).forceRender();
                } else if(column == "" && searchTerm != "") {
                    document.getElementById("warningLabelColumn<?=$uuid?>").classList.remove("hidden-gridjs-component");
                    selectColumnSearch.classList.add("border-color-red-gridjs-component");
                } else if(column != "" && searchTerm == "") {
                    document.getElementById("warningLabelSearch<?=$uuid?>").classList.remove("hidden-gridjs-component");
                    inputColumnSearch.classList.add("border-color-red-gridjs-component");
                } else {
                    console.error("Excecao de rotina");
                }
            }

            function updateGridColumnsWithFilters<?=$uuid?>()
            {
                const checkboxes = document.querySelectorAll("input[name='gridColumns<?=$uuid?>']:checked");
                const selectedUriColumns = Array.from(checkboxes).map(checkbox => checkbox.value).join(',');
                const url = new URL(urlApiBase<?=$uuid?>, window.location.origin);
                const columns = processColumnsUpdate<?=$uuid?>()

                <?php if($rowClick): ?>
                    // addCustomColumn<?=$uuid?>(columns);
                <?php endif; ?>

                if (checkboxes.length === 0) {
                    alert("Por favor, selecione ao menos uma coluna.");
                    return;
                } else {
                    url.searchParams.set('only', selectedUriColumns);
                    grid<?=$uuid?>.updateConfig({
                        columns: columns,
                        server: {
                            url: url.toString(),
                            then: data => {
                                return processGridData<?=$uuid?>(data)
                            },
                            total: data => {
                                totalRegistros<?=$uuid?> = data.meta.total;
                                return data.meta.total || 0;
                            }
                        }
                    }).forceRender();

                    setTimeout(() => {
                        grid<?=$uuid?>.forceRender();
                    }, 50);
                }
            }

            <?php if($search): ?>
                inputSearch.addEventListener("input", debounce<?=$uuid?>(updateGridWithSearch<?=$uuid?>, 300));
            <?php endif; ?>

            inputColumnSearch.addEventListener("input", debounce<?=$uuid?>(updateGridWithColumnSearch<?=$uuid?>, 300));

            selectColumnSearch.addEventListener("change", updateGridWithColumnSearch<?=$uuid?>);

            document.querySelectorAll("input[name='gridColumns<?=$uuid?>']").forEach(checkbox => {
                checkbox.addEventListener("change", updateGridColumnsWithFilters<?=$uuid?>);
            });
        <?php endif; ?>
    });

    function getTotalGridjsRows<?=$idSanitize?>() {
        return totalRegistros<?=$uuid?>;
    }
    
    function cleanSearch<?=$idSanitize?>(){
        const grid = document.getElementById('gridjsContent<?=$uuid?>');
        const searchInput = grid?.querySelector('#searchInput<?=$uuid?>');

        if (searchInput) {
        searchInput.value = '';
        }
    }

    <?php if(!empty($observerFunction)): ?>
        if (target<?= $uuid ?>) {
            let isHandlingMutation<?= $uuid ?> = false;

            const observer<?= $uuid ?> = new MutationObserver(() => {
                if (isHandlingMutation<?= $uuid ?>) return; // impede loop
                isHandlingMutation<?= $uuid ?> = true;

                clearTimeout(timeoutId<?= $uuid ?>);
                timeoutId<?= $uuid ?> = setTimeout(() => {
                    requestAnimationFrame(() => {
                        if (!target<?= $uuid ?>.isConnected) return;

                        try {
                            triggerGridObserver(grid<?= $uuid ?>, target<?= $uuid ?>, <?= $observerFunction ?>);
                        } finally {
                            requestAnimationFrame(() => {
                                isHandlingMutation<?= $uuid ?> = false;
                            });
                        }
                    });
                }, 200);
            });

            observer<?= $uuid ?>.observe(target<?= $uuid ?>, { childList: true, subtree: true });
        }

        function triggerGridObserver(grid, target, observerFn) {
            if (!observerFn || !target || !grid) return;

            updateGridSummary(target);

            try {
                const rows = target.querySelector('.gridjs-tbody').querySelectorAll('.gridjs-tr');
                const store = grid.config?.store?.state?.data;
                const data = store?._rows ?? [];

                if (Array.isArray(data) && rows.length >= 1 && rows.length === data.length) {
                    for (let i = 0; i < rows.length; i++) {
                        observerFn(rows[i], data[i]);
                    }
                }
            } catch (err) {
                console.warn("Erro ao executar triggerGridObserver:", err);
            }
        }

        function updateGridSummary(target) {
            const summary = target.querySelector('.gridjs-summary');
            if (!summary) return;

            const store = grid<?= $uuid ?>.config?.store?.state?.data;

            summary.innerHTML = `Exibindo <b>${ store._rows.length }</b> de <b>${totalRegistros<?=$uuid?>}</b> resultados`;
        }

    <?php endif; ?>

</script>

<?php
    unset(
        $uuid,
        $id,
        $multiSelect,
        $rowClick,
        $rowClickFunction,
        $rowDoubleClick,
        $loadFunction,
        $rowDoubleClickFunction,
        $class,
        $columns,
        $apiUrl,
        $perPage,
        $fixedHeight,
        $search,
        $sort,
        $fixedHeader,
        $idSanitize,
        $labels,
        $columnsNames,
        $emptyTableFirstLoadMessage,
        $editFunction,
        $deleteFunction,
        $listFunction,
        $observerFunction,
        $infiniteScroll
    );
?>
