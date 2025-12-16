<?php
    use App\Support\String\StringHelper;
    require_once("libs/renderComponents/index.php");
    
    session_start();

    $uri = $_SERVER['REDIRECT_URL'];
    $path = parse_url($uri, PHP_URL_PATH);
    $segments = explode('/', trim($path, '/'));

    $index = array_search('w', $segments);
    if ($index !== false && isset($segments[$index + 1])) {
        $numero = $segments[$index + 1];
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <title>E-Cidade Contass - Fase de Lances</title>
    <meta charset="ISO-8859-1">
    <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <link rel="stylesheet" href="<?= url()->to('/') ?>/public/assets/css/lic_termosavencer001.css">
</head>

<body>
    <?php $component->render('toast/default') ?>
    <?php $component->render('icons') ?>

    <?php $component->render('modais/simpleModal/startModal', [
        'id' => 'avisodeacoestabela',
        'size' => 'sm',
    ], true); ?>

    <div class="row">
        <div class="col-12" style="display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 15px; color: gray;">

            <div>
                <i class="icon cursor-arrow-rays"></i>
                <?= StringHelper::convertToUtf8('Quando este ícone estiver presente, a tabela permitirá a execução de ações ao clicar em suas linhas.') ?>
            </div>

            <div>
                <i class="icon cursor-arrow-ripple"></i>
                <?= StringHelper::convertToUtf8('Quando este ícone estiver presente, a tabela permitirá a execução de ações ao dar um duplo clique em suas linhas.') ?>
            </div>

            <div style="display: flex;">
                <?php $component->render('buttons/solid', [
                    'id' => 'avisodeacoestabela',
                    'designButton' => 'success',
                    'onclick' => "closeModal('avisodeacoestabela')",
                    'message' => '<i class="icon checks"></i> ' . StringHelper::convertToUtf8('Confirmar')
                ]); ?>
            </div>
        </div>
    </div>

    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="divider-row">
                    <span class="divider-label">Dados do Processo</span>
                </div>
            </div>

            <input id="tipojulg" type="hidden">

            <div id="containAnchorCgm" class="col xs-12 sm-12 md-4 lg-4 xl-2">
                <?php $component->render('inputs/text/anchorWithSearch', [
                    'id'                  => 'numcgm',
                    'idModal'             => 'cgmModal',
                    'idGrid'              => 'cgmLicResp',
                    'placeholder'         => 'Selecione o CGM',
                    'label'               => StringHelper::convertToUtf8('Código:'),
                    'size'                => 'md',
                    'inputChangeFunction' => 'cgmSearchByNumber',
                    'delay'               => 400
                ]) ?>
            </div>
            <?php $component->render('modais/simpleModal/startModal', [
                'id' => 'cgmModal',
                'size' => 'full'
            ], true); ?>
                <div style="margin-top: 40px;"></div>
                <?php $component->render('tables/gridJs/serverSideGrid', [
                    'id' => 'cgmLicResp',
                    'columns' => $columns,
                    'apiUrl' => route('termos-a-vencer.getCgm'),
                    'perPage' => 10,
                    'search' => true,
                    'sort' => true,
                    'fixedHeader' => true,
                    'rowDoubleClick' => true,
                    'rowDoubleClickFunction' => 'cgmDoubleClick',
                ]) ?>
            <?php $component->render('modais/simpleModal/endModal', [], true); ?>
                
            <div class="col xs-12 sm-12 md-8 lg-8 xl-10">
                <?php $component->render('inputs/selects/choices/ajax', [
                    'id'               => 'nomecgm',
                    'name'             => 'nomecgm',
                    'label'            => 'Nome:',
                    'startIndex'       => 1,
                    'size'             => 'md',
                    'placeholder'      => 'Digite o nome do cgm',
                    'routeAjax'        => route('termos-a-vencer.getCgms'),
                    'onChangeFunction' => 'changeCgm'
                ]) ?>
            </div>

            <div class="col xs-12 sm-12 md-4 lg-4 xl-4">
                <?php $component->render('inputs/date/simple', [
                    'id'          => 'datainicial',
                    'placeholder' => StringHelper::convertToUtf8('Preenchimento da data de inicio'),
                    'label'       => StringHelper::convertToUtf8('Data de início:'),
                    'size'        => 'md',
                    'inputClass'  => 'datepicker-input',
                ]) ?>
            </div>
            
            <div class="col xs-12 sm-12 md-4 lg-4 xl-4">
                <?php $component->render('inputs/date/simple', [
                    'id'          => 'datafim',
                    'placeholder' => StringHelper::convertToUtf8('Preenchimento da data de fim'),
                    'label'       => StringHelper::convertToUtf8('Data de fim:'),
                    'size'        => 'md',
                    'inputClass'  => 'datepicker-input',
                ]) ?>
            </div>

            <div class="col xs-12 sm-12 md-4 lg-4 xl-4">
                <?php $component->render('inputs/selects/choices/simple', [
                    'id' => 'ordem',
                    'name' => 'ordem',
                    'label' => 'Selecione a ordem:',
                    'selected' => 3,
                    'options' => [
                        '1' => StringHelper::convertToUtf8('Data de Vigência'),
                        '2' => StringHelper::convertToUtf8('Fornecedor'),
                        '3' => StringHelper::convertToUtf8('Nº Termo')
                    ],
                    'size' => 'md'
                ]) ?>
            </div>
        </div>

        <?php $component->render('modais/simpleModal/startModal', [
            'id' => 'customModal',
            'size' => 'sm'
        ], true); ?>
            <div style="margin-top: 50px; border: 1px solid gray; border-radius: 3px; padding: 10px;">
                <span style="position: relative; top: -20px; background-color: #fefefe;">
                    <?= StringHelper::convertToUtf8('Gerar Relatório de Termos a vencer em:') ?>
                </span>

                <?php $component->render('inputs/radios/bordered', [
                    'label' => 'PDF', 
                    'id' => 'pdf', 
                    'value' => 'pdf', 
                    'name' => 'relatorio'
                ]) ?>

                <?php $component->render('inputs/radios/bordered', [
                    'label' => 'Excel', 
                    'id' => 'excel', 
                    'value' => 'excel',  
                    'name' => 'relatorio'
                ]) ?>
            </div>

            <div style="display: flex; justify-content: center; margin-top: 10px;">
                <?php $component->render('buttons/solid', [
                    'designButton' => 'success',
                    'message' => StringHelper::convertToUtf8('Confirmar'),
                    'onclick' => "exportarRelatorio()"
                ]); ?>
            </div>
        <?php $component->render('modais/simpleModal/endModal', [], true); ?>

        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'issueReportBtn',
                'designButton' => 'success',
                'message' => StringHelper::convertToUtf8('Emitir relatório'),
                'disabled' => true,
                'onclick' => "openModal('customModal')"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'cleanInputBtn',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Limpar Campos'),
                'onclick' => "limparDadosResponsabel()"
            ]); ?>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (!empty($redirect)): ?>
                licitacoesItensRedirect(<?= $redirect ?>);
            <?php endif; ?>

            <?php if (!empty($param->l13_avisodeacoestabela) && $param->l13_avisodeacoestabela): ?>
                if (!sessionStorage.getItem("avisodeacoestabela")) {
                    openModal('avisodeacoestabela', false);
                }

                document.getElementById("avisodeacoestabela").addEventListener("click", function() {
                    sessionStorage.setItem("avisodeacoestabela", "true");
                    closeModal('avisodeacoestabela');
                });
            <?php endif; ?>
        });

        const routeBase = '<?= url()->to('/') ?>';
        const routeDatagridGetCgmSearchByNumber = '<?= route('cgm.find') ?>';
        const routeExportarRelatorio = '<?= url()->to('/') ?>/w/<?= $numero ?>';
        const instit = '<?= $_SESSION["DB_instit"] ?>';
    </script>

    <script type="module" src="<?= url()->to('/') ?>/scripts/classes/termosAVencer/relatorios.js"></script>
</body>

</html>