<?php
    use App\Support\String\StringHelper;
    require_once("libs/renderComponents/index.php");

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
    <link rel="stylesheet" href="<?= url()->to('/') ?>/public/assets/css/lic_fasedelance.css">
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

            <div class="col xs-12 sm-12 md-6 lg-4 xl-2">
                <?php $component->render('inputs/text/anchor', [
                    'id' => 'codigo',
                    'idModal' => 'customModal',
                    'idGrid' => 'licitacoes07896768',
                    'placeholder' => 'Selecione processo',
                    'label' => StringHelper::convertToUtf8('Código:'),
                    'size' => 'md',
                    'disabled' => true,
                ]) ?>
            </div>

            <?php $component->render('modais/simpleModal/startModal', [
                'id' => 'customModal',
                'size' => 'full'
            ], true); ?>
                <div style="margin-top: 40px;"></div>
                <?php $component->render('tables/gridJs/serverSideLegacy', [
                    'id' => 'licitacoes07896768',
                    'columns' => $columns,
                    'apiUrl' => route('relatorios.getLiclicita'),
                    'perPage' => 10,
                    'search' => true,
                    'sort' => true,
                    'fixedHeader' => true,
                    'rowDoubleClick' => true,
                    'rowDoubleClickFunction' => 'licitacoesDoubleClick',
                    'loadFunction' => 'objetoDescFunction',
                ]); ?>
            <?php $component->render('modais/simpleModal/endModal', [], true); ?>

            <div class="col xs-12 sm-12 md-6 lg-4 xl-4">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'modalidade',
                    'placeholder' => 'Preenchimento da modalidade',
                    'label' => 'Modalidade:',
                    'size' => 'md',
                    'disabled' => true,
                ]) ?>
            </div>

            <div class="col xs-12 sm-12 md-6 lg-4 xl-2">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'numero',
                    'placeholder' => StringHelper::convertToUtf8('Preenchimento do número'),
                    'label' => StringHelper::convertToUtf8('Número:'),
                    'size' => 'md',
                    'disabled' => true,
                ]) ?>
            </div>

            <div class="col xs-12 sm-12 md-6 lg-6 xl-2">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'data',
                    'placeholder' => StringHelper::convertToUtf8('Preenchimento da data de apuração'),
                    'label' => StringHelper::convertToUtf8('Data da apuração:'),
                    'size' => 'md',
                    'disabled' => true,
                ]) ?>
            </div>

            <div class="col xs-12 sm-12 md-6 lg-6 xl-2">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'hora',
                    'placeholder' => StringHelper::convertToUtf8('Hora da apuração'),
                    'label' => StringHelper::convertToUtf8('Hora da apuração:'),
                    'size' => 'md',
                    'disabled' => true,
                ]) ?>
            </div>

            <div class="col-12">
                <?php $component->render('inputs/textarea/simple', [
                    'id' => 'objeto',
                    'placeholder' => 'Objeto do processo',
                    'label' => 'Objeto:',
                    'name' => 'objeto',
                    'size' => 'md',
                    'disabled' => true,
                ]) ?>
            </div>
        </div>

        <div style="display: flex; justify-content: center;">
            <div style="width: 30%;">
                <?php $component->render('inputs/selects/choices/simple', [
                    'id' => 'tiporelatorio',
                    'name' => 'tiporelatorio',
                    'label' => 'Selecione o tipo:',
                    'options' => [
                        '1' => StringHelper::convertToUtf8('Mapa de apuração de vencedores'),
                        '2' => StringHelper::convertToUtf8('Mapa de apuração dos lances')
                    ],
                    'size' => 'md'
                ]) ?>
            </div>
        </div>

        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'issueReportBtn',
                'designButton' => 'success',
                'message' => StringHelper::convertToUtf8('Emitir relatório'),
                'disabled' => true,
                'onclick' => "exportarRelatorio()"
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
        const routeDatagridGetLiclicita = '<?= route('relatorios.getLiclicita') ?>';
        const routeExportarRelatorio = '<?= url()->to('/') ?>/w/<?= $numero ?>';
    </script>

    <script type="module" src="<?= url()->to('/') ?>/scripts/classes/faseDeLances/relatorios.js"></script>
</body>

</html>