<?php
    use App\Support\String\StringHelper;

    require_once("libs/renderComponents/index.php");
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <title>E-Cidade Contass - <?= StringHelper::convertToUtf8('Identificação de Responsáveis Licitação') ?></title>
    <meta charset="ISO-8859-1">
    <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <link rel="stylesheet" href="<?= url()->to('/') ?>/public/assets/css/lic_fasedelance.css">
</head>

<style>
    .icon.pencil-square,
    .icon.trash{
        width: 17px !important;
        height: 17px !important;
    }
</style>
<body>
    <?php $component->render('toast/default') ?>
    <?php $component->render('icons') ?>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="divider-row" style="margin-top: 0;">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Dados do Responsável') ?></span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col xs-12 sm-12 md-12 lg-12 xl-12">
                <div class="row">
                    <input type="hidden" name="l228_codigo" id="l228_codigo" value="">
        
                    <div id="containAnchorCgm" class="col xs-12 sm-12 md-2 lg-2 xl-2">
                        <?php $component->render('inputs/text/anchorWithSearch', [
                            'id'                  => 'l228_numcgm',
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
                            'columns' => $columnsCgm,
                            'apiUrl' => route('datagrid.getCgm'),
                            'perPage' => 10,
                            'search' => true,
                            'sort' => true,
                            'fixedHeader' => true,
                            'rowDoubleClick' => true,
                            'rowDoubleClickFunction' => 'cgmDoubleClick',
                        ]); ?>
                    <?php $component->render('modais/simpleModal/endModal', [], true); ?>
                        
                    <div class="col xs-12 sm-12 md-4 lg-4 xl-4">
                        <?php $component->render('inputs/selects/choices/ajax', [
                            'id'               => 'l228_nomecgm',
                            'name'             => 'l228_nomecgm',
                            'label'            => 'Nome:',
                            'startIndex'       => 1,
                            'size'             => 'md',
                            'placeholder'      => 'Digite o nome do cgm',
                            'routeAjax'        => route('cgm.getCgms'),
                            'onChangeFunction' => 'changeCgm'
                        ]);
                        ?>
                    </div>

                    <div class="col xs-12 sm-12 md-6 lg-6 xl-6">
                        <?php $component->render('inputs/selects/choices/simple', [
                            'id' => 'l228_tipo',
                            'name' => 'l228_tipo[]',
                            'label' => 'Tipo:',
                            'startIndex' => 1,
                            'size' => 'md',
                            'options' => [
                                '1'  => StringHelper::convertToUtf8('1 - Autorização para abertura do procedimento licitatório'),
                                '2'  => StringHelper::convertToUtf8('2 - Emissão do edital'),
                                '3'  => StringHelper::convertToUtf8('3 - Pesquisa de preços'),
                                '4'  => StringHelper::convertToUtf8('4 - Informação de existência de recursos orçamentários'),
                                '5'  => StringHelper::convertToUtf8('5 - Condução do procedimento licitatório'),
                                '8'  => StringHelper::convertToUtf8('8 - Publicação em órgão Oficial'),
                                '9'  => StringHelper::convertToUtf8('9 - Avaliação de Bens'),
                                '21' => StringHelper::convertToUtf8('21 - Orçamento de Obras e Serviços de Engenharia')
                            ],
                        ]) 
                        ?>
                    </div>
                    <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                        <?php $component->render('inputs/date/simple', [
                            'id'          => 'l228_datainicial',
                            'placeholder' => StringHelper::convertToUtf8('Preenchimento da data de inicio'),
                            'label'       => StringHelper::convertToUtf8('Data de início:'),
                            'size'        => 'md',
                            'inputClass'  => 'datepicker-input',
                        ]) ?>
                    </div>
                    <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                        <?php $component->render('inputs/date/simple', [
                            'id'          => 'l228_datafim',
                            'placeholder' => StringHelper::convertToUtf8('Preenchimento da data de fim'),
                            'label'       => StringHelper::convertToUtf8('Data de fim:'),
                            'size'        => 'md',
                            'inputClass'  => 'datepicker-input',
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'salvarDadosResponsavel',
                'designButton' => 'success',
                'message' => 'Salvar',
                'onclick' => "salvarDadosResponsavel()",
                'size' => 'sm'
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'limparDadosResponsavel',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Limpar'),
                'onclick' => "limparDadosResponsabel()",
                'size' => 'sm'
            ]); ?>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="divider-row">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Responsáveis') ?></span>
                </div>
            </div>
        </div>

        <?php $component->render('tables/gridJs/serverSideGrid', [
            'id' => 'LicResponsaveis',
            'emptyTableFirstLoadMessage' => StringHelper::convertToUtf8('Ops, nenhum responsável encontrado.'),
            'columns' => $columns,
            'apiUrl' => route('datagrid.getLicresp'),
            'perPage' => 10,
            'search' => true,
            'sort' => true,
            'fixedHeader' => true,
            'rowDoubleClick' => false,
            'editFunction' => 'editResponsavelLicitacao',
            'deleteFunction' => 'deleteResponsavelLicitacao'
        ]); ?>

    </div>

    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Remoção'),
        'id' => 'deleteResponsavelModal',
        'size' => 'sm'
    ], true); ?>
        <input type="hidden" name="l228_codigo" id="l228_codigo" value="">
        <div class="row">
            <div class="col-12" style="text-align: center;">
                <i class="icon exclamation-triangle warning" style="margin: 0px; width: 60px; height: 60px;"></i>
            </div>
            <div class="col-12">
                <p><?= StringHelper::convertToUtf8('Você tem certeza que deseja remover o responsável <b id="nomeDeleteResponsavelCgm"></b>?') ?></p>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'salvarDadosResponsavel',
                'designButton' => 'success',
                'message' => 'Sim, remover!',
                'onclick' => "removeResponsavelLicitacao()"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'fecharDeleteResponsavelModal',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Fechar'),
                'onclick' => "closeModal(`deleteResponsavelModal`)"
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

    <?php $component->render('toast/default') ?>

    <script>
        async function editResponsavelLicitacao(row){
            const l228_codigo = row.cells[0].data;

            await fetchData(`<?= route('identificacaoResponsaveisLicitacao.get') ?>?l228_codigo=${l228_codigo}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('l228_codigo').value = data.data.l228_codigo;
                        document.getElementById('l228_numcgm').value = data.data.l228_numcgm;
                        setSelectValue_l228nomecgm(data.data.l228_numcgm, data.data.z01_nome);
                        setSelectValue_l228tipo(data.data.l228_tipo.toString());
                        document.getElementById('l228_datainicial').value = data.data.l228_datainicio ? data.data.l228_datainicio.split(' ')[0] : '';
                        document.getElementById('l228_datafim').value = data.data.l228_datafim ? data.data.l228_datafim.split(' ')[0] : '';

                        document.getElementById('l228_numcgm').disabled = true;
                        document.getElementById('containAnchorCgm').style.pointerEvents = 'none';

                        toggleSelectDisabled_l228nomecgm(true);
                        
                    } else {
                        createToast(data.message, 'danger', 3000);
                    }
                })
                .catch(error => {
                    createToast('<?= StringHelper::convertToUtf8('Erro ao carregar os dados do responsável.') ?>', 'danger', 3000);
                });

        }

        function deleteResponsavelLicitacao(row) { 
            document.getElementById('l228_codigo').value = row.cells[0].data;
            document.getElementById('nomeDeleteResponsavelCgm').textContent = row.cells[2].data;
            openModal('deleteResponsavelModal')
        }

        async function removeResponsavelLicitacao(){
            let oParam = {
                l228_codigo: document.getElementById('l228_codigo').value
            };

            await fetchData('<?= route('identificacaoResponsaveisLicitacao.destroy') ?>', 'POST', oParam)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        createToast('<?= StringHelper::convertToUtf8('Responsável removido com sucesso!') ?>', 'success', 3000);
                        refreshGridLicResponsaveis();
                    } else {
                        createToast(data.message, 'danger', 3000);
                    }
                    limparDadosResponsabel();
                })
                .catch(error => {
                    limparDadosResponsabel();
                    createToast('<?= StringHelper::convertToUtf8('Erro ao remover responsável.') ?>', 'danger', 3000);
                });

            closeModal('deleteResponsavelModal');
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

        function cgmDoubleClick(row){
            const cgm = row.cells[0].data;
            const nome = row.cells[1].data;

            document.getElementById('l228_numcgm').value = cgm;
            setSelectValue_l228nomecgm(nome);
            closeModal('cgmModal');
        }

        function changeCgm(value){
            document.getElementById('l228_numcgm').value = value;
        }

        function limparDadosResponsabel() {
            document.getElementById('l228_codigo').value = '';
            document.getElementById('l228_numcgm').value = '';
            resetSelectToDefault_l228nomecgm();
            resetSelectToDefault_l228tipo();
            document.getElementById('l228_datainicial').value = '';
            document.getElementById('l228_datafim').value = '';

            document.getElementById('l228_numcgm').disabled = false;
            document.getElementById('containAnchorCgm').style.pointerEvents = 'auto';

            toggleSelectDisabled_l228nomecgm(false);
        }

        async function salvarDadosResponsavel(){
            if(!validateSave()){
                return false;
            }

            if(document.getElementById('l228_codigo').value){
                updateResponsavel();
                return false;
            }

            createResponsavel();
        }

        async function updateResponsavel(){
            const l228_codigo = document.getElementById('l228_codigo').value;
            const l228_numcgm = document.getElementById('l228_numcgm').value;
            const l228_tipo = getSelectValues_l228tipo();
            const l228_datainicial = document.getElementById('l228_datainicial').value;
            const l228_datafim = document.getElementById('l228_datafim').value;

            let oParam = {
                l228_codigo: l228_codigo,
                l228_numcgm: l228_numcgm,
                l228_tipo: l228_tipo,
                l228_datainicial: l228_datainicial,
                l228_datafim: l228_datafim
            };

            await fetchData('<?= route('identificacaoResponsaveisLicitacao.update') ?>', 'POST', oParam)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        createToast('<?= StringHelper::convertToUtf8('Responsável salvo com sucesso!') ?>', 'success', 3000);
                        refreshGridLicResponsaveis();
                        limparDadosResponsabel();
                    } else {
                        createToast(data.message, 'danger', 3000);
                    }
                })
                .catch(error => {
                    createToast('<?= StringHelper::convertToUtf8('Erro ao salvar responsável.') ?>', 'danger', 3000);
                }); 
        }

        async function createResponsavel() {
            const l228_numcgm = document.getElementById('l228_numcgm').value;
            const l228_tipo = getSelectValues_l228tipo();
            const l228_datainicial = document.getElementById('l228_datainicial').value;
            const l228_datafim = document.getElementById('l228_datafim').value;
            
            let oParam = {
                l228_numcgm: l228_numcgm,
                l228_tipo: l228_tipo,
                l228_datainicial: l228_datainicial,
                l228_datafim: l228_datafim
            };

            await fetchData('<?= route('identificacaoResponsaveisLicitacao.store') ?>', 'POST', oParam)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        createToast('<?= StringHelper::convertToUtf8('Responsável salvo com sucesso!') ?>', 'success', 3000);
                        refreshGridLicResponsaveis();
                        limparDadosResponsabel();
                    } else {
                        createToast(data.message, 'danger', 3000);
                    }
                })
                .catch(error => {
                    createToast('<?= StringHelper::convertToUtf8('Erro ao salvar responsável.') ?>', 'danger', 3000);
                }); 
        }

        function validateSave() {
            const l228_numcgm = document.getElementById('l228_numcgm').value;
            const l228_tipo = document.getElementById('l228tipo').value;
            const l228_datainicial = document.getElementById('l228_datainicial').value;
            const l228_datafim = document.getElementById('l228_datafim').value;

            if (!l228_numcgm) {
                createToast('<?= StringHelper::convertToUtf8('O campo CGM é obrigatório.') ?>', 'danger', 3000);
                return false;
            }

            if (!l228_tipo) {
                createToast('<?= StringHelper::convertToUtf8('O campo Tipo é obrigatório.') ?>', 'danger', 3000);
                return false;
            }

            if (!l228_datainicial) {
                createToast('<?= StringHelper::convertToUtf8('O campo Data de início é obrigatório.') ?>', 'danger', 3000);
                return false;
            }

            if (!l228_datafim) {
                createToast('<?= StringHelper::convertToUtf8('O campo Data de fim é obrigatório.') ?>', 'danger', 3000);
                return false;
            }

            if (new Date(l228_datainicial) > new Date(l228_datafim)) {
                createToast('<?= StringHelper::convertToUtf8('A data de início não pode ser maior que a data de fim.') ?>', 'danger', 3000);
                return false;
            }

            return true;
        }

        async function cgmSearchByNumber(cgm){
            if(!cgm){
                document.getElementById('l228_numcgm').value = '';
                resetSelectToDefault_l228nomecgm();
                return false;
            }
            await fetchData(`<?= route('cgm.find') ?>?cgm=${cgm}`)
                .then(response => response.json())
                .then(data => {
                    if(data && data.data && data.data.z01_nome){
                        setSelectValue_l228nomecgm(cgm, data.data.z01_nome)
                    } else {
                        resetSelectToDefault_l228nomecgm();
                        createToast(data.message, 'danger', 3000);
                    }
                })
                .catch(error => {
                    resetSelectToDefault_l228nomecgm();
                    createToast('<?= StringHelper::convertToUtf8('Erro ao buscar o cgm.') ?>', 'danger', 3000);
                }); 
        }

        limparDadosResponsabel();
    </script>
</body>

</html>