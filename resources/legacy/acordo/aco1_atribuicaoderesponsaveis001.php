<?php
    use App\Support\String\StringHelper;
    require_once("libs/renderComponents/index.php");
    session_start();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <title>E-Cidade Contass - Fase de Lances</title>
    <meta charset="ISO-8859-1">
    <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <link rel="stylesheet" href="<?= url()->to('/') ?>/public/assets/css/aco1_atribuicaoderesponsaveis001.css">
</head>

<body>
    <?php $component->render('toast/default') ?>
    <?php $component->render('icons') ?>

    <div class="container">
        <div class="row">

            <div class="col-12">
                <div class="divider-row">
                    <span class="divider-label">
                        Dados do Acordo
                    </span>
                </div>
            </div>

            <input id="tipojulg" type="hidden">

            <div id="containAnchorCgm" class="col xs-12 sm-12 md-6 lg-6 xl-2">
                <?php $component->render('inputs/text/anchorWithSearch', [
                    'id'                  => 'ac16_sequencial',
                    'idModal'             => 'acordoModal',
                    'idGrid'              => 'acordo7896768',
                    'placeholder'         => 'Selecione acordo',
                    'label'               => StringHelper::convertToUtf8('Cód. Acordo:'),
                    'size'                => 'md',
                    'inputChangeFunction' => 'getContract',
                    'required'            => true,
                    'delay'               => 400
                ]) ?>
            </div>
            
            <input type="hidden" id="ac16_sequencial_hidden">

            <?php $component->render('modais/simpleModal/startModal', [
                'id'    => 'acordoModal',
                'size'  => 'full'
            ], true); ?>
                <div style="margin-top: 40px;"></div>
                <?php $component->render('tables/gridJs/serverSideGrid', [
                    'id'                        => 'acordo7896768',
                    'columns'                   => $columns,
                    'apiUrl'                    => route('atribuicaoDeResponsaveis.getDatagridContracts'),
                    'perPage'                   => 10,
                    'search'                    => true,
                    'sort'                      => true,
                    'fixedHeader'               => true,
                    'rowDoubleClick'            => true,
                    'rowDoubleClickFunction'    => 'contractDatagridDoubleClick',
                ]) ?>
            <?php $component->render('modais/simpleModal/endModal', [], true); ?>

            <div class="col xs-12 sm-12 md-6 lg-6 xl-1">
                <?php $component->render('inputs/selects/choices/ajax', [
                    'id'                => 'ac16numero',
                    'name'              => 'ac16_numero',
                    'label'             => StringHelper::convertToUtf8('Nº Acordo:'),
                    'size'              => 'md',
                    'placeholder'       => 'Nº Acordo',
                    'routeAjax'         => route('atribuicaoDeResponsaveis.getContracts'),
                    'required'          => true,
                    'onChangeFunction'  => 'getContract'
                ]) ?>
            </div>

            <div class="col xs-12 sm-12 md-12 lg-12 xl-6">
                <?php $component->render('inputs/text/simple', [
                    'id'            => 'z01_nome',
                    'placeholder'   => StringHelper::convertToUtf8('Preenchimento do fornecedor'),
                    'label'         => StringHelper::convertToUtf8('Preenchimento do fornecedor:'),
                    'size'          => 'md',
                    'required'      => true,
                    'disabled'      => true,
                ]) ?>
            </div>

            <div class="col xs-12 sm-12 md-6 lg-6 xl-2">
                <?php $component->render('inputs/text/simple', [
                    'id'            => 'ac16_valor',
                    'placeholder'   => StringHelper::convertToUtf8('Valor'),
                    'label'         => StringHelper::convertToUtf8('Valor:'),
                    'size'          => 'md',
                    'required'      => true,
                    'disabled'      => true,
                ]) ?>
            </div>

            <div class="col xs-12 sm-12 md-6 lg-6 xl-1">
                <?php $component->render('inputs/text/simple', [
                    'id'            => 'ac16_dataassinatura',
                    'placeholder'   => StringHelper::convertToUtf8('Data'),
                    'label'         => StringHelper::convertToUtf8('Data:'),
                    'size'          => 'md',
                    'required'      => true,
                    'disabled'      => true,
                ]) ?>
            </div>

            <div class="col-12">
                <?php $component->render('inputs/textarea/simple', [
                    'id'            => 'ac16_objeto',
                    'placeholder'   => 'Objeto do acordo',
                    'label'         => 'Objeto:',
                    'size'          => 'md',
                    'required'      => true,
                    'disabled'      => true,
                ]) ?>
            </div>
        </div>

        <div id="" class="row">
            <div class="col-12">
                <div class="divider-row">
                    <span class="divider-label">
                        Dados do CGM
                    </span>
                </div>
            </div>

            <div id="containAnchorCgm" class="col xs-12 sm-12 md-6 lg-4 xl-2">
                <?php $component->render('inputs/text/anchorWithSearch', [
                    'id'                    => 'z01_numcgm',
                    'idModal'               => 'cgmModal',
                    'idGrid'                => 'cgmsidegrid',
                    'placeholder'           => 'Selecione o CGM',
                    'label'                 => StringHelper::convertToUtf8('Código:'),
                    'size'                  => 'md',
                    'inputChangeFunction'   => 'getCgm',
                    'required'              => true,
                    'delay'                 => 2500
                ]) ?>
            </div>

            <input type="hidden" id="ar101_codigo_hidden">
            <input type="hidden" id="z01_numcgm_hidden">
            <input type="hidden" id="cgm_method" value="0">
            
            <?php $component->render('modais/simpleModal/startModal', [
                'id'    => 'cgmModal',
                'size'  => 'full'
            ], true); ?>
                <div style="margin-top: 40px;"></div>
                <?php $component->render('tables/gridJs/serverSideGrid', [
                    'id'                        => 'cgmsidegrid',
                    'columns'                   => $columnsCgms,
                    'apiUrl'                    => route('atribuicaoDeResponsaveis.getDatagridCgms'),
                    'perPage'                   => 10,
                    'search'                    => true,
                    'sort'                      => true,
                    'fixedHeader'               => true,
                    'rowDoubleClick'            => true,
                    'rowDoubleClickFunction'    => 'cgmDatagridDoubleClick',
                ]) ?>
            <?php $component->render('modais/simpleModal/endModal', [], true); ?>
                
            <div class="col xs-12 sm-12 md-6 lg-4 xl-6">
                <?php $component->render('inputs/selects/choices/ajax', [
                    'id'               => 'z01nome',
                    'name'             => 'z01_nome',
                    'label'            => 'Nome:',
                    'size'             => 'md',
                    'placeholder'      => 'Digite o nome do cgm',
                    'routeAjax'        => route('atribuicaoDeResponsaveis.getCgms'),
                    'required'         => true,
                    'onChangeFunction' => 'getCgm'
                ]) ?>
            </div>
            
            <div class="col xs-12 sm-12 md-12 lg-4 xl-4">
                <?php $component->render('inputs/selects/choices/simple', [
                    'id'        => 'ar101tipo',
                    'name'      => 'ar101_tipo',
                    'label'     => StringHelper::convertToUtf8('Tipo de Atribuição:'),
                    'options' => [
                        '1' => StringHelper::convertToUtf8('Fiscal do Contrato'),
                        '2' => StringHelper::convertToUtf8('Outros'),
                    ],
                    'required'  => true,
                    'size'      => 'md'
                ]) ?>
            </div>

            <div class="col xs-12 sm-12 md-12 lg-6 xl-6">
                <?php $component->render('inputs/text/simple', [
                    'id'            => 'z01_email',
                    'placeholder'   => StringHelper::convertToUtf8('Preenchimento do e-mail'),
                    'label'         => StringHelper::convertToUtf8('E-mail:'),
                    'required'      => true,
                    'size'          => 'md'
                ]) ?>
            </div>

            <div class="col xs-12 sm-12 md-6 lg-3 xl-3">
                <?php $component->render('inputs/date/simple', [
                    'id'            => 'ar101_datainicial',
                    'placeholder'   => StringHelper::convertToUtf8('Preenchimento da data de inicio'),
                    'label'         => StringHelper::convertToUtf8('Data de incio:'),
                    'size'          => 'md',
                    'required'      => true,
                    'inputClass'    => 'datepicker-input',
                ]) ?>
            </div>
            
            <div class="col xs-12 sm-12 md-6 lg-3 xl-3">
                <?php $component->render('inputs/date/simple', [
                    'id'            => 'ar101_datafinal',
                    'placeholder'   => StringHelper::convertToUtf8('Preenchimento da data de fim'),
                    'label'         => StringHelper::convertToUtf8('Data de fim:'),
                    'size'          => 'md',
                    'required'      => true,
                    'inputClass'    => 'datepicker-input',
                ]) ?>
            </div>

            <div class="col-12">
                <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
                    <?php $component->render('buttons/solid', [
                        'id'            => 'saveResponsavelAcordoBtn',
                        'designButton'  => 'success',
                        'message'       => StringHelper::convertToUtf8('Salvar dados do CGM'),
                        'disabled'      => true, 
                        'onclick'       => 'saveResponsavelAcordo()'
                    ]); ?>

                    <?php $component->render('buttons/solid', [
                        'id'            => 'clearResponsavelAcordoBtn',
                        'designButton'  => 'danger',
                        'message'       => StringHelper::convertToUtf8('Limpar dados do CGM'),
                        'onclick'       => 'clearResponsavelAcordo()'
                    ]); ?>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="divider-row">
                    <span class="divider-label">
                        <?= StringHelper::convertToUtf8('Responsáveis pelos acordos') ?>
                    </span>
                </div>
            </div>
        </div>

        <?php $component->render('tables/gridJs/serverSideGridTmp', [
            'id'                            => 'licitacoes0789676811132',
            'emptyTableFirstLoadMessage'    => 'Selecione um acordo.',
            'search'                        => true,
            'sort'                          => true,
            'fixedHeader'                   => true,
            'perPage'                       => 99999,
            'editFunction'                  => 'editResponsavelAcordo',
            'deleteFunction'                => 'deleteResponsavelAcordo'
        ]); ?>
    </div>

    <script>
        const routeBase                    = '<?= url()->to('/') ?>';
        const instit                       = '<?= $_SESSION["DB_instit"] ?>';
        const routeGetContract             = '<?= route('atribuicaoDeResponsaveis.getContract') ?>';
        const routeGetCgm                  = '<?= route('atribuicaoDeResponsaveis.getCgm') ?>';
        const routeGetDatagridResponsaveis = '<?= route('atribuicaoDeResponsaveis.getDatagridResponsaveis') ?>';
        const routeStoreResponsavel        = '<?= route('atribuicaoDeResponsaveis.store') ?>';
        const routeEditResponsavel         = '<?= route('atribuicaoDeResponsaveis.edit', ['codigoResponsavel' => ':codigoResponsavel']) ?>';
        const routeUpdateResponsavel       = '<?= route('atribuicaoDeResponsaveis.update', ['codigoResponsavel' => ':codigoResponsavel']) ?>';
        const routeDeleteResponsavel       = '<?= route('atribuicaoDeResponsaveis.destroy', ['codigoResponsavel' => ':codigoResponsavel']) ?>';
    </script>

    <script type="module" src="<?= url()->to('/') ?>/scripts/classes/atribuicaoDeResponsaveis/atribuicaoDeResponsaveis.js"></script>
</body>

</html>