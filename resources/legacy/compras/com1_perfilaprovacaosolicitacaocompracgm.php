<?php
    use App\Support\String\StringHelper;
    require_once("libs/renderComponents/index.php");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <title>E-Cidade Contass - <?= StringHelper::convertToUtf8('CGMs') ?></title>
    <meta charset="ISO-8859-1">
    <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <link rel="stylesheet" href="<?= url()->to('/') ?>/public/assets/css/lic_fasedelance.css">
    <script>
        const BASE_URL = "<?= url()->to('/') ?>";
    </script>
</head>
<style>
    .icon.pencil-square,
    .icon.trash{
        width: 17px !important;
        height: 17px !important;
    }

    #TramiteCgm table.gridjs-table .gridjs-thead th:first-child,
    #TramiteCgm table.gridjs-table .gridjs-tbody td:first-child{
        text-align: center !important;
    }
</style>
<body>
    <?php $component->render('toast/default') ?>
    <?php $component->render('icons') ?>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="divider-row" style="margin-top: 0; margin-bottom: 10px;">
                    <span class="divider-label">Dados do CGM</span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col xs-12 sm-12 md-2 lg-1 xl-1">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'l103_codtramiteperfil',
                    'placeholder' => '',
                    'name' => 'l103_codtramiteperfil',
                    'label' => 'Cod. Perfil:',
                    'value' => $l102_codigo ?? '',
                    'disabled' => true
                ]) ?>
            </div>
            <div class="col xs-12 sm-12 md-2 lg-3 xl-3">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'l102_desc',
                    'placeholder' => '',
                    'name' => 'l102_desc',
                    'label' => 'Perfil:',
                    'value' => $tramitePerfil['l102_desc'] ?? '',
                    'disabled' => true
                ]) ?>
            </div>
            <div id="containAnchorCgm" class="col xs-12 sm-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/text/anchorWithSearch', [
                    'id'                  => 'l103_numcgm',
                    'idModal'             => 'cgmModal',
                    'idGrid'              => 'cgmLicResp',
                    'placeholder'         => 'Selecione o CGM',
                    'label'               => StringHelper::convertToUtf8('Código:'),
                    'size'                => 'md',
                    'inputChangeFunction' => 'cgmSearchByNumber',
                    'delay'               => 400
                ]) ?>
            </div>
             <?php $component->render('modais/simpleModal/startModal', 
                    [
                        'id' => 'cgmModal',
                        'size' => 'full'
                    ], 
                    true
            ); ?>
                <div style="margin-top: 40px;"></div>
                <?php $component->render('tables/gridJs/serverSideGrid', [
                    'id' => 'cgmLicResp',
                    'columns' => $columnsCgm,
                    'apiUrl' => route('cgm.getCgmsLogin'),
                    'perPage' => 10,
                    'search' => true,
                    'sort' => true,
                    'fixedHeader' => true,
                    'rowDoubleClick' => true,
                    'rowDoubleClickFunction' => 'cgmDoubleClick',
                ]); ?>
            <?php $component->render('modais/simpleModal/endModal', [], true); ?>

            <div class="col xs-12 sm-12 md-5 lg-5 xl-5">
                <?php $component->render('inputs/selects/choices/ajax', [
                    'id'               => 'l103_nomecgm',
                    'name'             => 'l103_nomecgm',
                    'label'            => 'Nome:',
                    'startIndex'       => 1,
                    'size'             => 'md',
                    'placeholder'      => 'Digite o nome do cgm',
                    'routeAjax'        => route('cgm.searchCgmsLogin'),
                    'onChangeFunction' => 'changeCgm'
                ]);
                ?>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'salvarCgm',
                'designButton' => 'success',
                'message' => 'Salvar',
                'onclick' => "salvarCgm()",
                'size' => 'sm'
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'limparCgm',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Limpar'),
                'onclick' => "limparCgm()",
                'size' => 'sm'
            ]); ?>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="divider-row">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Lista de CGMs') ?></span>
                </div>
            </div>
        </div>

        <?php $component->render('tables/gridJs/serverSideGrid', [
            'id'                         => 'TramiteCgm',
            'emptyTableFirstLoadMessage' => StringHelper::convertToUtf8('Ops, nenhum cgm encontrado.'),
            'columns'                    => $columnsTramiteCgm,
            'apiUrl'                     => route('datagrid.getTramiteCgm') . '?l103_codtramiteperfil=' . $l102_codigo,
            'perPage'                    => 99999,
            'search'                     => true,
            'sort'                       => true,
            'fixedHeader'                => '400px',
            'rowClick'                   => true,
            'multiSelect'                => true,
            'rowClickFunction'           => 'changeLineTramiteCgmFunction',
            'rowDoubleClick'             => false,
            'deleteFunction'             => 'deleteTramiteCgm',
            'deleteFunction'             => 'openModalCgm'
        ]); ?>
    </div>
    <div class="group-of-buttons-bid-phase" style="max-width: 100%; flex-wrap: wrap;">
        <?php $component->render('buttons/solid', [
            'id' => 'removerCgmsSelecionados',
            'designButton' => 'warning',
            'message' => 'Remover CGM(s) Selecionado(s)',
            'onclick' => "removerCgmsSelecionados()",
            'size' => 'sm'
        ]); ?>

        <?php $component->render('buttons/solid', [
            'id' => 'removerTodosCgm',
            'designButton' => 'danger',
            'message' => 'Remover Todos CGMs',
            'onclick' => "removerTodosCgm()",
            'size' => 'sm'
        ]); ?>
    </div>
    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Remoção'),
        'id' => 'deleteTramiteCgmModal',
        'size' => 'sm'
    ], true); ?>
        <input type="hidden" name="l103_codigo_delete" id="l103_codigo_delete" value="">
        <div class="row">
            <div class="col-12" style="text-align: center;">
                <i class="icon exclamation-triangle warning" style="margin: 0px; width: 60px; height: 60px;"></i>
            </div>
            <div class="col-12">
                <p><?= StringHelper::convertToUtf8('Você tem certeza que deseja remover o CGM <b id="nomeDeleteTramiteCgm"></b>?') ?></p>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'removeTramiteCgm',
                'designButton' => 'success',
                'message' => 'Sim, remover!',
                'onclick' => "removeTramiteCgm()"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'fecharDeleteTramiteCgmModal',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Fechar'),
                'onclick' => "closeModal(`deleteTramiteCgmModal`)"
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>
    
    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Remoção'),
        'id' => 'messageDeleteSelecionadosTramiteCgmModal',
        'size' => 'sm'
    ], true); ?>
        <div class="row">
            <div class="col-12" style="text-align: center;">
                <i class="icon exclamation-triangle warning" style="margin: 0px; width: 60px; height: 60px;"></i>
            </div>
            <div class="col-12">
                <p><?= StringHelper::convertToUtf8('Você tem certeza que deseja remover o(s) CGM(s) selecionados?') ?></p>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'removeCgmsSelecionadosTramiteCgm',
                'designButton' => 'success',
                'message' => 'Sim, continuar!',
                'onclick' => "removeCgmsSelecionadosTramiteCgm()"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'fecharMessageDeleteSelecionadosTramiteCgmModal',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Fechar'),
                'onclick' => "closeModal(`messageDeleteSelecionadosTramiteCgmModal`)"
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Remoção'),
        'id' => 'messageDeleteTodosTramiteCgmModal',
        'size' => 'sm'
    ], true); ?>
        <div class="row">
            <div class="col-12" style="text-align: center;">
                <i class="icon exclamation-triangle warning" style="margin: 0px; width: 60px; height: 60px;"></i>
            </div>
            <div class="col-12">
                <p><?= StringHelper::convertToUtf8('Você tem certeza que deseja remover todos os CGMs?') ?></p>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'removeCgmsTodosTramiteCgm',
                'designButton' => 'success',
                'message' => 'Sim, continuar!',
                'onclick' => "removeCgmsTodosTramiteCgm()"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'fecharMessageDeleteTodosTramiteCgmModal',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Fechar'),
                'onclick' => "closeModal(`messageDeleteTodosTramiteCgmModal`)"
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

    <script>
        let idsCgmRemove = [];

        async function salvarCgm(){
            if(!validateSave()){
                return false;
            }

            const l103_codtramiteperfil = document.getElementById('l103_codtramiteperfil').value;
            const l103_numcgm = document.getElementById('l103_numcgm').value;

            const oParam = {
                l103_codtramiteperfil,
                l103_numcgm
            };

            await fetchData(`<?= route('perfilAprovacaoSolicitacaoCompras.createTramiteCgm') ?>`, 'POST', oParam)
                .then(response => response.json())
                .then(data => {
                    if(data && data.success){
                        createToast('CGM salvo com sucesso', 'success', 3000);
                        limparCgm();
                        refreshGridTramiteCgm();
                    } else {
                        createToast(data.message, 'danger', 3000);
                    }
                })
                .catch(error => {
                    createToast('Erro ao salvar CGM', 'danger', 3000);
                });
        }

        function limparCgm(){
            document.getElementById('l103_numcgm').value = '';
            resetSelectToDefault_l103nomecgm();
        }

        function validateSave(){
            const l103_codtramiteperfil = document.getElementById('l103_codtramiteperfil').value;
            const l103_numcgm = document.getElementById('l103_numcgm').value;
            
            if(!l103_codtramiteperfil){
                createToast('<?= StringHelper::convertToUtf8('Perfil não informado') ?>', 'danger', 3000);
                return false;
            }

            if(!l103_numcgm){
                createToast('<?= StringHelper::convertToUtf8('CGM não informado') ?>', 'danger', 3000);
                return false;
            }

            return true;
        }

        async function cgmSearchByNumber(cgm){
            if(!cgm){
                document.getElementById('l103_numcgm').value = '';
                resetSelectToDefault_l103nomecgm();
                return false;
            }

            await fetchData(`<?= route('cgm.findLogin') ?>?cgm=${cgm}`)
                .then(response => response.json())
                .then(data => {
                    if(data && data.data && data.data.z01_nome){
                        setSelectValue_l103nomecgm(cgm, data.data.z01_nome)
                    } else {
                        document.getElementById('l103_numcgm').value = '';
                        resetSelectToDefault_l103nomecgm();
                    }
                })
                .catch(error => {
                    document.getElementById('l103_numcgm').value = '';
                    resetSelectToDefault_l103nomecgm();
                    createToast('Erro ao buscar CGM', 'danger', 3000);
                });
        }

        function cgmDoubleClick(row){
            const cgm = row.cells[0].data;
            const nome = row.cells[1].data;

            document.getElementById('l103_numcgm').value = cgm;
            setSelectValue_l103nomecgm(nome);
            closeModal('cgmModal');
        }

        function changeCgm(value){
            document.getElementById('l103_numcgm').value = value;
        }

        function openModalCgm(row){
            document.getElementById('l103_codigo_delete').value = row.cells[1].data;
            document.getElementById('nomeDeleteTramiteCgm').innerText = row.cells[4].data;
            openModal('deleteTramiteCgmModal');
        }

        function removerCgmsSelecionados(){
            if(idsCgmRemove.length === 0){
                createToast('Nenhum CGM selecionado', 'warning', 3000);
                return false;
            }

            openModal('messageDeleteSelecionadosTramiteCgmModal');
        }

        async function removeCgmsSelecionadosTramiteCgm(){
            const oParam = {
                cgms: idsCgmRemove,
            }

            await fetchData(`<?= route('perfilAprovacaoSolicitacaoCompras.destroySelecionandosTramiteCgm') ?>`, 'POST', oParam)
                .then(response => response.json())
                .then(data => {
                    if(data && data.success){
                        createToast('CGM(s) removido(s) com sucesso', 'success', 3000);
                        closeModal('messageDeleteSelecionadosTramiteCgmModal');
                        refreshGridTramiteCgm();
                        idsCgmRemove = [];
                    } else {
                        createToast(data.message, 'danger', 3000);
                    }
                })
                .catch(error => {
                    createToast('Erro ao remover CGMs', 'danger', 3000);
                });
        }

        async function removeTramiteCgm(){
            let oParam = {
                l103_codigo: document.getElementById('l103_codigo_delete').value
            };

            await fetchData(`<?= route('perfilAprovacaoSolicitacaoCompras.destroyTramiteCgm') ?>`, 'POST', oParam)
                .then(response => response.json())
                .then(data => {
                    if(data && data.success){
                        createToast('CGM removido com sucesso', 'success', 3000);
                        closeModal('deleteTramiteCgmModal');
                        refreshGridTramiteCgm();
                    } else {
                        createToast(data.message, 'danger', 3000);
                    }
                })
                .catch(error => {
                    createToast('Erro ao remover CGM', 'danger', 3000);
                });

        }

        function removerTodosCgm(){
            if(getTotalGridjsRowsTramiteCgm() == 0){
                createToast('<?= StringHelper::convertToUtf8('Não há nenhum CGM para ser removido!') ?>', 'danger', 3000);
                return false;
            }
            openModal('messageDeleteTodosTramiteCgmModal');
        }

        function removeCgmsTodosTramiteCgm(){
            const oParam = {
                l103_codtramiteperfil: document.getElementById('l103_codtramiteperfil').value
            };

            fetchData(`<?= route('perfilAprovacaoSolicitacaoCompras.destroyAllTramiteCgm') ?>`, 'POST', oParam)
                .then(response => response.json())
                .then(data => {
                    if(data && data.success){
                        createToast('Todos os CGMs removidos com sucesso', 'success', 3000);
                        closeModal('messageDeleteTodosTramiteCgmModal');
                        refreshGridTramiteCgm();
                    } else {
                        createToast(data.message, 'danger', 3000);
                    }
                })
                .catch(error => {
                    createToast('Erro ao remover todos os CGMs', 'danger', 3000);
                });
        }

        async function changeLineTramiteCgmFunction(rows){
            rows.forEach(row => {
               idsCgmRemove.push(row.cells[1].data);
            });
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

        limparCgm();
    </script>
</body>
</html>