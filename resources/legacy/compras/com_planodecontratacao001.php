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
    <link rel="stylesheet" href="<?= $basePath ?>/public/assets/css/lic_fasedelance.css">
    <script>
        const BASE_URL = "<?= $basePath ?>";
    </script>
    <script type="text/javascript" src="<?= $basePath ?>/public/assets/js/scripts.js"></script>
</head>

<style>
    .custom-textarea-class{
        width: 100%;
    }
</style>

<body>
    <?php $component->render('toast/default') ?>
    <?php $component->render('icons') ?>

    <div class="container" style="position: relative;">
        <div class="row">
            <div class="col-12">
                <div class="divider-row">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Dados do Plano de Contratação') ?></span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'mpc01_codigo',
                    'placeholder' => '',
                    'name' => 'mpc01_codigo',
                    'label' => StringHelper::convertToUtf8('Código:'),
                    'disabled' => true,
                ]) ?>
            </div>
            <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/selects/choices/simple', [
                        'id' => 'mpc01_ano',
                        'name' => 'mpc01_ano',
                        'label' => 'Ano:',
                        'startIndex' => 1,
                        'size' => 'md',
                        'options' => $anos,
                        // 'selected' => $anoAtual
                    ]);
                ?>
            </div>
            <div class="col xs-12 sm-12 md-6 lg-6 xl-6">
                <?php $component->render('inputs/selects/choices/simple', [
                        'id' => 'mpc01_uncompradora',
                        'name' => 'mpc01_uncompradora',
                        'label' => 'Unidade Compradora:',
                        'startIndex' => 1,
                        'size' => 'md',
                        'options' => $unidadeCompradoras,
                        // 'selected' => $instit
                    ]);
                ?>
            </div>
            <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/date/simple', [
                    'id'          => 'mpc01_data',
                    'name'        => 'mpc01_data',
                    'placeholder' => StringHelper::convertToUtf8('Preenchimento da data de publicação'),
                    'label'       => StringHelper::convertToUtf8('Publicação:'),
                    'size'        => 'md',
                    'inputClass'  => 'datepicker-input',
                    'readonly'    => true
                ]) ?>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'salvarDadosPlanoContratacao',
                'designButton' => 'success',
                'message' => 'Salvar',
                'onclick' => "salvarDadosPlanoContratacao()",
                'size' => 'sm'
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'limparDadosPlanoContratacao',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Limpar'),
                'onclick' => "limparDadosPlanoContratacao()",
                'size' => 'sm',
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'publicarDadosPlanoContratacao',
                'designButton' => 'primary',
                'message' => StringHelper::convertToUtf8('Publicar'),
                'onclick' => "publicarDadosPlanoContratacao()",
                'size' => 'sm',
                'disabled' => true
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'excluirDadosPlanoContratacao',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Excluir Publicação'),
                'onclick' => "excluirDadosPlanoContratacao()",
                'size' => 'sm',
                'disabled' => true
            ]); ?>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="divider-row" style="margin-bottom: 10px;">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Plano de Contratação') ?></span>
                </div>
            </div>
        </div>

        <?php $component->render('tables/gridJs/serverSideGrid', [
            'id'                         => 'ListaPlanoContratacao',
            'emptyTableFirstLoadMessage' => 'Ops, nenhum plano de contratação encontrado.',
            'columns'                    => $columns,
            'apiUrl'                     => route('datagrid.getPlanoContratacao'),
            'perPage'                    => 15,
            'search'                     => true,
            'sort'                       => true,
            'fixedHeader'                => true,
            'rowDoubleClick'             => true,
            'rowDoubleClickFunction'     => 'editPlanoContratacao',
            'editFunction'               => 'openModalItens',
            'deleteFunction'             => 'deletePlanoContratacao',
        ]); ?>

    </div>

    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Plano de Contratação'),
        'id' => 'dialogPlanoContratacao',
        'size' => 'sm'
    ], true); ?>
        <div class="row">
            <div class="col-12" style="text-align: center;">
                <i class="icon exclamation-triangle warning" style="margin: 0px; width: 60px; height: 60px;"></i>
            </div>
            <div id="contentDialogPlanoContratacao" class="col-12"></div>
        </div>
        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'aceiteDialogPlanoContratacaoModal',
                'designButton' => 'success',
                'message' => 'Sim, continuar!',
                'onclick' => ""
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'cancelarDialogPlanoContratacaoModal',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Cancelar'),
                'onclick' => "closeModal(`dialogPlanoContratacao`)"
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Justificativa Para Remoção da Publicação'),
        'id' => 'justificativaReprovacaoPlanoContratacao',
        'size' => 'md'
    ], true); ?>
        <input type="hidden" name="mpc01_codigo_publicacao" id="mpc01_codigo_publicacao">
        <div class="row">
            <div class="col-12">
                <?php $component->render('inputs/textarea/simple', [
                    'id' => 'inputJustificativaRemocaoPlanoContratacao',
                    'placeholder' => StringHelper::convertToUtf8('Informe a justificativa'),
                    'label' => '',
                    'name' => 'inputJustificativaRemocaoPlanoContratacao',
                    'inputClass' => 'custom-textarea-class',
                    'value' => '',
                ]) ?>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'salvarJustificativaPlanoContratacaoModal',
                'designButton' => 'success',
                'message' => 'Enviar Justificativa',
                'onclick' => "salvarJustificativaPlanoContratacao()"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'cancelarJustificativaPlanoContratacaoModal',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Cancelar'),
                'onclick' => "closeModal(`justificativaReprovacaoPlanoContratacao`)"
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

    <?= $component->render('loading', ['id' => 'loadingPublicacaoPlanoContratacao', 'show' => false ]); ?>
    <?= $component->render('tooltip/default', ['id' => 'tooltipDescricao']) ?>
</body>

<script>
    const anoDefault = '<?= $anoAtual ?>';
    const institDefault = '<?= $instit ?>';

    async function editPlanoContratacao(row){
        const mpc01_codigo = row.cells[0].data;

        await fetchData(`<?= route('PlanoDeContratacao.get') ?>?mpc01_codigo=${mpc01_codigo}`)
            .then(response => response.json())
            .then(data => {
                if(data.success){
                    document.getElementById('mpc01_codigo').value = data.data.mpc01_codigo ?? '';
                    setSelectValue_mpc01ano(data.data.mpc01_ano.toString() ?? '');
                    setSelectValue_mpc01uncompradora(data.data.mpc01_uncompradora.toString() ?? '');
                    document.getElementById('mpc01_data').value = data.data.mpc01_data ?? '';

                    const publicarButton = document.getElementById('publicarDadosPlanoContratacao');
                    const excluirButton = document.getElementById('excluirDadosPlanoContratacao');
                    const salvarButton = document.getElementById('salvarDadosPlanoContratacao');

                    if(data.data.mpc01_is_send_pncp == 1){
                        publicarButton.disabled = true;
                        publicarButton.classList.add('disabled');

                        excluirButton.disabled = false;
                        excluirButton.classList.remove('disabled');
                    } else {
                        publicarButton.disabled = false;
                        publicarButton.classList.remove('disabled');

                        excluirButton.disabled = true;
                        excluirButton.classList.add('disabled');
                    }

                    salvarButton.disabled = true;
                    salvarButton.classList.add('disabled');

                    toggleSelectDisabled_mpc01ano(true);
                    toggleSelectDisabled_mpc01uncompradora(true);

                } else {
                    createToast(data.message, 'danger', 3000);
                }
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao buscar plano de contratação.') ?>', 'danger', 3000);
            });

    }

    async function salvarDadosPlanoContratacao(){
        if(!validateSave()){
            return false;
        }

        let oParam = {
            mpc01_ano: getSelectValues_mpc01ano(),
            mpc01_uncompradora: getSelectValues_mpc01uncompradora()
        };

        await fetchData(`<?= route('PlanoDeContratacao.store') ?>`, 'POST', oParam)
            .then(response => response.json())
            .then(data => {
                if(data.success){
                    createToast('<?= StringHelper::convertToUtf8('Plano de contratação criado com sucesso.') ?>', 'success', 3000);
                    refreshGridListaPlanoContratacao();
                    limparDadosPlanoContratacao();
                } else {
                    createToast(data.message, 'danger', 3000);
                }
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao criar plano de contratação.') ?>', 'danger', 3000);
            });

    }

    function deletePlanoContratacao(row){
        const mpc01_codigo = row.cells[0].data;
        const mpc01_ano = row.cells[1].data;
        const mpc01_uncompradora = row.cells[2].data;

        document.getElementById('contentDialogPlanoContratacao').innerHTML = `
            <p><?= StringHelper::convertToUtf8('Você tem certeza que deseja excluir o plano de contratação do ano') ?> <strong>${mpc01_ano}</strong> da unidade compradora <strong>${mpc01_uncompradora}</strong>?</p>
            <p><?= StringHelper::convertToUtf8('Essa ação não poderá ser desfeita!') ?></p>
        `;

        document.getElementById('aceiteDialogPlanoContratacaoModal').onclick = function(){
            remover(mpc01_codigo);
            closeModal('dialogPlanoContratacao');
        }

        openModal('dialogPlanoContratacao');
    }

    async function remover(mpc01_codigo){
        const oParam = {
            mpc01_codigo
        };

        await fetchData(`<?= route('PlanoDeContratacao.destroy') ?>`, 'POST', oParam)
            .then(response => response.json())
            .then(data => {
                if(data.success){
                    createToast('<?= StringHelper::convertToUtf8('Plano de contratação excluído com sucesso.') ?>', 'success', 3000);
                    refreshGridListaPlanoContratacao();
                } else {
                    createToast(data.message, 'danger', 3000);
                }
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao excluir plano de contratação.') ?>', 'danger', 3000);
            });
    }

    async function publicarDadosPlanoContratacao(){
        const mpc01_codigo = document.getElementById('mpc01_codigo').value;

        if(mpc01_codigo === '' || mpc01_codigo === null) {
            createToast('<?= StringHelper::convertToUtf8('Por favor, selecione um plano de contratação para publicar.') ?>', 'warning', 3000);
            return false;
        }

        toggleLoading(true);

        await fetchData(`<?= route('PlanoDeContratacao.publish') ?>`, 'POST', { mpc01_codigo })
            .then(response => response.json())
            .then(data => {
                if(data.success){
                    createToast('<?= StringHelper::convertToUtf8('Plano de contratação publicado com sucesso.') ?>', 'success', 3000);
                    refreshGridListaPlanoContratacao();
                    limparDadosPlanoContratacao();
                } else {
                    createToast(data.message, 'danger', 3000);
                }
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao publicar plano de contratação.') ?>', 'danger', 3000);
            })
            .finally(() => {
                toggleLoading(false);
            });
    }

    async function excluirDadosPlanoContratacao(){
        const mpc01_codigo = document.getElementById('mpc01_codigo').value;

        if(mpc01_codigo === '' || mpc01_codigo === null) {
            createToast('<?= StringHelper::convertToUtf8('Por favor, selecione um plano de contratação para excluir a publicação.') ?>', 'warning', 3000);
            return false;
        }

        document.getElementById('contentDialogPlanoContratacao').innerHTML = `
            <p><?= StringHelper::convertToUtf8('Você tem certeza que deseja excluir a publicação deste plano de contratação?') ?></p>
            <p><?= StringHelper::convertToUtf8('Essa ação não poderá ser desfeita!') ?></p>
        `;

        document.getElementById('aceiteDialogPlanoContratacaoModal').onclick = function(){
            document.getElementById('mpc01_codigo_publicacao').value = mpc01_codigo;
            closeModal('dialogPlanoContratacao');
            document.getElementById('inputJustificativaRemocaoPlanoContratacao').value = '';
            openModal('justificativaReprovacaoPlanoContratacao');
        }

        openModal('dialogPlanoContratacao');
    }

    async function salvarJustificativaPlanoContratacao(){
        const mpc01_codigo = document.getElementById('mpc01_codigo_publicacao').value;
        const justificativa = document.getElementById('inputJustificativaRemocaoPlanoContratacao').value;

        if(justificativa === '' || justificativa === null) {
            createToast('<?= StringHelper::convertToUtf8('Por favor, informe a justificativa para remoção da publicação.') ?>', 'warning', 3000);
            return false;
        }

        if(justificativa.length < 10) {
            createToast('<?= StringHelper::convertToUtf8('A justificativa deve ter pelo menos 10 caracteres.') ?>', 'warning', 3000);
            return false;
        }

        closeModal('justificativaReprovacaoPlanoContratacao');
        toggleLoading(true);

        await fetchData(`<?= route('PlanoDeContratacao.unpublish') ?>`, 'POST', { mpc01_codigo, justificativa })
            .then(response => response.json())
            .then(data => {
                if(data.success){
                    createToast('<?= StringHelper::convertToUtf8('Publicação do plano de contratação excluída com sucesso.') ?>', 'success', 3000);
                    refreshGridListaPlanoContratacao();
                    limparDadosPlanoContratacao();
                } else {
                    createToast(data.message, 'danger', 3000);
                }
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao excluir publicação do plano de contratação.') ?>', 'danger', 3000);
            })
            .finally(() => {
                toggleLoading(false);
            });
    }

    function limparDadosPlanoContratacao(){
        document.getElementById('mpc01_codigo').value = '';
        // setSelectValue_mpc01ano('<?= $anoAtual ?>');
        // setSelectValue_mpc01uncompradora('<?= $instit ?>');

        resetSelectToDefault_mpc01ano();
        resetSelectToDefault_mpc01uncompradora();

        document.getElementById('mpc01_data').value = '';

        const publicarButton = document.getElementById('publicarDadosPlanoContratacao');
        const excluirButton = document.getElementById('excluirDadosPlanoContratacao');
        const salvarButton = document.getElementById('salvarDadosPlanoContratacao');

        publicarButton.disabled = true;
        publicarButton.classList.add('disabled');

        excluirButton.disabled = true;
        excluirButton.classList.add('disabled');

        salvarButton.disabled = false;
        salvarButton.classList.remove('disabled');

        toggleSelectDisabled_mpc01ano(false);
        toggleSelectDisabled_mpc01uncompradora(false);
    }

    function validateSave() {
        const mpc01_ano = getSelectValues_mpc01ano();
        const mpc01_uncompradora = getSelectValues_mpc01uncompradora();

        if(mpc01_ano === '' || mpc01_ano === null) {
            createToast('<?= StringHelper::convertToUtf8('O campo Ano é obrigatório.') ?>', 'warning', 3000);
            return false;
        }

        if(mpc01_uncompradora === '' || mpc01_uncompradora === null) {
            createToast('<?= StringHelper::convertToUtf8('O campo Unidade Compradora é obrigatório.') ?>', 'warning', 3000);
            return false;
        }

        return true;
    }

    function toggleLoading(show = true){
        const loadingElement = document.getElementById('loadingPublicacaoPlanoContratacao');
        if(show){
            loadingElement.style.display = 'flex';
        } else {
            loadingElement.style.display = 'none';
        }
    }

    function openModalItens(row){
        let sUrl = `<?= route('PlanoDeContratacaoItem.index') ?>?mpc01_codigo=${row.cells[0].data}&basePath=${encodeURIComponent(BASE_URL)}`;

        if(typeof iframe_plano_contratacao_itens != 'undefined'){
            iframe_plano_contratacao_itens.jan.location.href = sUrl;
            iframe_plano_contratacao_itens.setPosX("0px");
            iframe_plano_contratacao_itens.setPosY("0px");
            iframe_plano_contratacao_itens.setAltura("100%");
            iframe_plano_contratacao_itens.setLargura("100%");
            iframe_plano_contratacao_itens.show();
            if(document.querySelector(`div.DBJanelaIframe`)){
                document.querySelector(`div.DBJanelaIframe`).style.position = 'fixed';
            }
            return false;
        }

        let frame = js_OpenJanelaIframe(
            'CurrentWindow.corpo',
            'iframe_plano_contratacao_itens',
            sUrl,
            '<?= StringHelper::convertToUtf8('Plano de Contração > Itens') ?>',
            false
        );

        if(frame){
            frame.setAltura("100%");
            frame.setLargura("100%");
            frame.setPosX("0px");
            frame.setPosY("0px");
            frame.hide();
            iframe_plano_contratacao_itens.show();
            if(document.querySelector(`div.DBJanelaIframe`)){
                document.querySelector(`div.DBJanelaIframe`).style.position = 'fixed';
            }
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

            if (body) {
                options.body = JSON.stringify(body);
            }

            const response = await fetch(`${endpoint}`, options);
            return response;
        } catch (error) {
            console.error(`Erro em ${endpoint}:`, error);
            throw error;
        }
    }

</script>

</html>
