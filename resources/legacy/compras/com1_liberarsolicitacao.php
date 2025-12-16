<?php

use App\Services\Licitacao\Sicom\StringService;
use App\Support\String\StringHelper;

    require_once("libs/renderComponents/index.php");
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <title>E-Cidade Contass - <?= StringHelper::convertToUtf8('Liberar Solicitação') ?></title>
    <meta charset="ISO-8859-1">
    <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <link rel="stylesheet" href="<?= url()->to('/') ?>/public/assets/css/lic_fasedelance.css">
    <script>
        const BASE_URL = "<?= url()->to('/') ?>";
    </script>
    <script type="text/javascript" src="<?= url()->to('/') ?>/public/assets/js/scripts.js"></script>
</head>

<style>
    .contain-topo-accordion{
        background: #274d38;
        color: #ffffff;
        font-weight: bold;
        padding: 15px;
    }

    .accordion-header p{
        margin: 0;
        margin-bottom: 10px;
        font-size: 15px;
    }

    .table-container table th,
    .table-container table td {
        text-align: center;
    }

    .contain-buttons-table{
        display: flex;
        flex-direction: column;
    }

    .contain-buttons-selecionados-actions{
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: #F5FFFB;
        padding: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .accordion-content{
        padding: 0px !important;
    }

    .accordion-item{
        margin-bottom: 15px !important;
    }

    .custom-textarea-class{
        width: 100%;
    }

    .link-frame-solicitacao{
        cursor: pointer;
    }

    .link-frame-solicitacao:hover{
        text-decoration: underline;
    }

    .tooltip-default-K835A.md{
        width: 600px;
        max-width: 600px;
        text-align: justify; 
        text-align-last: left;
        white-space: wrap;
    }
</style>
<body>
    <?php $component->render('toast/default') ?>
    <?php $component->render('icons') ?>

    <div class="container" style="position: relative;">
        <div class="row">
            <div class="col-12">
                <div class="divider-row" style="margin-top: 0;">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Filtro Solicitações') ?></span>
                </div>
            </div>
        </div>
        <div class="row" style="margin-top: 10px;">
            <div class="col xs-12 sm-12 md-12 lg-12 xl-12">
                <div class="row">
                    <div class="col xs-12 sm-12 md-4 lg-4 xl-4">
                        <?php $component->render('inputs/selects/choices/simple', [
                            'id' => 'pc101_codigo',
                            'name' => 'pc101_codigo[]',
                            'label' => 'Perfil:',
                            'startIndex' => 1,
                            'size' => 'md',
                            'options' => $aPerfisAcesso,
                            'selected' => array_keys($aPerfisAcesso)[0],
                            'change' => 'loadOpcoesListagem',
                        ])
                        ?>
                    </div>
                    <div class="col xs-12 sm-12 md-4 lg-4 xl-4">
                        <?php $component->render('inputs/selects/choices/simple', [
                            'id' => 'pc10_solicitacaostatus',
                            'name' => 'pc10_solicitacaostatus',
                            'label' => StringHelper::convertToUtf8('Opções de Listagem:'),
                            'startIndex' => 1,
                            'size' => 'md',
                            'options' => [],
                            'change' => 'resetSolicitacao'
                        ])
                        ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                        <?php $component->render('inputs/text/simple', [
                            'id'          => 'solicitacaoFiltro',
                            'placeholder' => StringHelper::convertToUtf8('Digite a solicitação'),
                            'name'        => 'solicitacaoFiltro',
                            'required'    => false,
                            'label'       => StringHelper::convertToUtf8('Solicitação:'),
                            'type'        => 'number'
                        ]) ?>
                    </div>
                    <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                        <?php $component->render('inputs/date/simple', [
                            'id'          => 'datainicialFiltro',
                            'placeholder' => StringHelper::convertToUtf8('Preenchimento da data de inicio'),
                            'label'       => StringHelper::convertToUtf8('Data de início:'),
                            'size'        => 'md',
                            'inputClass'  => 'datepicker-input',
                        ]) ?>
                    </div>
                    <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                        <?php $component->render('inputs/date/simple', [
                            'id'          => 'datafimFiltro',
                            'placeholder' => StringHelper::convertToUtf8('Preenchimento da data de fim'),
                            'label'       => StringHelper::convertToUtf8('Data de fim:'),
                            'size'        => 'md',
                            'inputClass'  => 'datepicker-input',
                        ]) ?>
                    </div>
                    <div class="col xs-12 sm-12 md-3 lg-3 xl-3">
                        <?php $component->render('inputs/selects/choices/simple', [
                            'id' => 'departamentoFiltro',
                            'name' => 'departamentoFiltro',
                            'label' => 'Departamento:',
                            'startIndex' => 1,
                            'size' => 'md',
                            'options' => $departamentos,
                            'selected' => $coddepto,
                        ]) 
                        ?>
                    </div>
                    <div class="col xs-12 sm-12 md-3 lg-3 xl-3">
                        <?php $component->render('inputs/text/simple', [
                            'id'          => 'resumoFiltro',
                            'placeholder' => StringHelper::convertToUtf8('Digite o resumo'),
                            'name'        => 'resumoFiltro',
                            'required'    => false,
                            'label'       => StringHelper::convertToUtf8('Resumo:'),
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'filtrarDadosLiberacao',
                'designButton' => 'success',
                'message' => 'Filtrar',
                'onclick' => "filtrarDadosLiberacao()",
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'limparFiltroLiberacao',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Limpar'),
                'onclick' => "limparDadosLiberacao()",
            ]); ?>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="divider-row" style="margin-top: 0;">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Solicitações') ?></span>
                </div>
            </div>
        </div>
        <div class="row" style="padding-bottom: 70px;">
            <div class="col xs-12 sm-12 md-12 lg-12 xl-12">
                <?php $component->render('accordion/simple/start', [
                    'id' => 'listagemSolicitacoes',
                ], true); ?>

                <?php $component->render('accordion/simple/end', [
                        'id' => 'listagemSolicitacoes',
                        'onOpen' => 'openItens',
                        'onClose' => 'closeItens',
                        'isSingle' => true
                    ],
                    true
                ); ?>
            </div>
            <div class="col xs-12 sm-12 md-12 lg-12 xl-12">
                <?= $component->render('buttons/loading', [
                    'id' => 'loadingSolicitacoes',
                    'show' => false
                ]) ?>
            </div>

        </div>
        <div class="contain-buttons-selecionados-actions">
            <?php $component->render('buttons/solid', [
                'id' => 'aprovarSelecionados',
                'designButton' => 'success',
                'message' => 'Aprovar Selecionados',
                'onclick' => "aprovarSelecionados()",
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'reprovarSelecionados',
                'designButton' => 'danger',
                'message' => 'Reprovar Selecionados',
                'onclick' => "reprovarSelecionados()",
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'cancelarAprovacaoReprovacao',
                'designButton' => 'warning',
                'message' => StringHelper::convertToUtf8('Cancelar Aprovação/Reprovação'),
                'onclick' => "cancelarAprovacaoReprovacao()",
            ]); ?>
        </div>
    </div>

    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Liberar Solicitação'),
        'id' => 'dialogLiberarSolicitacao',
        'size' => 'sm'
    ], true); ?>
        <div class="row">
            <div class="col-12" style="text-align: center;">
                <i class="icon exclamation-triangle warning" style="margin: 0px; width: 60px; height: 60px;"></i>
            </div>
            <div id="contentDialogSolicitacao" class="col-12">
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'aceiteDialogSolicitacaoModal',
                'designButton' => 'success',
                'message' => 'Sim, continuar!',
                'onclick' => ""
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'cancelarDialogSolicitacaoModal',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Cancelar'),
                'onclick' => "closeModal(`dialogLiberarSolicitacao`)"
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Justificativa Para Reprovação da Solicitação'),
        'id' => 'justificativaReprovacaoSolicitacao',
        'size' => 'md'
    ], true); ?>
        <div class="row">
            <div class="col-12">
                <?php $component->render('inputs/textarea/simple', [
                    'id' => 'inputJustificativaReprovacaoSolicitacao',
                    'placeholder' => StringHelper::convertToUtf8('Informe a justificativa da reprovação'),
                    'label' => '',
                    'name' => 'inputJustificativaReprovacaoSolicitacao',
                    'inputClass' => 'custom-textarea-class',
                    'value' => '',
                ]) ?>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'salvarJustificativaSolicitacaoModal',
                'designButton' => 'success',
                'message' => 'Salvar Justificativa',
                'onclick' => ""
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'cancelarJustificativaSolicitacaoModal',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Cancelar'),
                'onclick' => "closeModal(`justificativaReprovacaoSolicitacao`)"
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

    <?php $component->render('toast/default') ?>
    <?php $component->render('tooltip/default', ['id' => 'tooltipItemSolicitacao']) ?>
    <script>
        let currentPage = 1;
        let isLoading = false;
        let hasMore = true;
        const perPage = 5;

        let currentPageItem = 1;
        let isLoadingItem = false;
        let hasMoreItem = true;
        let solicitacaoOpenId = null;
        const perPageItem = 15;
        const depto = '<?= $coddepto ?>';
        let perfil = null;

        const formatData = new Intl.DateTimeFormat('pt-BR', { dateStyle: 'short', timeZone: 'America/Sao_Paulo' })

        function filtrarDadosLiberacao(){
            resetSolicitacao();
        }

        function limparDadosLiberacao(){
            document.getElementById('solicitacaoFiltro').value = '';
            document.getElementById('datainicialFiltro').value = '';
            document.getElementById('datafimFiltro').value = '';
            document.getElementById('resumoFiltro').value = '';

            if(!['1'].includes(getSelectValues_pc101codigo().toString())){
                resetSelectToDefault_departamentoFiltro();
            }

            resetSolicitacao();
        }

        async function loadingSolicitacoes(){
            if(isLoading || !hasMore){
                return false;
            }

            isLoading = true;

            let oParam = {
                page: currentPage,
                perPage: perPage,
                pc101_codigo: getSelectValues_pc101codigo(),
                pc10_solicitacaostatus: getSelectValues_pc10solicitacaostatus(),
                solicitacao: document.getElementById('solicitacaoFiltro').value,
                datainicial: document.getElementById('datainicialFiltro').value,
                datafim: document.getElementById('datafimFiltro').value,
                resumo: document.getElementById('resumoFiltro').value,
                departamento: getSelectValues_departamentoFiltro()
            };

            document.getElementById('loadingSolicitacoes').style.display = 'flex';

            try{
                const response = await fetchData(`<?= route('LiberarSolicitacaoCompras.list') ?>`, 'POST', oParam);
                const data = await response.json();

                if(data.success){
                    if(data.data.length === 0){
                        if(document.querySelectorAll('.accordion-item').length === 0){
                            document.getElementById('listagemSolicitacoes').innerHTML = `<p class="nenhum-solicitacao-disponivel" style="text-align: center"><b><?= StringHelper::convertToUtf8('Ops, nenhuma solicitação foi encontrada!') ?></b></p>`
                        }
                        hasMore = false;
                        return false;
                    }

                    const solicitacaoIndisponivel = document.getElementById('listagemSolicitacoes').querySelector('.nenhum-solicitacao-disponivel');
                    if(solicitacaoIndisponivel){
                        solicitacaoIndisponivel.remove();
                    }

                    let html = '';
                    let tooltips = [];
                    data.data.forEach(function(value){
                        html = `
                            <div class="accordion-item" data-id="${value.pc10_numero}">
                                <div class="contain-topo-accordion">
                                    <div class="row">
                                        <div class="col sm-12 md-2 lg-2 xl-3">
                                            <label for="checkbox-${value.pc10_numero}" class="checkbox-wrapper">
                                                <input type="checkbox" name="solicitacoes[]" id="checkbox-${value.pc10_numero}" value="${value.pc10_numero}" data-status="${value.pc98_codigo}" />
                                                <span class="custom-checkbox"></span>
                                            </label>
                                            <a class="link-frame-solicitacao" onclick="openFrameSolicitacao(event, ${value.pc10_numero})"><?= StringHelper::convertToUtf8('Número da Solicitação: '); ?>${value.pc10_numero}</a>
                                        </div>
                                        <div class="col sm-12 md-2 lg-2 xl-3">
                                            <?= StringHelper::convertToUtf8('Data da Solicitação: '); ?>${(value.pc10_data && value.pc10_data.length > 0) ? formatData.format(new Date(value.pc10_data + 'T00:00:00')) : '--/--'}
                                        </div>
                                        <div class="col sm-12 md-2 lg-2 xl-6">
                                            ${
                                                [5,6,7].includes(value.pc98_codigo) 
                                                ? `
                                                    <p id="status-solicitacao-${ value.pc10_numero }" style="cursor: pointer; margin: 0px;"><?= StringHelper::convertToUtf8('Status: '); ?>${value.pc98_desc || '--/--'}</p>
                                                    <span id="tooltip-status-solicitacao-${value.pc10_numero}" class="tooltip-default-K835A md" style="display: none;">
                                                        Justificativa: ${ value.pc99_justificativa || '<?= StringHelper::convertToUtf8('Sem Informação') ?>' }
                                                    </span>
                                                   ` 
                                                : `
                                                    <p style="margin: 0px;"><?= StringHelper::convertToUtf8('Status: '); ?>${value.pc98_desc || '--/--'}</p>
                                                `
                                            }
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-header">
                                    <div class="row" style="width: 100%;">
                                        <div class="col sm-12 md-12 md-6 lg-6 xl-6">
                                            <p><?= StringHelper::convertToUtf8('Requisitante: '); ?>${value.codigo + ' - ' + value.nomeinst}</p>
                                            <p><?= StringHelper::convertToUtf8('Data Prevista Para a Contratação: '); ?>--/--</p>
                                            <p><?= StringHelper::convertToUtf8('Prioridade: '); ?>--/--</p>
                                            <?php if(!empty($oPcParam->pc30_digval) && $oPcParam->pc30_digval == 't'): ?>
                                                <p><?= StringHelper::convertToUtf8('Valor Estimado Para a Contratação: '); ?>${value.vlrestimado && value.vlrestimado.length > 0 ? parseFloat(value.vlrestimado).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }) : '--/--'}</p>
                                            <?php else:  ?>
                                                <p><?= StringHelper::convertToUtf8('Valor Estimado Para a Contratação: '); ?> R$ 0,00</p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col sm-12 md-12 md-6 lg-6 xl-6">
                                            ${
                                                (value.pc10_numero && value.pc10_resumo.length > 0)
                                                ? `
                                                    <p id="resumo-solicitacao-${ value.pc10_numero }" style="cursor: pointer; text-align: justify; text-align-last: left;">${('Resumo do Objeto: ' + (value.pc10_resumo && value.pc10_resumo.length > 400 ? value.pc10_resumo.slice(0, 400) + '...' : value.pc10_resumo)) || '' }</p>
                                                    <span id="tooltip-resumo-solicitacao-${ value.pc10_numero }" class="tooltip-default-K835A md" style="display: none;">
                                                        ${ value.pc10_resumo || '--/--' }
                                                    </span>
                                                `
                                                : `
                                                    <p>${('Resumo do Objeto: ') || '' }</p>
                                                `
                                            }
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-content" id="content-solicitacao-${value.pc10_numero}">

                                </div>
                            </div>
                        `;
                        
                        if(value.pc10_numero && value.pc10_resumo.length > 0){
                            tooltips.push({
                                triggerEl: `resumo-solicitacao-${ value.pc10_numero }`,
                                targetEl: `tooltip-resumo-solicitacao-${ value.pc10_numero }`,
                                options: {
                                    position: 'bottom',
                                }
                            })
                        }

                        if([5,6,7].includes(value.pc98_codigo)){
                            tooltips.push({
                                triggerEl: `status-solicitacao-${ value.pc10_numero }`,
                                targetEl: `tooltip-status-solicitacao-${ value.pc10_numero }`,
                                options: {
                                    position: 'bottom',
                                }
                            })
                        }
                        addItem_listagemSolicitacoes(html);
                    });

                    refresh_listagemSolicitacoes();
                    tooltips.forEach(function(tooltip){
                        createTooltiptooltipItemSolicitacao(tooltip.triggerEl, tooltip.targetEl, tooltip.options);
                    });

                    tooltips = [];

                    currentPage++;
                } else {
                    createToast(data.message, 'danger', 300);
                    hasMore = false;
                }
            } catch (error) {
                createToast('<?= StringHelper::convertToUtf8('Erro ao listar as solicitações') ?>', 'danger', 3000);
            } finally {
                isLoading = false;
                document.getElementById('loadingSolicitacoes').style.display = 'none';
            }
        }

        async function fetchData(endpoint, method = 'GET', body = null) {
            try {
                const options = {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                    },

                };

                if (body) options.body = JSON.stringify(body);

                const response = await fetch(`${endpoint}`, options);
                return response;
            } catch (error) {
                console.error(`Erro em ${endpoint}:`, error);
                throw error;

            }
        }

        function resetSolicitacao(){
            currentPage = 1;
            isLoading = false;
            hasMore = true;
            clear_listagemSolicitacoes();
            toggleFiltroDepartamento();

            
            loadingSolicitacoes();
            toggleButtonAction();
        }

        async function openItens(item){
            const id = item.dataset.id;
            const content = item.querySelector('.accordion-content');

            solicitacaoOpenId = id;
            content.innerHTML = ``;
            currentPageItem = 1;
            isLoadingItem = false;
            hasMoreItem = true;

            await loadingItensSolicitacao(solicitacaoOpenId);

            const container = document.getElementById(`content-solicitacao-${id}`);

            const accordionContent = document.getElementById(`content-solicitacao-${id}`);
            const tableContainer = accordionContent.querySelector('.table-container');

            if (!tableContainer) return;

            if (tableContainer._scrollHandler) {
                tableContainer.removeEventListener('scroll', tableContainer._scrollHandler);
            }

            tableContainer._scrollHandler = function () {
                const nearBottom = tableContainer.scrollTop + tableContainer.clientHeight >= tableContainer.scrollHeight - 100;
                if (nearBottom && !isLoadingItem && hasMoreItem) {
                    loadingItensSolicitacao(id);
                }
            };

            tableContainer.addEventListener('scroll', tableContainer._scrollHandler);
        }

        function closeItens(item){
            const id = item.dataset.id;
            const content = item.querySelector('.accordion-content');
            
            const tableContainer = content.querySelector('.table-container');
            if (tableContainer && tableContainer._scrollHandler) {
                tableContainer.removeEventListener('scroll', tableContainer._scrollHandler);
                delete tableContainer._scrollHandler;
            }
        }

        async function loadingItensSolicitacao(id){
            const content = document.getElementById(`content-solicitacao-${id}`);
            const loading = document.createElement('div');

            if(content.innerHTML.trim() === ''){
               if(['2'].includes(getSelectValues_pc101codigo())){
                    content.innerHTML = `
                        <div class="row" style="align-items: start;">
                            <div class="col sm-12 md-12 lg-12 xl-12 gridcontainer" style="height: auto;">
                                <div class="table-container">
                                    <table class="table table-striped table-itens-solicitacao">
                                        <thead class="table_header">
                                            <tr>
                                                <th width="9%">Reduzido/Ficha</th>
                                                <th width="62%"><?= StringHelper::convertToUtf8('Classificação') ?></th>
                                                <th width="9%">Elemento</th>
                                                <th width="10%">Fonte</th>
                                                <th width="10%">Vlr. Estimado</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-body-${id}">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    `;
               } else {
                    content.innerHTML = `
                        <div class="row" style="align-items: start;">
                            <div class="col sm-12 md-12 lg-12 xl-12 gridcontainer" style="height: auto;">
                                <div class="table-container">
                                    <table class="table table-striped table-itens-solicitacao">
                                        <thead class="table_header">
                                            <tr>
                                                <th width="7%"><?= StringHelper::convertToUtf8('Código') ?></th>
                                                <th width="7%">Ordem</th>
                                                <th width="52%"><?= StringHelper::convertToUtf8('Descrição') ?></th>
                                                <th width="8%">Unidade</th>
                                                <th width="7%">Qtd.</th>
                                                <th width="9%"><?= StringHelper::convertToUtf8('Vlr. Unitário') ?></th>
                                                <th width="10%"><?= StringHelper::convertToUtf8('Vlr. Total') ?></th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-body-${id}">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    `;
               }
            }
            
            loading.innerHTML = `
                    <div class="bottom-loader" style="display: flex;">
                        <div class="spinner"></div>
                    </div>
                `;

            content.appendChild(loading);

            if(['2'].includes(getSelectValues_pc101codigo())){
                const contentTable = document.getElementById(`table-body-${id}`);
                const {html, tooltips} = await createListDotacao(id, content);

                if(!html && contentTable.innerHTML.trim() === ''){
                    contentTable.insertAdjacentHTML('beforeend', `
                        <tr>
                            <td colspan="6" style="text-align: center;">
                                <b><?= StringHelper::convertToUtf8('Ops, nenhuma dotação foi encontrada!!') ?></b>
                            </td>
                        </tr>
                    `);
                } else {
                    contentTable.insertAdjacentHTML('beforeend', html)

                    tooltips.forEach(function(tooltip){
                        createTooltiptooltipItemSolicitacao(tooltip.triggerEl, tooltip.targetEl, tooltip.options);
                    });
                }
            } else {
                const contentTable = document.getElementById(`table-body-${id}`);
                const { html, tooltips } = await createListItem(id, content);

                if(!html && contentTable.innerHTML.trim() === ''){
                    contentTable.insertAdjacentHTML('beforeend', `
                        <tr>
                            <td colspan="7" style="text-align: center;">
                                <b>Ops, nenhum item foi encontrado!!</b>
                            </td>
                        </tr>
                    `);
                } else {
                    contentTable.insertAdjacentHTML('beforeend', html);

                    tooltips.forEach(function(tooltip){
                        createTooltiptooltipItemSolicitacao(tooltip.triggerEl, tooltip.targetEl, tooltip.options);
                    });
                }
            }

            loading.remove();
        }

        async function createListItem(id, content){
            
            if(isLoadingItem || !hasMoreItem){
                return false;
            }
            
            let tooltips = [];
            let html = ``;

            isLoadingItem = true;

            try{
                const oParam = {
                    pc10_numero: id,
                    page: currentPageItem,
                    perPage: perPageItem
                };

                const response = await fetchData(`<?= route('LiberarSolicitacaoCompras.listItens') ?>`, 'POST', oParam);
                const data = await response.json();

                if(data.success){
                    if(data.data.length === 0){
                        hasMoreItem = false;
                        return { html, tooltips };
                    }

                    data.data.forEach(function(value){
                        let descricaoItem = '';
                        if(value.pc01_descrmater == value.pc01_complmater || !value.pc01_complmater){
                            descricaoItem = value.pc01_descrmater;
                        } else {
                            descricaoItem = [(value.pc01_descrmater || ''), (value.pc01_complmater || '')].join(' - ');
                        }

                        html += `
                            <tr>
                                <td>${ value.pc01_codmater || '--/--' }</td>
                                <td>${ value.pc11_seq || '--/--' }</td>
                                <td>
                                    <span id="descricao-solicitacao-${ value.pc11_codigo }" style="cursor: pointer;">${ value.pc01_descrmater || '--/--' }</span>
                                    <span id="tooltip-solicitacao-${ value.pc11_codigo }" class="tooltip-default-K835A md" style="display: none;">
                                        ${descricaoItem}
                                    </span>
                                </td>
                                <td>${ value.m61_descr || '--/--' }</td>
                                <td>${ value.pc11_quant || '--/--' }</td>
                                <td>${ value.pc11_vlrun ? parseFloat(value.pc11_vlrun).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }) : '--/--' }</td>
                                <?php if(!empty($oPcParam->pc30_digval) && $oPcParam->pc30_digval == 't'): ?>
                                    <td>${ value.pc11_vlrun ? (parseFloat(value.pc11_vlrun) * value.pc11_quant).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }) : '--/--' }</td>
                                <?php else: ?>
                                    <td>${ parseFloat(0.00).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }) }</td>
                                <?php endif; ?>
                            </tr>
                        `;

                        tooltips.push({
                            triggerEl: `descricao-solicitacao-${ value.pc11_codigo }`,
                            targetEl: `tooltip-solicitacao-${ value.pc11_codigo }`,
                            options: {
                                position: 'bottom',
                            }
                        });
                    });

                    currentPageItem++;

                    return { html, tooltips };
                }
            } catch (error){
                console.error('Erro ao listar os itens da solicitação:', error);
                createToast('<?= StringHelper::convertToUtf8('Erro ao listar os itens da solicitação') ?>', 'danger', 3000);
            } finally {
                isLoadingItem = false;
            }

            return { html, tooltips };
        }

        async function createListDotacao(id, content){
            
            if(isLoadingItem || !hasMoreItem){
                return false;
            }

            isLoadingItem = true;

            let tooltips = [];
            let html = ``;

            try{
                const oParam = {
                    pc10_numero: id,
                    page: currentPageItem,
                    perPage: perPageItem
                }

                const response = await fetchData(`<?= route('LiberarSolicitacaoCompras.listDotacoes') ?>`, 'POST', oParam)
                const data = await response.json();

                if(data.success){
                    if(data.data.length === 0){
                        hasMoreItem = false;
                        return { html, tooltips };
                    }

                    data.data.forEach(function(value){
                        html += `
                            <tr>
                                <td>${ value.o58_coddot || '--/--' }</td>
                                <td>
                                    <span id="descricao-solicitacao-${ value.o58_coddot }" style="cursor: pointer;">${ value.classificacao || '--/--' }</span>
                                    <span id="tooltip-solicitacao-${ value.o58_coddot }" class="tooltip-default-K835A md" style="display: none;">
                                        ${ value.classificacao || '--/--' }
                                    </span>
                                </td>
                                <td>${ value.elemento || '--/--' }</td>
                                <td>${ value.fonte || '--/--' }</td>
                                <?php if(!empty($oPcParam->pc30_digval) && $oPcParam->pc30_digval == 't'): ?>
                                    <td>${ value.vlrestimado ? parseFloat(value.vlrestimado).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }) : '--/--' }</td>
                                <?php else: ?>
                                    <td>${ parseFloat(0.00).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }) }</td>
                                <?php endif; ?>
                            </tr>
                        `;

                        tooltips.push({
                            triggerEl: `descricao-solicitacao-${ value.o58_coddot }`,
                            targetEl: `tooltip-solicitacao-${ value.o58_coddot }`,
                            options: {
                                position: 'bottom',
                            }
                        })
                    });

                    currentPageItem++;

                    return { html, tooltips };
                }
            } catch(error){
                console.error('Erro ao listar as dotações da solicitação:', error);
                createToast('<?= StringHelper::convertToUtf8('Erro ao listar as dotações da solicitação') ?>', 'danger', 3000);
            } finally {
                isLoadingItem = false;
            }

            return { html, tooltips };
        }

        async function loadOpcoesListagem(){
            perfil = getSelectValues_pc101codigo();

            let oParam = {
                pc101_codigo: getSelectValues_pc101codigo(),
            };

            document.getElementById('loadingSolicitacoes').style.display = 'flex';
            try{
                const response = await fetchData(`<?= route('LiberarSolicitacaoCompras.opcoesListagem'); ?>`, 'POST', oParam);
                const data = await response.json();

                if(data.success){
                    let options = [];
                    let cont = 0;

                    Object.entries(data.data).map(([key, value]) => {
                        options.push({
                            value: key,
                            label: value
                        });

                        cont++;
                    });

                    clearSelectOptions_pc10solicitacaostatus();
                    setNewSelectOptions_pc10solicitacaostatus(options);
                    resetSolicitacao();
                } else {
                    createToast(data.message, 'danger', 3000);
                    document.getElementById('loadingSolicitacoes').style.display = 'none'; 
                }
            } catch(error){
                console.log(error)
                createToast('<?= StringHelper::convertToUtf8('Erro ao carregar as opções de listagem') ?>', 'danger', 3000);
                document.getElementById('loadingSolicitacoes').style.display = 'none';
            }

        }

        function aprovarSelecionados(){
            const solicitacoes = getSelecionados();

            if(solicitacoes.length === 0){
                createToast('<?= StringHelper::convertToUtf8('Nenhuma solicitação selecionada para aprovação') ?>', 'warning', 3000);
                return false;
            }
                        
            document.getElementById('contentDialogSolicitacao').innerHTML = `
                <p><?= StringHelper::convertToUtf8('Você tem certeza que deseja <b>aprovar</b> as solicitações selecionadas?') ?></p>
            `;

            document.getElementById('aceiteDialogSolicitacaoModal').onclick = function(){
                aprovar(solicitacoes);
                closeModal('dialogLiberarSolicitacao');
            }

            openModal('dialogLiberarSolicitacao');
        }

        async function aprovar(solicitacoes){
            let oParam = {
                pc101_codigo: getSelectValues_pc101codigo(),
                pc10_solicitacaostatus: getSelectValues_pc10solicitacaostatus(),
                solicitacoes: solicitacoes
            };

            try{
                const response = await fetchData(`<?= route('LiberarSolicitacaoCompras.aprovarSolicitacao') ?>`, 'POST', oParam);
                const data = await response.json();

                if(data.success){
                    createToast(data.message, 'success', 3000);
                    resetSolicitacao();
                } else {
                    createToast(data.message, 'danger', 3000);
                }
            } catch(error){
                createToast('<?= StringHelper::convertToUtf8('Erro ao aprovar as solicitações') ?>', 'danger', 3000);
            }
        }

        function reprovarSelecionados(){
            const solicitacoes = getSelecionados();

            if(solicitacoes.length === 0){
                createToast('<?= StringHelper::convertToUtf8('Nenhuma solicitação selecionada para reprovação') ?>', 'warning', 3000);
                return false;
            }

            document.getElementById('contentDialogSolicitacao').innerHTML = `
                <p><?= StringHelper::convertToUtf8('Você tem certeza que deseja <b>reprovar</b> as solicitações selecionadas?') ?></p>
            `;

            document.getElementById('aceiteDialogSolicitacaoModal').onclick = function(){
                motivoReprovacao(solicitacoes);
                closeModal('dialogLiberarSolicitacao');
            }

            openModal('dialogLiberarSolicitacao');
        }

        function motivoReprovacao(solicitacoes){
            document.getElementById('inputJustificativaReprovacaoSolicitacao').value = '';
            openModal('justificativaReprovacaoSolicitacao');

            document.getElementById('salvarJustificativaSolicitacaoModal').onclick = function(){
                const justificativa = document.getElementById('inputJustificativaReprovacaoSolicitacao').value;
                if(!justificativa){
                    createToast('Por favor informe a justificativa', 'warning', 3000);
                    return false;
                }

                if(justificativa.length < 10){
                    createToast('<?= StringHelper::convertToUtf8('Por favor informe uma justificativa com no mínimo 10 caracteres.') ?>', 'warning', 3000);
                    return false;
                }

                if(justificativa.length > 500){
                    createToast('<?= StringHelper::convertToUtf8('Por favor informe uma justificativa com no máximo 500 caracteres.') ?>', 'warning', 3000);
                    return false;
                }

                reprovar(solicitacoes, justificativa);
                closeModal('justificativaReprovacaoSolicitacao');
            }
        }

        async function reprovar(solicitacoes, justificativa){
            let oParam = {
                pc101_codigo: getSelectValues_pc101codigo(),
                pc10_solicitacaostatus: getSelectValues_pc10solicitacaostatus(),
                solicitacoes: solicitacoes,
                justificativa
            };
            
            try{
                const response = await fetchData(`<?= route('LiberarSolicitacaoCompras.reprovarSolicitacao'); ?>`, 'POST', oParam);
                const data = await response.json();

                if(data.success){
                    createToast(data.message, 'success', 3000);
                    resetSolicitacao();
                } else {
                    createToast(data.message, 'danger', 3000);
                }
            } catch(error){
                createToast('<?= StringHelper::convertToUtf8('Erro ao aprovar as solicitações') ?>', 'danger', 3000);
            }
        }

        function cancelarAprovacaoReprovacao(){
            const solicitacoes = getSelecionados();

            if(solicitacoes.length === 0){
                createToast('<?= StringHelper::convertToUtf8('Nenhuma solicitação selecionada para cancelar a aprovação/reprovação') ?>', 'warning', 3000);
                return false;
            }

            document.getElementById('contentDialogSolicitacao').innerHTML = `
                <p><?= StringHelper::convertToUtf8('Você tem certeza que deseja <b>cancelar</b> a aprovação/reprovação das solicitações selecionadas?') ?></p>
            `;

            document.getElementById('aceiteDialogSolicitacaoModal').onclick = function(){
                cancelar(solicitacoes);
                closeModal('dialogLiberarSolicitacao');
            }

            openModal('dialogLiberarSolicitacao');
        }

        async function cancelar(solicitacoes){
            let dataCheckbox = solicitacoes.map(num => {
                const checkbox = document.querySelector(`input[name="solicitacoes[]"][value="${num}"]`);
                return {
                    solicitacao: num,
                    status: checkbox ? parseInt(checkbox.getAttribute('data-status')) : null
                };
            });

            let oParam = {
                pc101_codigo: getSelectValues_pc101codigo(),
                pc10_solicitacaostatus: getSelectValues_pc10solicitacaostatus(),
                solicitacoes: dataCheckbox
            };

            try{
                const response = await fetchData(`<?= route('LiberarSolicitacaoCompras.cancelarSolicitacao') ?>`, 'POST', oParam);
                const data = await response.json();

                if(data.success){
                    createToast(data.message, 'success', 3000);
                    resetSolicitacao();
                } else {
                    createToast(data.message, 'danger', 3000);
                }
            } catch(error){
                createToast('<?= StringHelper::convertToUtf8('Erro ao cancelar as solicitações') ?>', 'danger', 3000);
            }
        }

        function getSelecionados(){
            const selecionados = Array.from(document.querySelectorAll('input[name="solicitacoes[]"]:checked'))
                .map(checkbox => checkbox.value);
            return selecionados;
        }

        function openFrameSolicitacao(e, pc10_numero){
            e.preventDefault();
            let sUrl = '<?= route('LiberarSolicitacaoCompras.detalhesSolicitacao') ?>?pc10_numero='+pc10_numero;

            if(typeof iframe_solicitacao_consulta != 'undefined'){
                iframe_solicitacao_consulta.jan.location.href = sUrl;
                iframe_solicitacao_consulta.setPosX("0px");
                iframe_solicitacao_consulta.setPosY("0px");
                iframe_solicitacao_consulta.setAltura("100%");
                iframe_solicitacao_consulta.setLargura("100%");
                iframe_solicitacao_consulta.show();
                if(document.querySelector(`div.DBJanelaIframe`)){
                    document.querySelector(`div.DBJanelaIframe`).style.position = 'fixed';
                }
                return false;
            }

            let frame = js_OpenJanelaIframe(
                'CurrentWindow.corpo',
                'iframe_solicitacao_consulta',
                sUrl,
                '<?= StringHelper::convertToUtf8('Consulta Solicitação') ?>',
                false
            );

            if(frame){
                frame.setAltura("100%");
                frame.setLargura("100%");
                frame.setPosX("0px");
                frame.setPosY("0px");
                frame.hide();
                iframe_solicitacao_consulta.show();
                if(document.querySelector(`div.DBJanelaIframe`)){
                    document.querySelector(`div.DBJanelaIframe`).style.position = 'fixed';
                }
            }

        }

        window.addEventListener('scroll', function() {
            const nearBottom = window.innerHeight + window.scrollY >= document.body.offsetHeight - 100;
            if (nearBottom && !isLoading && hasMore) {
                loadingSolicitacoes();
            }
        });

        document.addEventListener('DOMContentLoaded', function(){
            setSelectValue_pc101codigo('<?= array_keys($aPerfisAcesso)[0]; ?>');
            perfil = getSelectValues_pc101codigo();
            toggleFiltroDepartamento();
            loadOpcoesListagem();
        });

        function toggleFiltroDepartamento(){
            const pc101_codigo = getSelectValues_pc101codigo();

            if(['1'].includes(pc101_codigo.toString())){
                toggleSelectDisabled_departamentoFiltro(true);
                setSelectValue_departamentoFiltro(depto);
            } else if(perfil != getSelectValues_pc101codigo()){
                toggleSelectDisabled_departamentoFiltro(false);
                resetSelectToDefault_departamentoFiltro();
            } else {
                toggleSelectDisabled_departamentoFiltro(false);
            }
        }

        function toggleButtonAction(){
            pc101_codigo = getSelectValues_pc101codigo();
            pc10_solicitacaostatus = getSelectValues_pc10solicitacaostatus();

            if(
                (pc101_codigo == 1 && pc10_solicitacaostatus == 2)
                || (pc101_codigo == 2 && pc10_solicitacaostatus == 3)
                || (pc101_codigo == 3 && pc10_solicitacaostatus == 4)
            ){
                document.getElementById('aprovarSelecionados').disabled = false;
                document.getElementById('reprovarSelecionados').disabled = false;
                document.getElementById('cancelarAprovacaoReprovacao').disabled = true;
            } else if(
                (pc101_codigo == 1 && pc10_solicitacaostatus == 3)
                || (pc101_codigo == 2 && pc10_solicitacaostatus == 4)
                || (pc101_codigo == 3 && pc10_solicitacaostatus == 8)
            ){
                document.getElementById('aprovarSelecionados').disabled = true;
                document.getElementById('reprovarSelecionados').disabled = true;
                document.getElementById('cancelarAprovacaoReprovacao').disabled = false;
            }
        }

    </script>
</body>

</html>