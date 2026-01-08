<?php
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
    .custom-textarea-class{
        width: 100%;
    }

    td.gridjs-td p{
        display: inline !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #ListaPlanoContratacaoItens table.gridjs-table .gridjs-thead th:first-child,
    #ListaPlanoContratacaoItens table.gridjs-table .gridjs-tbody td:first-child{
        width: 25px !important;
    }

    .custom-textarea-class{
        width: 100%;
    }
    .tr-empty-change td {
        background-color: rgba(255, 255, 255, 0.5); /* branco com 50% de opacidade */
    }

    .tr-send-pncp td {
        background-color: rgba(77, 77, 255, 0.5) !important; /* azul com transparência */
    }

    .tr-change-pncp td {
        background-color: rgba(209, 240, 124, 0.5) !important; /* verde-claro com transparência */
    }

    .table-vlr-estimado-qtde-itens {
        width: 100%;
        border-collapse: collapse;
    }

    .qtde-itens,
    .valor-estimado{
        font-size: 30px;
        padding: 15px 10px;
        display: block;
        color: white;
        font-weight: bold;
    }

    .valor-estimado {
        background: #689E39;
    }

    .qtde-itens {
        background: #2296F3;
    }

    .qtd-valor-loading-spinner {
        display: inline-block;
        width: 25px;
        height: 25px;
        border: 3px solid #fff;
        border-top: 3px solid transparent;
        border-radius: 50%;
        animation: gridjs-spin 0.8s linear infinite;
        margin-right: 6px;
        vertical-align: middle;
    }

    @keyframes gridjs-spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

</style>

<body>
    <?php $component->render('toast/default') ?>
    <?php $component->render('icons') ?>

    <div class="container" style="position: relative;">
        <div class="row">
            <div class="col-12">
                <div class="divider-row">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Demonstrativo de Dados') ?></span>
                </div>
            </div>
        </div>
        <div class="row" style="margin-top: 10px; margin-bottom: 10px">
            <div class="col xs-12 sm-12 md-4 lg-4 xl-4">
                <div class="row">
                    <div class="col xs-12 sm-12 md-4 lg-4 xl-4">
                        <b>Valor estimado:</b>
                    </div>
                    <div class="col xs-12 sm-12 md-8 lg-8 xl-8">
                        <span id="valor_estimado" class="valor-estimado">
                            R$ <span class="qtd-valor-loading-spinner"></span>
                        </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col xs-12 sm-12 md-4 lg-4 xl-4">
                        <b>Qtde. de Itens:</b>
                    </div>
                    <div class="col xs-12 sm-12 md-8 lg-8 xl-8">
                        <span id="qtde_itens" class="qtde-itens">
                            <span class="qtd-valor-loading-spinner"></span>
                        </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col xs-12 sm-12 md-12 lg-12 xl-12">
                        <?php $component->render('buttons/solid', [
                            'id' => 'downloadItensPlanoContratacao',
                            'designButton' => 'primary',
                            'message' => 'Baixar Arquivo',
                            'onclick' => "downloadItensPlanoContratacao()",
                            'size' => 'sm',
                            'disabled' => empty($oPlanoContratacao['mpc01_is_send_pncp'])
                        ]); ?>
                    </div>
                </div>
            </div>
            <div class="col xs-12 sm-12 md-8 lg-8 xl-8">
                <?php $component->render('chart/pie', [
                    'id'       => 'ChartPlanoContratacaoItems',
                    'height'   => '255px',
                    'position' => 'right',
                    'callback' => 'formatLabelGraficoPlanoContratacao'
                ]) ?>
            </div>
        </div>

        <div class="row" style="margin-bottom: 5px;">
            <div class="col-12">
                <div class="divider-row">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Itens Plano de Contração') ?></span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col x-12 sm-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/selects/choices/simple', [
                        'id' => 'exercicio',
                        'name' => 'exercicio',
                        'label' => 'Exercicio:',
                        'size' => 'md',
                        'options' => $exercicios,
                        'selected' => !empty($oPlanoContratacao['mpc01_ano']) ? $oPlanoContratacao['mpc01_ano'] : null
                    ])
                ?>
            </div>
            <div class="col x-12 sm-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/date/simple', [
                    'id'          => 'previsao',
                    'name'        => 'previsao',
                    'label'       => StringHelper::convertToUtf8('Previsão:'),
                    'size'        => 'md',
                    'inputClass'  => 'datepicker-input',
                ]) ?>
            </div>
            <div class="col x-12 sm-12 md-3 lg-3 xl-3">
                <?php $component->render('inputs/selects/choices/ajax', [
                    'id'               => 'subgrupo',
                    'name'             => 'subgrupo',
                    'label'            => 'Subgrupo:',
                    'startIndex'       => 1,
                    'size'             => 'md',
                    'placeholder'      => 'Digite o subgrupo',
                    'routeAjax'        => route('subgrupo.search'),
                ]);
                ?>
            </div>
            <div class="col x-12 sm-12 md-5 lg-5 xl-5">
                <?php $component->render('inputs/selects/choices/ajax', [
                        'id'          => 'elementoDespesas',
                        'name'        => 'elementoDespesas',
                        'label'       => 'Elemento de despesa:',
                        'startIndex'  => 1,
                        'size'        => 'md',
                        'placeholder' => 'Digite o elemento',
                        'routeAjax'   => route('orcelemento.search'),
                    ]);
                ?>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'novoItemPlanoContratacao',
                'designButton' => 'success',
                'message' => 'Novo Item',
                'onclick' => "novoItemPlanoContratacao()",
                'size' => 'sm'
            ]); ?>
            <?php $component->render('buttons/solid', [
                'id' => 'processarFiltroItensPlanoContratacao',
                'designButton' => 'primary',
                'message' => 'Processar',
                'onclick' => "processarFiltroItensPlanoContratacao()",
                'size' => 'sm'
            ]); ?>
            <?php $component->render('buttons/solid', [
                'id' => 'limparFiltroItensPlanoContratacao',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Limpar'),
                'onclick' => "limparFiltroItensPlanoContratacao()",
                'size' => 'sm',
            ]); ?>
        </div>
        <hr style="border: 1px solid #ccc; margin: 15px 0 25px;">
        <div class="row" style="margin-bottom: 0.5em;">
            <div class="col xs-12 sm-12 md-12 lg-12 xl-12">
                <?php $component->render('tables/gridJs/serverSideGrid', [
                    'id'                         => 'ListaPlanoContratacaoItens',
                    'emptyTableFirstLoadMessage' => 'Ops, nenhum item encontrado.',
                    'columns'                    => $columns,
                    'apiUrl'                     => route('datagrid.getPlanoContratacaoItens', $mpc01_codigo),
                    'perPage'                    => 20,
                    'search'                     => true,
                    'sort'                       => true,
                    'fixedHeight'                => '400px',
                    'rowClick'                   => true,
                    'multiSelect'                => true,
                    'rowClickFunction'           => 'changeItemPlanoContratacao',
                    'fixedHeader'                => true,
                    'editFunction'               => 'editItemPlanoContratacao',
                    'deleteFunction'             => 'deleteItemPlanoContratacao',
                    'observerFunction'           => 'observerLoadItemPlanoContratacao',
                    'infiniteScroll'             => true
                ]); ?>
            </div>
        </div>
        <div class="row" style="margin-bottom: 1.5em;">
            <div class="col xs-12 sm-12 md-7 lg-7 xl-7">
                <div class="row" style="column-gap: 0;">
                    <div class="col xs-12 sm-12 md-3 lg-3 xl-3" style="background: #fff; font-weight: bold; padding: 6px 6px 0 6px; font-size: 10px;">
                        Itens sem PCA
                    </div>
                    <div class="col xs-12 sm-12 md-3 lg-3 xl-3" style="background: #D1F07C; padding: 6px 6px 0 6px; font-weight: bold; font-size: 10px;">
                        Itens vinculados ao PCA
                    </div>
                    <div class="col xs-12 sm-12 md-3 lg-3 xl-3" style="background: #4D4DFF; padding: 6px 6px 0 6px; font-weight: bold; font-size: 10px;">
                        Itens publicados PNCP
                    </div>
                </div>
            </div>
            <div class="col xs-12 sm-12 md-5 lg-5 xl-5">
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'salvarItensPlanoContratacao',
                'designButton' => 'success',
                'message' => 'Salvar Itens',
                'onclick' => "salvarItensPlanoContratacao()",
                'size' => 'sm'
            ]); ?>
            <?php $component->render('buttons/solid', [
                'id' => 'retificarItensPlanoContratacao',
                'designButton' => 'warning',
                'message' => 'Retificar Itens',
                'onclick' => "retificarItensPlanoContratacao()",
                'size' => 'sm',
            ]); ?>
            <?php $component->render('buttons/solid', [
                'id' => 'removerItensPlanoContratacao',
                'designButton' => 'danger',
                'message' => 'Remover Itens',
                'onclick' => "removerItensPlanoContratacao()",
                'size' => 'sm',
            ]); ?>
        </div>
    </div>


    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Remoção'),
        'id' => 'messageDeleteItemPlanoContratacaoModal',
        'size' => 'sm'
    ], true); ?>
        <div class="row">
            <div class="col-12" style="text-align: center;">
                <i class="icon exclamation-triangle warning" style="margin: 0px; width: 60px; height: 60px;"></i>
            </div>
            <div id="messageDeleteItem" class="col-12"></div>
            <div class="col-12" id="containInputTextareaJustificativaItemPlanoContratacao" style="display: none;">
                <?php $component->render('inputs/textarea/simple', [
                    'id' => 'inputJustificativaRemocaoItemPlanoContratacao',
                    'placeholder' => StringHelper::convertToUtf8('Informe a justificativa'),
                    'label' => '',
                    'name' => 'inputJustificativaRemocaoItemPlanoContratacao',
                    'inputClass' => 'custom-textarea-class',
                    'value' => '',
                ]) ?>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'removeItemPlanoContratacao',
                'designButton' => 'success',
                'message' => 'Sim, continuar!',
                'onclick' => "removeItemPlanoContratacao()"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'fecharMessageDeleteItemPlanoContratacaoModal',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Fechar'),
                'onclick' => "closeModal(`messageDeleteItemPlanoContratacaoModal`)"
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Retificação'),
        'id' => 'messageRetificacaoItemPlanoContratacaoModal',
        'size' => 'sm'
    ], true); ?>
        <div class="row">
            <div class="col-12" style="text-align: center;">
                <i class="icon exclamation-triangle warning" style="margin: 0px; width: 60px; height: 60px;"></i>
            </div>
            <div class="col-12">
                <b><?= StringHelper::convertToUtf8('Deseja realmente realizar a retificação dos itens?') ?></b>
            </div>
            <div class="col-12" id="containInputTextareaJustificativaItemPlanoContratacao">
                <?php $component->render('inputs/textarea/simple', [
                    'id' => 'inputJustificativaRetificacaoItemPlanoContratacao',
                    'placeholder' => StringHelper::convertToUtf8('Informe a justificativa'),
                    'label' => '',
                    'name' => 'inputJustificativaRetificacaoItemPlanoContratacao',
                    'inputClass' => 'custom-textarea-class',
                    'value' => '',
                ]) ?>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'retificacaoItemPlanoContratacao',
                'designButton' => 'success',
                'message' => 'Sim, continuar!',
                'onclick' => "retificacaoItemPlanoContratacao()"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'fecharMessageDeleteItemPlanoContratacaoModal',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Fechar'),
                'onclick' => "closeModal(`messageRetificacaoItemPlanoContratacaoModal`)"
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Item'),
        'id' => 'addItemModal',
        'size' => 'full'
    ], true); ?>
        <div class="row">
            <div class="col-12" style="margin-bottom: 5px;">
                <div class="divider-row">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Dados Item Plano de Contratação') ?></span>
                </div>
            </div>
        </div>
        <div class="row">
            <input type="hidden" id="mpc01_codigo" name="mpc01_codigo" value="<?= $mpc01_codigo ?>">
            <input type="hidden" id="mpcpc01_codigo" name="mpcpc01_codigo">
            <div class="col xs-12 sm-12 md-12 md-1 lg-1 xl-1">
                    <?php $component->render('inputs/text/simple', [
                    'id' => 'mpc02_codigo',
                    'placeholder' => '',
                    'name' => 'mpc02_codigo',
                    'label' => 'Cod. Item:',
                    'disabled' => true
                ]) ?>
            </div>
            <div class="col xs-12 sm-12 md-12 md-1 lg-1 xl-1">
                <?php $component->render('inputs/text/anchorWithSearch', [
                    'id'                  => 'mpc02_codmater',
                    'idModal'             => 'pcMaterModal',
                    'idGrid'              => 'ListCodMaterListItem',
                    'placeholder'         => 'Selecione o Item',
                    'label'               => StringHelper::convertToUtf8('Cód. Item:'),
                    'size'                => 'md',
                    'inputChangeFunction' => 'codMaterSearchByNumber',
                    'delay'               => 400
                ]) ?>
            </div>
            <?php $component->render('modais/simpleModal/startModal',
                    [
                        'id' => 'pcMaterModal',
                        'size' => 'full'
                    ],
                    true
            ); ?>
            <div style="margin-top: 40px;"></div>
                <?php $component->render('tables/gridJs/serverSideGrid', [
                    'id'                     => 'ListCodMaterListItem',
                    'columns'                => $columnsPcMater,
                    'apiUrl'                 => route('datagrid.getPcMater'),
                    'perPage'                => 10,
                    'search'                 => true,
                    'sort'                   => true,
                    'fixedHeader'            => true,
                    'rowDoubleClick'         => true,
                    'rowDoubleClickFunction' => 'pcMaterDoubleClick',
                ]); ?>
            <?php $component->render('modais/simpleModal/endModal', [], true); ?>

            <div class="col xs-12 sm-12 md-12 md-6 lg-6 xl-6">
                <?php $component->render('inputs/selects/choices/ajax', [
                    'id'               => 'descpcmater',
                    'name'             => 'descpcmater',
                    'label'            => 'Item:',
                    'startIndex'       => 1,
                    'size'             => 'md',
                    'placeholder'      => 'Digite o item',
                    'routeAjax'        => route('pcmater.search'),
                    'onChangeFunction' => 'changePcMater'
                ]);
                ?>
            </div>
            <div class="col xs-12 sm-12 md-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/date/simple', [
                    'id'          => 'mpcpc01_datap',
                    'name'        => 'mpcpc01_datap',
                    'label'       => StringHelper::convertToUtf8('Previsão:'),
                    'size'        => 'md',
                    'inputClass'  => 'datepicker-input',
                ]) ?>
            </div>
            <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/selects/choices/simple', [
                        'id'         => 'mpc02_categoria',
                        'name'       => 'mpc02_categoria',
                        'label'      => 'Categoria:',
                        'startIndex' => 1,
                        'size'       => 'md',
                        'options'    => $categorias
                    ]);
                ?>
            </div>
        </div>
        <div class="row">
            <div class="col xs-12 sm-12 md-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/text/simple', [
                    'id'          => 'mpcpc01_qtdd',
                    'placeholder' => '',
                    'name'        => 'mpcpc01_qtdd',
                    'label'       => StringHelper::convertToUtf8('Qtd.:'),
                    'placeholder' => 'Informe a quantidade'
                ]) ?>
            </div>
            <div class="col xs-12 sm-12 md-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/text/simple', [
                    'id'          => 'mpcpc01_vlrunit',
                    'placeholder' => '',
                    'name'        => 'mpcpc01_vlrunit',
                    'label'       => StringHelper::convertToUtf8('Vlr. Unit.:'),
                    'placeholder' => StringHelper::convertToUtf8('Informe o valor unitário')
                ]) ?>
            </div>
            <div class="col xs-12 sm-12 md-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/text/simple', [
                    'id'          => 'mpcpc01_vlrtotal',
                    'placeholder' => '',
                    'name'        => 'mpcpc01_vlrtotal',
                    'label'       => StringHelper::convertToUtf8('Vlr. Total:'),
                    'placeholder' => StringHelper::convertToUtf8('Informe o valor total'),
                    'readonly'    => true
                ]) ?>
            </div>
            <div class="col xs-12 sm-12 md-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/selects/choices/simple', [
                        'id'         => 'mpc02_un',
                        'name'       => 'mpc02_un',
                        'label'      => 'Unidade:',
                        'startIndex' => 1,
                        'size'       => 'md',
                        'options'    => $unidades
                    ]);
                ?>
            </div>
            <div class="col xs-12 sm-12 md-12 md-4 lg-4 xl-4">
                <?php $component->render('inputs/selects/choices/simple', [
                        'id'         => 'mpc02_depto',
                        'name'       => 'mpc02_depto',
                        'label'      => 'Departamento:',
                        'startIndex' => 1,
                        'size'       => 'md',
                        'options'    => $departamento
                    ]);
                ?>
            </div>
        </div>
        <div class="row">
            <div class="col xs-12 sm-12 md-12 md-3 lg-3 xl-3">
                <?php $component->render('inputs/selects/choices/simple', [
                        'id'         => 'mpc02_catalogo',
                        'name'       => 'mpc02_catalogo',
                        'label'      => StringHelper::convertToUtf8('Catálogo:'),
                        'startIndex' => 1,
                        'size'       => 'md',
                        'options'    => $catalogos,
                    ]);
                ?>
            </div>
            <div class="col xs-12 sm-12 md-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/selects/choices/simple', [
                        'id'         => 'mpc02_tproduto',
                        'name'       => 'mpc02_tproduto',
                        'label'      => StringHelper::convertToUtf8('Tipo de produto:'),
                        'startIndex' => 1,
                        'size'       => 'md',
                        'options'    => $tipoProdutos,
                    ]);
                ?>
            </div>
            <div class="col xs-12 sm-12 md-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/text/anchorWithSearch', [
                    'id'                  => 'mpc02_subgrupo',
                    'idModal'             => 'subGrupoModal',
                    'idGrid'              => 'ListSubGrupoItem',
                    'placeholder'         => 'Selecione o sub grupo',
                    'label'               => StringHelper::convertToUtf8('Cód. Sub Grupo:'),
                    'size'                => 'md',
                    'inputChangeFunction' => 'codSubGrupoSearchByNumber',
                    'delay'               => 400
                ]) ?>
            </div>
            <?php $component->render('modais/simpleModal/startModal',
                    [
                        'id' => 'subGrupoModal',
                        'size' => 'full'
                    ],
                    true
            ); ?>
            <div style="margin-top: 40px;"></div>
                <?php /*$component->render('tables/gridJs/serverSideGrid', [
                    'id'                     => 'ListSubGrupoItem',
                    'columns'                => $columnsPcSubGrupo,
                    'apiUrl'                 => route('subgrupo.getListPcSubGrupo'),
                    'perPage'                => 10,
                    'search'                 => true,
                    'sort'                   => true,
                    'fixedHeader'            => true,
                    'rowDoubleClick'         => true,
                    'rowDoubleClickFunction' => 'subGrupoDoubleClick',
                ]);*/ ?>
            <?php $component->render('modais/simpleModal/endModal', [], true); ?>
            <div class="col xs-12 sm-12 md-12 md-4 lg-5 xl-5">
                <?php $component->render('inputs/selects/choices/ajax', [
                        'id'               => 'descsubgrupo',
                        'name'             => 'descsubgrupo',
                        'label'            => 'Sub Grupo:',
                        'startIndex'       => 1,
                        'size'             => 'md',
                        'placeholder'      => 'Digite o sub grupo',
                        'routeAjax'        => route('subgrupo.search'),
                        'onChangeFunction' => 'changeSubGrupo'
                    ]);
                ?>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'salvarItemPlanoContratacao',
                'designButton' => 'success',
                'message' => 'Salvar',
                'onclick' => "salvarItemPlanoContratacao()",
                'size' => 'sm'
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'LimparItemPlanoContratacao',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Cancelar'),
                'onclick' => "LimparItemPlanoContratacao()",
                'size' => 'sm'
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

    <?= $component->render('loading', ['id' => 'loadingPublicacaoPlanoContratacao', 'show' => false ]); ?>
    <?= $component->render('tooltip/default', ['id' => 'tooltipDescricao']) ?>
    <?= $component->render('mask/cleave') ?>
</body>

<script>
    const urlGridItens = '<?= route('datagrid.getPlanoContratacaoItens', $mpc01_codigo) ?>';
    const mpc01_codigo = '<?= $mpc01_codigo ?>';
    const wrappers = document.querySelectorAll('#ListaPlanoContratacaoItens, #ListCodMaterListItem');
    const observer = new MutationObserver(() => {
        document.querySelectorAll('.content-cell-descricao, .content-cell-descricao, .content-cell-complemento, .content-cell-desc_elemento, .content-cell-sub_grupo, .content-cell-elemento').forEach(cell => {
            const p = cell.querySelector('p');
            const span = cell.querySelector('span');

            const pId = p ? p.id : null;
            const spanId = span ? span.id : null;

            if(pId && spanId){
                createTooltiptooltipDescricao(pId, spanId, { position: 'bottom' });
            }
        });
    });

    const eventInput = new Event('input', { bubbles: true });
    const eventBlur = new Event('blur', { bubbles: true });
    const colorEmptyChange = 'tr-empty-change'
    const colorSendPncp = 'tr-send-pncp'
    const colorChangePncp = 'tr-change-pncp'
    let itensPlanoContratacaoCheck = [];

    wrappers.forEach(wrapper => {
        observer.observe(wrapper, { childList: true, subtree: true });
    })

    new Cleave('#mpcpc01_qtdd', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand',
        delimiter: '.',
        numeralDecimalMark: ',',
        numeralDecimalScale: 4
    });

    new Cleave('#mpcpc01_vlrunit', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand',
        delimiter: '.',
        numeralDecimalMark: ',',
        numeralDecimalScale: 4
    });

    new Cleave('#mpcpc01_vlrtotal', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand',
        delimiter: '.',
        numeralDecimalMark: ',',
        numeralDecimalScale: 4
    });

    document.getElementById('mpcpc01_qtdd').addEventListener('blur', calcValorTotal);
    document.getElementById('mpcpc01_vlrunit').addEventListener('blur', calcValorTotal);
    
    function convertToBrFormatNumber(value){
        return (new Intl.NumberFormat('pt-BR', { minimumFractionDigits: 4, maximumFractionDigits: 4 })).format(value);
    }

    function convertToEnFormatNumber(value){
        return parseFloat(value.replaceAll('.', '').replace(',', '.'));
    }

    function calcValorTotal(){
        let qtd = parseFloat(convertToEnFormatNumber(document.getElementById('mpcpc01_qtdd').value));
        let valorUnit = parseFloat(convertToEnFormatNumber(document.getElementById('mpcpc01_vlrunit').value));
        let valorTotal = (qtd || 0) * (valorUnit || 0);
        document.getElementById('mpcpc01_vlrtotal').value = convertToBrFormatNumber(valorTotal);
    }

    function processarFiltroItensPlanoContratacao(){
        let url = `${urlGridItens}?`;
        let exercicio = getSelectValues_exercicio();
        let previsao = document.getElementById('previsao').value;
        let subgrupo = getSelectValues_subgrupo();
        let elementoDespesas = getSelectValues_elementoDespesas();

        if(exercicio){
            url += `&exercicio=${exercicio}`
        }

        if(previsao){
            url += `&mpc02_datap=${previsao}`;
        }

        if(subgrupo){
            url += `&subgrupo=${subgrupo}`
        }

        if(elementoDespesas){
            url += `&elementoDespesas=${elementoDespesas}`;
        }

        refreshGridListaPlanoContratacaoItens(url);
    }

    function limparFiltroItensPlanoContratacao(){
        resetSelectToDefault_exercicio();
        document.getElementById('previsao').value = '';
        resetSelectToDefault_subgrupo();
        resetSelectToDefault_elementoDespesas();
        cleanSearchListaPlanoContratacaoItens();

        processarFiltroItensPlanoContratacao();
    }

    function changePcMater(value){
        document.getElementById('mpc02_codmater').value = value;
    }

    async function codMaterSearchByNumber(codPcmater){
        if(!codPcmater){
            document.getElementById('descpcmater').value = '';
            resetSelectToDefault_descpcmater();
            return false;
        }

        await fetchData(`<?= route('pcmater.find') ?>?pcmater=${codPcmater}`)
            .then(response => response.json())
            .then(data => {
                if(data && data.data && data.data.pc01_descrmater){
                    setSelectValue_descpcmater(codPcmater, data.data.pc01_descrmater);
                } else {
                    document.getElementById('mpc02_codmater').value = '';
                    resetSelectToDefault_descpcmater();
                }
            })
            .catch(error => {
                document.getElementById('mpc02_codmater').value = '';
                resetSelectToDefault_descpcmater();
                createToast('Erro ao buscar Item', 'danger', 3000)
            });
    }

    function pcMaterDoubleClick(row){
        const pc01_codmater = row.cells[0].data;
        const pc01_descrmater = row.cells[1].data;
        const pc01_complmater = row.cells[2].data;

        document.getElementById('mpc02_codmater').value = pc01_codmater;
        setSelectValue_descpcmater(pc01_codmater, [pc01_descrmater, pc01_complmater].join(' - '));

        closeModal('pcMaterModal');
    }

    function changeSubGrupo(value){
        document.getElementById('mpc02_subgrupo').value = value;
    }

    async function codSubGrupoSearchByNumber(codSubgrupo) {
        if(!codSubgrupo){
            document.getElementById('descsubgrupo').value = '';
            resetSelectToDefault_descsubgrupo();
            return false;
        }

        await fetchData(`<?= route('subgrupo.find') ?>?subgrupo=${codSubgrupo}`)
            .then(response => response.json())
            .then(data => {
                if(data && data.data && data.data.pc04_descrsubgrupo){
                    setSelectValue_descsubgrupo(codSubgrupo, data.data.pc04_descrsubgrupo);
                } else {
                    document.getElementById('mpc02_subgrupo').value = '';
                    resetSelectToDefault_descsubgrupo();
                }
            })
            .catch(error => {
                document.getElementById('mpc02_subgrupo').value = '';
                resetSelectToDefault_descsubgrupo();
                createToast('Erro ao buscar Item', 'danger', 3000)
            });
    }

    function subGrupoDoubleClick(row){
        const pc04_codsubgrupo = row.cells[0].data;
        const pc04_descrsubgrupo = row.cells[1].data;

        document.getElementById('mpc02_subgrupo').value = pc04_codsubgrupo;
        setSelectValue_descsubgrupo(pc04_codsubgrupo, pc04_descrsubgrupo);

        closeModal('subGrupoModal');
    }

    function salvarItemPlanoContratacao(){
        const oParam = {
            mpc01_codigo: document.getElementById('mpc01_codigo').value,
            mpc02_codigo: document.getElementById('mpc02_codigo').value,
            mpc02_codmater: document.getElementById('mpc02_codmater').value,
            mpcpc01_datap: document.getElementById('mpcpc01_datap').value,
            mpc02_categoria: getSelectValues_mpc02categoria(),
            mpcpc01_qtdd: document.getElementById('mpcpc01_qtdd').value,
            mpcpc01_vlrunit: document.getElementById('mpcpc01_vlrunit').value,
            mpcpc01_vlrtotal: document.getElementById('mpcpc01_vlrtotal').value,
            mpc02_un: getSelectValues_mpc02un(),
            mpc02_depto: getSelectValues_mpc02depto(),
            mpc02_catalogo: getSelectValues_mpc02catalogo(),
            mpc02_tproduto: getSelectValues_mpc02tproduto(),
            mpc02_subgrupo: document.getElementById('mpc02_subgrupo').value,
            mpcpc01_codigo: document.getElementById('mpcpc01_codigo').value
        }

        if(!validateSave(oParam)){
            return false;
        }

        if(!oParam.mpc02_codigo){
            create(oParam);
            return false;
        }

        update(oParam);
    }

    async function create(oParam){
        await fetchData(`<?= route('PlanoDeContratacaoItem.create') ?>`, 'POST', oParam)
                .then(response => response.json())
                .then(data => {
                    if(data && data.success){
                        createToast('Item salvo com sucesso', 'success', 3000);
                        LimparItemPlanoContratacao();
                        refreshGridListaPlanoContratacaoItens();
                        updateValoresPlano();
                        loadDadosGrafico();
                    } else {
                        createToast(data.message, 'danger', 3000);
                    }
                })
                .catch(error => {
                    createToast('Erro ao salvar Item', 'danger', 3000);
                });
    }

    async function update(oParam){
        await fetchData(`<?= route('PlanoDeContratacaoItem.update') ?>`, 'POST', oParam)
            .then(response => response.json())
            .then(data => {
                if(data && data.success){
                    createToast('Item salvo com sucesso', 'success', 3000);
                    LimparItemPlanoContratacao();
                    refreshGridListaPlanoContratacaoItens();
                    updateValoresPlano();
                    loadDadosGrafico();
                } else {
                    createToast(data.message, 'danger', 3000);
                }
            })
            .catch(error => {
                createToast('Erro ao salvar item', 'danger', 3000)
            })
    }

    function validateSave(oData){
        if(!oData.mpc02_codmater){
            createToast('<?= StringHelper::convertToUtf8('Item não informado') ?>', 'danger', 3000);
            return false;
        }

        if(!oData.mpcpc01_datap){
            createToast('<?= StringHelper::convertToUtf8('Previsão não informado') ?>', 'danger', 3000);
            return false;
        }

        if(!dataValida(oData.mpcpc01_datap)){
            createToast('<?= StringHelper::convertToUtf8('Por favor, informe uma data válida') ?>', 'danger', 3000);
            return false;
        }

        if(!oData.mpc02_categoria){
            createToast('<?= StringHelper::convertToUtf8('Categoria não informado') ?>', 'danger', 3000);
            return false;
        }

        if(!oData.mpcpc01_qtdd){
            createToast('<?= StringHelper::convertToUtf8('Quantidade não informado') ?>', 'danger', 3000);
            return false;
        }

        if(oData.mpcpc01_qtdd <= 0){
            createToast('<?= StringHelper::convertToUtf8('Por favor, informe uma quantidade maior que 0') ?>', 'danger', 3000);
            return false;
        }

        if(!oData.mpcpc01_vlrunit){
            createToast('<?= StringHelper::convertToUtf8('Valor unitário não informado') ?>', 'danger', 3000);
            return false;
        }

        if(oData.mpcpc01_vlrunit <= 0){
            createToast('<?= StringHelper::convertToUtf8('Por favor, informe o valor unitário maior que 0') ?>', 'danger', 3000);
            return false;
        }

        if(!oData.mpcpc01_vlrtotal){
            createToast('<?= StringHelper::convertToUtf8('Valor total não informado') ?>', 'danger', 3000);
            return false;
        }

        if(!oData.mpc02_un){
            createToast('<?= StringHelper::convertToUtf8('Unidade não informado') ?>', 'danger', 3000);
            return false;
        }

        if(!oData.mpc02_depto){
            createToast('<?= StringHelper::convertToUtf8('Departamento não informado') ?>', 'danger', 3000);
            return false;
        }

        if(!oData.mpc02_catalogo){
            createToast('<?= StringHelper::convertToUtf8('Catálogo não informado') ?>', 'danger', 3000);
            return false;
        }

        if(!oData.mpc02_tproduto){
            createToast('<?= StringHelper::convertToUtf8('Tipo de produto não informado') ?>', 'danger', 3000);
            return false;
        }

        if(!oData.mpc02_subgrupo){
            createToast('<?= StringHelper::convertToUtf8('Sub grupo não informado') ?>', 'danger', 3000);
            return false;
        }

        return true;
    }

    function dataValida(dataString) {
        const data = new Date(dataString);

        return data instanceof Date && !isNaN(data);
    }

    function LimparItemPlanoContratacao(){
        closeModal('addItemModal')
        document.getElementById('mpc02_codigo').value = '';
        document.getElementById('mpc02_codmater').value = '';
        resetSelectToDefault_descpcmater();

        document.getElementById('mpcpc01_datap').value = '';
        resetSelectToDefault_mpc02categoria();

        document.getElementById('mpcpc01_qtdd').value = '';
        document.getElementById('mpcpc01_vlrunit').value = '';
        document.getElementById('mpcpc01_vlrtotal').value = '';

        resetSelectToDefault_mpc02un();
        resetSelectToDefault_mpc02depto();
        resetSelectToDefault_mpc02catalogo();
        resetSelectToDefault_mpc02tproduto();

        document.getElementById('mpc02_subgrupo').value = '';
        resetSelectToDefault_descsubgrupo();

        document.getElementById('mpcpc01_codigo').value = '';
    }

    async function editItemPlanoContratacao(row){
        const mpc01_pcplanocontratacao_codigo = row.cells[row.cells.length - 3].data
        const mpc02_pcpcitem_codigo = row.cells[row.cells.length - 2].data

        await fetchData(`<?= route('PlanoDeContratacaoItem.get'); ?>?mpc02_codigo=${mpc02_pcpcitem_codigo}&mpc01_codigo=${mpc01_pcplanocontratacao_codigo}`)
            .then(response => response.json())
            .then( data => {
                const pcitem = data.data;

                if(!pcitem){
                    createToast(data.message || 'Erro ao buscar Item', 'danger', 3000);
                    return false
                }

                document.getElementById('mpc02_codigo').value = pcitem.mpc02_codigo;
                document.getElementById('mpc02_codmater').value = pcitem.mpc02_codmater;
                setSelectValue_descpcmater(pcitem.mpc02_codmater, pcitem.pc01_descrmater);

                document.getElementById('mpcpc01_datap').value = pcitem.mpcpc01_datap;
                setSelectValue_mpc02categoria(pcitem.mpc02_categoria.toString());

                document.getElementById('mpcpc01_qtdd').value = convertToBrFormatNumber(pcitem.mpcpc01_qtdd);
                document.getElementById('mpcpc01_vlrunit').value = convertToBrFormatNumber(pcitem.mpcpc01_vlrunit);
                document.getElementById('mpcpc01_vlrtotal').value = convertToBrFormatNumber(pcitem.mpcpc01_vlrtotal);

                setSelectValue_mpc02un(pcitem.mpc02_un.toString());
                setSelectValue_mpc02depto(pcitem.mpc02_depto.toString());
                setSelectValue_mpc02catalogo(pcitem.mpc02_catalogo.toString());
                setSelectValue_mpc02tproduto(pcitem.mpc02_tproduto.toString());

                document.getElementById('mpc02_subgrupo').value = pcitem.mpc02_subgrupo;
                setSelectValue_descsubgrupo(pcitem.mpc02_subgrupo, pcitem.pc04_descrsubgrupo);

                document.getElementById('mpcpc01_codigo').value = pcitem.mpcpc01_codigo;

                document.getElementById('mpcpc01_qtdd').dispatchEvent(eventInput);
                document.getElementById('mpcpc01_vlrunit').dispatchEvent(eventInput);
                document.getElementById('mpcpc01_vlrunit').dispatchEvent(eventBlur);

                openModal('addItemModal');
            })
            .catch(error => {
                createToast('Erro ao buscar Item', 'danger', 3000);
            })
    }

    async function deleteItemPlanoContratacao(row){
        const send = row.cells[row.cells.length - 5].data
        const mpcpc01_codigo = row.cells[row.cells.length - 4].data
        const mpc01_pcplanocontratacao_codigo = row.cells[row.cells.length - 3].data
        const mpc02_pcpcitem_codigo = row.cells[row.cells.length - 2].data
        const containInput = document.getElementById('containInputTextareaJustificativaItemPlanoContratacao');

        document.getElementById('inputJustificativaRemocaoItemPlanoContratacao').value = '';

        if(send){
            containInput.style.display = 'block';
            document.getElementById('messageDeleteItem').innerHTML = `
                <p><b><?= StringHelper::convertToUtf8('O item também será removido do PNCP, deseja continuar?') ?></b></p>
                <p><?= StringHelper::convertToUtf8('Essa ação não pode ser desfeita!') ?></p>
            `;
        } else {
            document.getElementById('messageDeleteItem').innerHTML = `
                <p><b>Deseja remover o item?</b></p>
                <p><?= StringHelper::convertToUtf8('Essa ação não pode ser desfeita!') ?></p>
            `;
            containInput.style.display = 'none';
        }

        document.getElementById('removeItemPlanoContratacao').onclick = function(){
            deleteItem(send, mpc01_pcplanocontratacao_codigo, mpc02_pcpcitem_codigo, mpcpc01_codigo);
            closeModal('messageDeleteItemPlanoContratacaoModal');
        }

        openModal('messageDeleteItemPlanoContratacaoModal');
    }

    async function deleteItem(send, mpc01_pcplanocontratacao_codigo, mpc02_pcpcitem_codigo, mpcpc01_codigo){
        const justificativa = document.getElementById('inputJustificativaRemocaoItemPlanoContratacao').value;
        if(send){
            if(justificativa.length < 10){
                createToast('<?= StringHelper::convertToUtf8('A justificativa deve ter no minimo 10 caracteres') ?>', 'danger', 3000);
                return false;
            }

            if(justificativa.length > 255){
                createToast('<?= StringHelper::convertToUtf8('A justificativa deve ter no máximo 255 caracteres') ?>', 'danger', 3000);
                return false;
            }
        }

        const oParam = {
            mpc01_pcplanocontratacao_codigo,
            mpc02_pcpcitem_codigo,
            mpcpc01_codigo,
            justificativa
        }

        closeModal('messageDeleteItemPlanoContratacaoModal');
        toggleLoading(true);

        await fetchData(`<?= route('PlanoDeContratacaoItem.destroy') ?>`, 'POST', oParam)
            .then(response => response.json())
            .then(data => {
                if(data && data.success){
                    createToast('Item removido com sucesso', 'success', 3000);
                    LimparItemPlanoContratacao();
                    refreshGridListaPlanoContratacaoItens();
                    updateValoresPlano();
                    loadDadosGrafico();
                } else {
                    createToast(data.message, 'danger', 3000);
                }
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao excluir o item do plano de contratação.') ?>', 'danger', 3000);
            })
            .finally(() => {
                toggleLoading(false);
            })
    }

    function toggleLoading(show = true){
        const loadingElement = document.getElementById('loadingPublicacaoPlanoContratacao');
        if(show){
            loadingElement.style.display = 'flex';
        } else {
            loadingElement.style.display = 'none';
        }
    }

    function observerLoadItemPlanoContratacao(tr, row) {
        let send = null;
        let mpcpc01_codigo = null;

        if(row && row.cells){
            send = row.cells[row.cells.length - 5].data
            mpcpc01_codigo = row.cells[row.cells.length - 4].data
            let corLinha = colorEmptyChange;
            if(mpcpc01_codigo != null){
                corLinha = colorChangePncp;
                if(send == 1){
                    corLinha = colorSendPncp;
                }
            } else {
                tr.querySelectorAll('button').forEach(btn => btn.classList.add('disabled'));
            }

            tr.classList.add(corLinha);
        }
    }

    function changeItemPlanoContratacao(rows){
        let itens = [];

        rows.forEach(row => {
            itens.push({
                mpc02_codmater: row.cells[2],
                mpcpc01_qtdd: row.cells[5],
                mpcpc01_vlrunit: row.cells[6],
                mpcpc01_vlrtotal: row.cells[7],
                mpc02_codigo: row.cells[row.cells.length - 12],
                mpc02_categoria: row.cells[row.cells.length - 11],
                mpc02_depto: row.cells[row.cells.length - 10],
                mpc02_catalogo: row.cells[row.cells.length - 9],
                mpc02_tproduto: row.cells[row.cells.length - 8],
                mpc02_subgrupo: row.cells[row.cells.length - 7],
                mpc02_un: row.cells[row.cells.length - 6],
                mpcpc01_codigo: row.cells[row.cells.length - 4],
                mpc01_pcplanocontratacao_codigo: row.cells[row.cells.length - 3],
                mpc02_pcpcitem_codigo: row.cells[row.cells.length - 2],
                mpcpc01_is_send_pncp: row.cells[row.cells.length - 5]
            });
        });

        itensPlanoContratacaoCheck = itens;
    }

    async function loadDadosGrafico() {
        await fetchData(`<?= route('PlanoDeContratacao.getGraficos', $mpc01_codigo) ?>`)
            .then(response => response.json())
            .then(data => {
                const grafico = data.data;
                let values = [];
                let qtdes = [];
                let label = [];
                if(grafico){
                    Object.entries(grafico).forEach(([key, value]) => {
                        values.push(value.total);
                        qtdes.push(value.qtd);
                        label.push(key);
                    });
                }
                loadChartChartPlanoContratacaoItems(values, label, qtdes);
            })
            .catch(error => {
                createToast('Erro ao carregar dados do gráfico', 'danger', 3000);
            });
    }

    async function loadValoresPlano(){
        document.getElementById('valor_estimado').innerHTML = `R$ <span class="qtd-valor-loading-spinner"></span>`;
        document.getElementById('qtde_itens').innerHTML = `<span class="qtd-valor-loading-spinner"></span>`;
        await fetchData(`<?= route('PlanoDeContratacao.getValores', $mpc01_codigo) ?>`)
            .then(response => response.json())
            .then(data => {
                const valores = data.data;
                let qtde = 0;
                let vlr = 0;
                if(valores){
                    qtde = valores.qtdeitens || 0;
                    vlr = valores.vlrestimado || 0;
                }
                document.getElementById('valor_estimado').textContent = 'R$ ' + convertToBrFormatNumber(vlr);
                document.getElementById('qtde_itens').textContent = convertToBrFormatNumber(qtde);
            })
            .catch(error => {
                createToast('Erro ao carregar valores do plano de contratação', 'danger', 3000);
            });
    }

    function updateValoresPlano() {
        loadDadosGrafico();
        loadValoresPlano();
    }

    function formatLabelGraficoPlanoContratacao(tooltipItem, chartData, quantidades = []){
        const dataset = chartData.datasets[tooltipItem.datasetIndex];
        const value = dataset.data[tooltipItem.index];
        const valor = convertToBrFormatNumber(value);
        const qtd = quantidades[tooltipItem.index] || 0;
        return chartData.labels[tooltipItem.index] + ': ' + valor + ' Qtd: ' + qtd;
    }

    async function salvarItensPlanoContratacao(){
        if(typeof document.getElementById('previsao') == 'undefined' || document.getElementById('previsao').value.length <= 0){
            createToast('<?= StringHelper::convertToUtf8('Para salvar os itens é necessário informar a previsão!') ?>', 'warning', 3000);
            return false;
        }

        if(itensPlanoContratacaoCheck.length <= 0){
            createToast('<?= StringHelper::convertToUtf8('Nenhum item selecionado!') ?>', 'warning', 3000);
            return false;
        }

        if(!isValidDate(document.getElementById('previsao').value)){
            createToast('<?= StringHelper::convertToUtf8('Informe uma data válida!') ?>', 'warning', 3000);
            document.getElementById('previsao').value = '';
            return false;
        }

         const oParam = {
            itens: itensPlanoContratacaoCheck,
            mpc02_datap: document.getElementById('previsao').value,
            mpc01_codigo: mpc01_codigo
        }

        toggleLoading(true);

        await fetchData(`<?= route('PlanoDeContratacaoItem.createItens') ?>`, 'POST', oParam)
            .then(response => response.json())
            .then(data => {
                if(data && data.success){
                    createToast('Item(s) salvo(s) com sucesso!', 'success', 3000);
                    updateValoresPlano();
                    refreshGridListaPlanoContratacaoItens();
                    updateValoresPlano();
                    loadDadosGrafico();
                } else {
                    createToast(data.message, 'danger', 3000);
                }
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao salvar o(s) item(s).') ?>', 'danger', 3000);
            })
            .finally(() => {
                toggleLoading(false);
            })
    }

    async function retificarItensPlanoContratacao(){
        document.getElementById('retificacaoItemPlanoContratacao').onclick = function(){
            retificarItens(itensPlanoContratacaoCheck);
        }

        document.getElementById('inputJustificativaRetificacaoItemPlanoContratacao').value= '';
        openModal('messageRetificacaoItemPlanoContratacaoModal');
    }

    async function retificarItens(itens){
        const justificativa = document.getElementById('inputJustificativaRetificacaoItemPlanoContratacao').value;
        if(justificativa.length < 10){
            createToast('<?= StringHelper::convertToUtf8('A justificativa deve ter no minimo 10 caracteres') ?>', 'danger', 3000);
            return false;
        }

        if(justificativa.length > 255){
            createToast('<?= StringHelper::convertToUtf8('A justificativa deve ter no máximo 255 caracteres') ?>', 'danger', 3000);
            return false;
        }

        closeModal('messageRetificacaoItemPlanoContratacaoModal');
         const oParam = {
            itens: itens,
            justificativa: justificativa,
            mpc01_codigo: mpc01_codigo
        }

        toggleLoading(true);

        await fetchData(`<?= route('PlanoDeContratacaoItem.updateItens') ?>`, 'POST', oParam)
            .then(response => response.json())
            .then(data => {
                if(data && data.success){
                    createToast('Item(s) retificado(s) com sucesso!', 'success', 3000);
                    updateValoresPlano();
                    refreshGridListaPlanoContratacaoItens();
                    updateValoresPlano();
                    loadDadosGrafico();
                } else {
                    createToast(data.message, 'danger', 3000);
                }
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao retificar o(s) item(s).') ?>', 'danger', 3000);
            })
            .finally(() => {
                toggleLoading(false);
            })
    }

    async function removerItensPlanoContratacao(){
        const containInput = document.getElementById('containInputTextareaJustificativaItemPlanoContratacao');

        document.getElementById('inputJustificativaRemocaoItemPlanoContratacao').value = '';

        let bIsSendPcnp = itensPlanoContratacaoCheck.some(function(item){
            const { mpcpc01_is_send_pncp } = item
            return mpcpc01_is_send_pncp == 1;
        });

        if(bIsSendPcnp){
            containInput.style.display = 'block';
            document.getElementById('messageDeleteItem').innerHTML = `
                <p><b><?= StringHelper::convertToUtf8('O(s) item(s) também será(ão) removido(s) do PNCP, deseja continuar?') ?></b></p>
                <p><?= StringHelper::convertToUtf8('Essa ação não pode ser desfeita!') ?></p>
            `;
        } else {
            document.getElementById('messageDeleteItem').innerHTML = `
                <p><b>Deseja remover o(s) item(s)?</b></p>
                <p><?= StringHelper::convertToUtf8('Essa ação não pode ser desfeita!') ?></p>
            `;
            containInput.style.display = 'none';
        }

        document.getElementById('removeItemPlanoContratacao').onclick = function(){
            deleteItems(bIsSendPcnp, itensPlanoContratacaoCheck);
        }

        openModal('messageDeleteItemPlanoContratacaoModal');
    }

    async function deleteItems(send, itens){
        const justificativa = document.getElementById('inputJustificativaRemocaoItemPlanoContratacao').value;
        if(send){
            if(justificativa.length < 10){
                createToast('<?= StringHelper::convertToUtf8('A justificativa deve ter no minimo 10 caracteres') ?>', 'danger', 3000);
                return false;
            }

            if(justificativa.length > 255){
                createToast('<?= StringHelper::convertToUtf8('A justificativa deve ter no máximo 255 caracteres') ?>', 'danger', 3000);
                return false;
            }
        }

        const oParam = {
            mpc01_codigo,
            itens,
            justificativa
        }

        closeModal('messageDeleteItemPlanoContratacaoModal');
        toggleLoading(true);

         await fetchData(`<?= route('PlanoDeContratacaoItem.deleteItens') ?>`, 'POST', oParam)
            .then(response => response.json())
            .then(data => {
                if(data && data.success){
                    createToast('Item(s) removido(s) com sucesso', 'success', 3000);
                    LimparItemPlanoContratacao();
                    refreshGridListaPlanoContratacaoItens();
                    updateValoresPlano();
                    loadDadosGrafico();
                } else {
                    createToast(data.message, 'danger', 3000);
                }
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao excluir o(s) item(s) do plano de contratação.') ?>', 'danger', 3000);
            })
            .finally(() => {
                toggleLoading(false);
            })
    }

    async function downloadItensPlanoContratacao(){
        toggleLoading(true);

        await fetchData(`<?= route('PlanoDeContratacao.downloadItens', $mpc01_codigo) ?>`)
            .then(response => response.json())
            .then(data => {
                if(data.data.arquivo && data.data.arquivo.length > 0){
                    const csvContent = data.data.arquivo;
                    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                    const url = URL.createObjectURL(blob);

                    const link = document.createElement("a");
                    link.href = url;
                    link.download = data.data.name;
                    link.style.visibility = "hidden";
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    URL.revokeObjectURL(url);

                    createToast('<?= StringHelper::convertToUtf8('Download realizado com sucesso!') ?>', 'success', 3000);
                    return false;
                }

                createToast('<?= StringHelper::convertToUtf8('Ops, ocorreu um erro ao realizar o download por favor tente novamente!') ?>', 'danger', 3000);
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao baixar o arquivo de itens do plano de contratação.') ?>', 'danger', 3000);
            })
            .finally(() => {
                toggleLoading(false);
            })
    }

    function isValidDate(dateString) {
        if (!dateString) {
            return false;
        }

        const regex = /^\d{4}-\d{2}-\d{2}$/;
        if (!regex.test(dateString)) {
            return false;
        }

        const date = new Date(dateString);

        if (date.toString() === 'Invalid Date') {
            return false;
        }

        const [year, month, day] = dateString.split('-');
        if (date.getUTCFullYear() !== parseInt(year) ||
            date.getUTCMonth() + 1 !== parseInt(month) ||
            date.getUTCDate() !== parseInt(day)) {
            return false;
        }

        if (year < 1900 || year > 2099) {
            return false;
        }

        return true;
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

    function novoItemPlanoContratacao(){
        openModal('addItemModal');
    }

    limparFiltroItensPlanoContratacao()
    LimparItemPlanoContratacao()
    updateValoresPlano();

</script>

</html>
