<?php
    use App\Support\String\StringHelper;
    require_once("libs/renderComponents/index.php");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <title>E-Cidade Contass - <?= StringHelper::convertToUtf8('Perfis de Aprovação (Solicitação de Compras)') ?></title>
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
    .icon.pencil-square,
    .icon.trash{
        width: 17px !important;
        height: 17px !important;
    }

    td.gridjs-td p{
        display: inline !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

</style>
<body>
    <?php $component->render('toast/default') ?>
    <?php $component->render('icons') ?>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="divider-row" style="margin-top: 0; margin-bottom: 10px;">
                    <span class="divider-label">Dados do Perfil</span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'l102_codigo',
                    'placeholder' => '',
                    'name' => 'l102_codigo',
                    'label' => 'Cod. Sequencial:',
                    'disabled' => true
                ]) ?>
            </div>
            <div class="col xs-12 sm-12 md-3 lg-3 xl-3">
                <?php $component->render('inputs/selects/choices/simple', [
                        'id' => 'l102_codtramitetipoperfil',
                        'name' => 'l102_codtramitetipoperfil',
                        'label' => 'Tipo:',
                        'startIndex' => 1,
                        'size' => 'md',
                        'options' => $tipoPerfis,
                    ]) 
                ?>
            </div>
            <div class="col xs-12 sm-12 md-12 lg-12 xl-12">
                <?php $component->render('inputs/textarea/simple', [
                    'id'          => 'l102_desc',
                    'placeholder' => StringHelper::convertToUtf8('Digite a descrição do perfil'),
                    'label'       => StringHelper::convertToUtf8('Descrição do Perfil:'),
                    'name'        => 'l102_desc',
                    'attributes' => [
                        'maxlength' => '100',
                    ],
                ]) ?>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'salvarDadosPerfil',
                'designButton' => 'success',
                'message' => 'Salvar',
                'onclick' => "salvarDadosPerfil()",
                'size' => 'sm'
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'limparDadosPerfil',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Limpar'),
                'onclick' => "limparDadosPerfil()",
                'size' => 'sm'
            ]); ?>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="divider-row" style="margin-bottom: 10px;">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Perfis') ?></span>
                </div>
            </div>
        </div>

        <?php $component->render('tables/gridJs/serverSideGrid', [
            'id'                         => 'TramitePerfil',
            'emptyTableFirstLoadMessage' => StringHelper::convertToUtf8('Ops, nenhum perfil encontrado.'),
            'columns'                    => $columns,
            'apiUrl'                     => route('datagrid.getTramitePerfil'),
            'perPage'                    => 15,
            'search'                     => true,
            'sort'                       => true,
            'fixedHeader'                => true,
            'rowDoubleClick'             => false,
            'editFunction'               => 'editTramitePerfil',
            'deleteFunction'             => 'deleteTramitePerfil',
            'listFunction'               => 'openModalCgm'
        ]); ?>
    </div>

    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Remoção'),
        'id' => 'deleteTramitePerfilModal',
        'size' => 'sm'
    ], true); ?>
        <input type="hidden" id="l102_codigo_modal" value="">
        <div class="row">
            <div class="col-12" style="text-align: center;">
                <i class="icon exclamation-triangle warning" style="margin: 0px; width: 60px; height: 60px;"></i>
            </div>
            <div class="col-12">
                <p><?= StringHelper::convertToUtf8('Você tem certeza que deseja remover o perfil <b id="descTramitePerfil"></b>?') ?></p>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'removerTramitePerfil',
                'designButton' => 'success',
                'message' => 'Sim, remover!',
                'onclick' => "removeTramitePerfil()"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'fecharTramitePerfilModal',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Fechar'),
                'onclick' => "closeModal(`deleteTramitePerfilModal`)"
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>
    <?php $component->render('tooltip/default', ['id' => 'tooltipDescricaoPerfil']) ?>
    <script>

        const wrapper = document.getElementById('TramitePerfil');
        const observer = new MutationObserver(() => {
            document.querySelectorAll('.content-cell-descricao').forEach(cell => {
                const p = cell.querySelector('p');
                const span = cell.querySelector('span');

                const pId = p ? p.id : null;
                const spanId = span ? span.id : null;

                if(pId && spanId){
                    createTooltiptooltipDescricaoPerfil(pId, spanId, { position: 'bottom' });
                }
            });
        });

        observer.observe(wrapper, { childList: true, subtree: true });

        function deleteTramitePerfil(row){
            document.getElementById('l102_codigo_modal').value = row.cells[0].data;
            document.getElementById('descTramitePerfil').textContent = row.cells[1].data;
            openModal('deleteTramitePerfilModal');
        }

        async function editTramitePerfil(row){
            const l102_codigo = row.cells[0].data;

            await fetchData(`<?= route('perfilAprovacaoSolicitacaoCompras.get') ?>?l102_codigo=${l102_codigo}`)
                .then(response => response.json())
                .then(data => {
                    if(data.success){
                        document.getElementById('l102_codigo').value = data.data.l102_codigo;
                        setSelectValue_l102codtramitetipoperfil(data.data.l102_codtramitetipoperfil.toString());
                        document.getElementById('l102_desc').value = data.data.l102_desc;

                        toggleSelectDisabled_l102codtramitetipoperfil(true);

                    } else {
                        createToast(data.message, 'danger', 3000);
                    }
                })
                .catch(error => {
                    createToast('<?= StringHelper::convertToUtf8('Erro ao carregar os dados do perfil.') ?>', 'danger', 3000);
                });

        }

        function openModalCgm(row){
            let sUrl = '<?= route('perfilAprovacaoSolicitacaoCompras.listCgm') ?>?l102_codigo=' + row.cells[0].data + '&basePath=' + encodeURIComponent(BASE_URL);

            if(typeof iframe_tramite_perfil_cgm != 'undefined'){
                iframe_tramite_perfil_cgm.jan.location.href = sUrl;
                iframe_tramite_perfil_cgm.setPosX("0px");
                iframe_tramite_perfil_cgm.setPosY("0px");
                iframe_tramite_perfil_cgm.setAltura("100%");
                iframe_tramite_perfil_cgm.setLargura("100%");
                iframe_tramite_perfil_cgm.show();
                if(document.querySelector(`div.DBJanelaIframe`)){
                    document.querySelector(`div.DBJanelaIframe`).style.position = 'fixed';
                }
                return false;
            }

            let frame = js_OpenJanelaIframe(
                'CurrentWindow.corpo',
                'iframe_tramite_perfil_cgm',
                sUrl,
                '<?= StringHelper::convertToUtf8('Cadastros > Perfis de Aprovação (Solicitação de Compras) > CGM') ?>',
                false
            );

            if(frame){
                frame.setAltura("100%");
                frame.setLargura("100%");
                frame.setPosX("0px");
                frame.setPosY("0px");
                frame.hide();
                iframe_tramite_perfil_cgm.show();
                if(document.querySelector(`div.DBJanelaIframe`)){
                    document.querySelector(`div.DBJanelaIframe`).style.position = 'fixed';
                }
            }
        }

        function limparDadosPerfil(){
            limparDadosTramitePerfil();
        }

        function limparDadosTramitePerfil(){
            document.getElementById('l102_codigo').value = '';
            resetSelectToDefault_l102codtramitetipoperfil();
            document.getElementById('l102_desc').value = '';

            document.getElementById('l102_codigo_modal').value = '';

            toggleSelectDisabled_l102codtramitetipoperfil(false);
        }

        function salvarDadosPerfil(){
            if(!validateSave()){
                return false;
            }

            if(document.getElementById('l102_codigo').value){
                updatePerfil();
                return false;
            }

            createPerfil();
        }

        async function createPerfil() {
            const l102_desc = document.getElementById('l102_desc').value;
            const l102_codtramitetipoperfil = getSelectValues_l102codtramitetipoperfil();

            let oParam = {
                l102_desc,
                l102_codtramitetipoperfil
            };

            await fetchData('<?= route('perfilAprovacaoSolicitacaoCompras.store') ?>', 'POST', oParam)
                .then(response => response.json())
                .then(data => {
                    if(data.success){
                        createToast('<?= StringHelper::convertToUtf8('Perfil salvo com sucesso!') ?>', 'success', 3000);
                        refreshGridTramitePerfil();
                        limparDadosTramitePerfil();
                    } else {
                        createToast(data.message, 'danger', 3000);
                    }
                })
                .catch(error => {
                    createToast('<?= StringHelper::convertToUtf8('Erro ao salvar o perfil.') ?>', 'danger', 3000);
                });
        }

        async function updatePerfil(){
            const l102_codigo = document.getElementById('l102_codigo').value;
            const l102_desc = document.getElementById('l102_desc').value;
            const l102_codtramitetipoperfil = getSelectValues_l102codtramitetipoperfil();

            let oParam = {
                l102_codigo,
                l102_desc,
                l102_codtramitetipoperfil
            };

            await fetchData('<?= route('perfilAprovacaoSolicitacaoCompras.update') ?>', 'POST', oParam)
                .then(response => response.json())
                .then(data => {
                    if(data.success){
                        createToast('<?= StringHelper::convertToUtf8('Perfil atualizado com sucesso!') ?>', 'success', 3000);
                        refreshGridTramitePerfil();
                        limparDadosTramitePerfil();
                    } else {
                        createToast(data.message, 'danger', 3000);
                    }
                })
                .catch(error => {
                    createToast('<?= StringHelper::convertToUtf8('Erro ao salvar o perfil.') ?>', 'danger', 3000);
                });
        }

        function validateSave(){
            const l102_desc = document.getElementById('l102_desc').value;
            const l102_codtramitetipoperfil = getSelectValues_l102codtramitetipoperfil();

            if(!l102_codtramitetipoperfil){
                createToast('<?= StringHelper::convertToUtf8('O campo Tipo é obrigatório.') ?>', 'danger', 3000);
                return false;
            }

            if(!l102_desc){
                createToast('<?= StringHelper::convertToUtf8('O campo Descrição do Perfil é obrigatório.') ?>', 'danger', 3000);
                return false;
            }

            if(l102_desc.trim().length > 100){
                createToast('<?= StringHelper::convertToUtf8('O campo Descrição do Perfil deve ter no máximo 100 caracteres.') ?>', 'danger', 3000);
                return false;
            }

            return true;
        }

        async function removeTramitePerfil(){
            let oParam = {
                l102_codigo: document.getElementById('l102_codigo_modal').value
            };

            await fetchData('<?= route('perfilAprovacaoSolicitacaoCompras.destroy') ?>', 'POST', oParam)
                .then(response => response.json())
                .then(data => {
                    if(data.success){
                        createToast('<?= StringHelper::convertToUtf8('Perfil removido com sucesso!') ?>', 'success', 3000);
                        refreshGridTramitePerfil();
                    } else {
                        createToast(data.message, 'danger', 3000);
                    }

                    limparDadosTramitePerfil();
                })
                .catch(error => {
                    limparDadosTramitePerfil();
                    createToast('<?= StringHelper::convertToUtf8('Erro ao remover perfil.') ?>', 'danger', 3000);
                });

            closeModal('deleteTramitePerfilModal');
        }

        limparDadosTramitePerfil();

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
</body>
</html>