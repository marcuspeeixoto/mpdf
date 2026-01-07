<?php
    use App\Services\Licitacao\Sicom\StringService;
    use App\Support\String\StringHelper;

    require_once("libs/renderComponents/index.php");
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <title>E-Cidade Contass - <?= StringHelper::convertToUtf8('Anular Licitações') ?></title>
    <meta charset="ISO-8859-1">
    <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <link rel="stylesheet" href="<?= $basePath ?>/public/assets/css/lic_fasedelance.css">
    <script type="text/javascript" src="<?= $basePath ?>/public/assets/js/scripts.js"></script>
</head>

<style>
    .custom-textarea-class{
        width: 100%;
    }

    #btnUploadDocumentoAnulacao{
        width: 100%;
        padding: 8px 20px;
        margin-top: 0px;
    }

    #btnSalvarDocumentoAnulacao, #btnSalvarDocumentoAnulacao{
        margin-top: 1.6em;
    }

    :root{
      --border-color: #d0d0d0;
      --head-bg: #f2f2f2; /* tom de cinza claro */
      --cell-padding: 12px 16px;
      --radius: 5px;
    }

    /* Container para controle de overflow e responsividade */
    .table-wrap{
      width: 100%;
      overflow-x: auto; /* evita corte em telas pequenas */
    }

    .table{
      width: 100%;
      border-collapse: separate; /* importante para manter só borda externa */
      border-spacing: 0;          /* sem espaçamento interno */
      border: 1px solid var(--border-color); /* borda externa única */
      border-radius: var(--radius);
      overflow: hidden; /* faz o rounding funcionar em conjunto com a borda */
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      text-align: left;
    }

    .table thead th{
      background: var(--head-bg);
      padding: var(--cell-padding);
      font-weight: 600;
      font-size: 13px;
      text-transform: uppercase;
      color: #666;
    }

    .table thead th:first-child {
      border-top-left-radius: var(--radius);
    }

    .table thead th:last-child {
      border-top-right-radius: var(--radius);
    }

    .table tbody td{
      padding: var(--cell-padding);
      border: none; /* sem bordas internas */
      vertical-align: middle;
      font-size: 13px;
    }

    .table tbody tr + tr td {
      border-top: 1px solid rgba(0,0,0,0.04);
    }
    .table td {
      word-break: break-word;
    }
    .table tbody tr:focus-within {
      outline: 2px dashed rgba(0,120,215,0.25);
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

    <div class="container" style="position: relative;">
        <div class="row">
            <div class="col-12">
                <div class="divider-row">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Dados da Anulação') ?></span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'l11_sequencial',
                    'placeholder' => '',
                    'name' => 'l11_sequencial',
                    'label' => StringHelper::convertToUtf8('Código:'),
                    'disabled' => true,
                ]) ?>
            </div>
            <div id="containAnchorCgm" class="col xs-12 sm-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/text/anchorWithSearch', [
                    'id'                  => 'l11_liclicita',
                    'idModal'             => 'modalSearchLicitacoes',
                    'idGrid'              => 'SearchLicitacoes',
                    'placeholder'         => StringHelper::convertToUtf8('Selecione a licitação'),
                    'label'               => StringHelper::convertToUtf8('Licitação:'),
                    'size'                => 'md',
                    'delay'               => 500,
                    'inputChangeFunction' => 'licitacaoSearchByNumber'
                ]) ?>
            </div>
            <?php $component->render('modais/simpleModal/startModal', [
                'id' => 'modalSearchLicitacoes',
                'size' => 'full'
            ], true); ?>
                <div style="margin-top: 40px;"></div>
                <?php $component->render('tables/gridJs/serverSideGrid', [
                    'id'                     => 'SearchLicitacoes',
                    'columns'                => $columnsLicitacao,
                    'apiUrl'                 => route('datagrid.getLicitacoes'),
                    'perPage'                => 10,
                    'search'                 => true,
                    'sort'                   => true,
                    'fixedHeader'            => true,
                    'rowDoubleClick'         => true,
                    'rowDoubleClickFunction' => 'loadLicitacaoData',
                ]); ?>
            <?php $component->render('modais/simpleModal/endModal', [], true); ?>
            <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'l20_edital',
                    'placeholder' => '',
                    'name' => 'l20_edital',
                    'label' => StringHelper::convertToUtf8('Processo:'),
                    'disabled' => true,
                ]) ?>
            </div>
            <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'l20_anousu',
                    'placeholder' => '',
                    'name' => 'l20_anousu',
                    'label' => StringHelper::convertToUtf8('Exercício:'),
                    'disabled' => true,
                ]) ?>
            </div>
            <div class="col xs-12 sm-12 md-4 lg-4 xl-4">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'l03_descr',
                    'placeholder' => '',
                    'name' => 'l03_descr',
                    'label' => StringHelper::convertToUtf8('Modalidade:'),
                    'disabled' => true,
                ]) ?>
            </div>
        </div>
        <div class="row">
            <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'l20_numero',
                    'placeholder' => '',
                    'name' => 'l20_numero',
                    'label' => StringHelper::convertToUtf8('Numeração:'),
                    'disabled' => true,
                ]) ?>
            </div>
            <div class="col xs-12 sm-12 md-2 lg-2 xl-2">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'l20_nroedital',
                    'placeholder' => '',
                    'name' => 'l20_nroedital',
                    'label' => StringHelper::convertToUtf8('Edital:'),
                    'disabled' => true,
                ]) ?>
            </div>
            <div class="col xs-12 sm-12 md-8 lg-8 xl-8">
                <?php $component->render('inputs/text/simple', [
                    'id' => 'l20_objeto_full',
                    'placeholder' => '',
                    'name' => 'l20_objeto_full',
                    'label' => StringHelper::convertToUtf8('Objeto:'),
                    'disabled' => true,
                ]) ?>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <?php $component->render('inputs/textarea/simple', [
                    'id' => 'l11_obs',
                    'name' => 'l11_obs',
                    'label' => StringHelper::convertToUtf8('Descrição do Motivo:'),
                    'class' => 'custom-textarea-class',
                    'rows' => 5,
                    'disabled' => false,
                    'placeholder' => StringHelper::convertToUtf8('Digite o motivo da anulação aqui...'),
                ]) ?>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'salvarDadosAnularLicitacao',
                'designButton' => 'success',
                'message' => 'Salvar',
                'onclick' => "salvarDadosAnularLicitacao()",
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'limparDadosAnularLicitacao',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Limpar'),
                'onclick' => "limparDadosAnularLicitacao()",
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'openModalAnexosLicSituacao',
                'designButton' => 'info',
                'message' => StringHelper::convertToUtf8('Anexar Documento'),
                'onclick' => "openModalAnexosLicSituacao()",
                'disabled' => true
            ]); ?>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="divider-row" style="margin-bottom: 10px;">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Anulações') ?></span>
                </div>
            </div>
        </div>

        <?php $component->render('tables/gridJs/serverSideGrid', [
            'id'                         => 'ListaAnulacoes',
            'emptyTableFirstLoadMessage' => 'Ops, nenhuma anulação encontrada.',
            'columns'                    => $columns,
            'apiUrl'                     => route('datagrid.getAnulacoes'),
            'perPage'                    => 15,
            'search'                     => true,
            'sort'                       => true,
            'fixedHeader'                => true,
            'rowDoubleClick'             => true,
            'rowDoubleClickFunction'     => 'editAnulacao',
            'deleteFunction'             => 'deleteAnulacao',
        ]); ?>
    </div>

    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Anulação'),
        'id' => 'dialogoAnulacao',
        'size' => 'sm'
    ], true); ?>
        <div class="row">
            <div class="col-12" style="text-align: center;">
                <i class="icon exclamation-triangle warning" style="margin: 0px; width: 60px; height: 60px;"></i>
            </div>
            <div id="contentDialogoAnulacao" class="col-12"></div>
        </div>
        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id'           => 'aceiteDialogoAnulacaoModal',
                'designButton' => 'success',
                'message'      => 'Sim, continuar!',
                'onclick'      => ""
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id'           => 'cancelarDialogoAnulacaoModal',
                'designButton' => 'danger',
                'message'      => StringHelper::convertToUtf8('Cancelar'),
                'onclick'      => "closeModal(`dialogoAnulacao`)"
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>
    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Justificativa Para Cancelamento da Anulação'),
        'id' => 'justificativaCancelamentoAnulacao',
        'size' => 'md'
    ], true); ?>
        <input type="hidden" name="l11_sequecial_cancelamento" id="l11_sequecial_cancelamento">
        <div class="row">
            <div class="col-12">
                <?php $component->render('inputs/textarea/simple', [
                    'id' => 'inputJustificativaCancelamentoAnulacao',
                    'placeholder' => StringHelper::convertToUtf8('Informe a justificativa'),
                    'label' => '',
                    'name' => 'inputJustificativaCancelamentoAnulacao',
                    'inputClass' => 'custom-textarea-class',
                    'value' => '',
                ]) ?>
            </div>
        </div>
        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'salvarJustificativaCancelamentoAnulacaoModal',
                'designButton' => 'success',
                'message' => 'Salvar',
                'onclick' => "salvarJustificativaCancelamentoAnulacao()"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'cancelarJustificativaCancelamentoAnulacaoModal',
                'designButton' => 'danger',
                'message' => StringHelper::convertToUtf8('Cancelar'),
                'onclick' => "closeModal(`justificativaCancelamentoAnulacao`)"
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Anexos da Anulação'),
        'id' => 'anexosAnulacao',
        'size' => 'lg'
    ], true); ?>
        <div class="row">
            <div class="col-12">
                <div class="divider-row">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Documentos') ?></span>
                </div>
            </div>
        </div>
        <div class="row" style="margin-top: 10px; margin-bottom: 5px;">
            <div class="col-12">
                <div class="row" style="align-items: flex-end;">
                    <div class="col xs-12 sm-12 md-3 lg-3 xl-3" style="margin-right: 15px;">
                        <?php $component->render('buttons/solid', [
                            'id' => 'btnUploadDocumentoAnulacao',
                            'designButton' => 'info',
                            'message' => '<i class="icon arrow-up-tray-white" style="margin-right: 5px;"></i> ' . StringHelper::convertToUtf8('Selecionar Arquivo'),
                            'onclick' => "document.getElementById('inputFileDocumentoAnulacao').click()",
                        ]); ?>
                        <input type="file"
                               id="inputFileDocumentoAnulacao"
                               name="inputFileDocumentoAnulacao"
                               style="display: none;"
                               accept=".pdf"
                               onchange="handleFileSelectAnulacao(this)">
                    </div>
                    <div class="col xs-12 sm-12 md-9 lg-9 xl-9">
                        <?php $component->render('inputs/text/simple', [
                            'id' => 'inputNomeArquivoAnulacao',
                            'placeholder' => StringHelper::convertToUtf8('Nenhum arquivo selecionado'),
                            'name' => 'inputNomeArquivoAnulacao',
                            'label' => '',
                            'disabled' => true,
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" style="margin-bottom: 10px;">
            <div class="col xs-12 sm-12 md-10 lg-10 xl-10">
                <?php $component->render('inputs/selects/choices/simple', [
                    'id' => 'selectTipoDocumentoAnulacao',
                    'name' => 'selectTipoDocumentoAnulacao',
                    'label' => StringHelper::convertToUtf8('Tipo do Documento:'),
                    'startIndex' => 1,
                    'options' => $tipoAnexos,
                    'selected' => array_key_first($tipoAnexos)
                ]) ?>
            </div>
            <div class="col xs-12 sm-12 md-1 lg-1 xl-1">
                <?php $component->render('buttons/solid', [
                    'id' => 'btnSalvarDocumentoAnulacao',
                    'designButton' => 'success',
                    'message' => StringHelper::convertToUtf8('Salvar'),
                    'onclick' => "salvarDocumentoAnulacao()",
                ]); ?>
            </div>
            <div class="col xs-12 sm-12 md-1 lg-1 xl-1">
                <?php $component->render('buttons/solid', [
                    'id' => 'btnSalvarDocumentoAnulacao',
                    'designButton' => 'danger',
                    'message' => StringHelper::convertToUtf8('Limpar'),
                    'onclick' => "limparDocumentoAnulacao()",
                ]); ?>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="divider-row">
                    <span class="divider-label"><?= StringHelper::convertToUtf8('Documentos Anexos') ?></span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <table class="table">
                    <thead>
                        <tr>
                            <th width="50%"><?= StringHelper::convertToUtf8('Anexo') ?></th>
                            <th>Tipo</th>
                            <th width="120px" style="text-align: center;"><?= StringHelper::convertToUtf8('Ações') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="3" style="text-align: center;">Ops, nenhum anexo foi encontrado</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>
    
    <?php $component->render('modais/simpleModal/startModal', [
        'title' => StringHelper::convertToUtf8('Anexo Anulação'),
        'id' => 'dialogoAnexoAnulacao',
        'size' => 'sm'
    ], true); ?>
        <div class="row">
            <div class="col-12" style="text-align: center;">
                <i class="icon exclamation-triangle warning" style="margin: 0px; width: 60px; height: 60px;"></i>
            </div>
            <div id="contentDialogoAnexoAnulacao" class="col-12"></div>
        </div>
        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id'           => 'aceiteDialogoAnexoAnulacaoModal',
                'designButton' => 'success',
                'message'      => 'Sim, continuar!',
                'onclick'      => ""
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id'           => 'cancelarDialogoAnexoAnulacaoModal',
                'designButton' => 'danger',
                'message'      => StringHelper::convertToUtf8('Cancelar'),
                'onclick'      => "closeModal(`dialogoAnexoAnulacao`)"
            ]); ?>
        </div>
    <?php $component->render('modais/simpleModal/endModal', [], true); ?>
    <?= $component->render('loading', ['id' => 'loadingAnulacao', 'show' => false ]); ?>
    <?= $component->render('tooltip/default', ['id' => 'tooltipDescricao']) ?>
</body>

<script>
    let filesAnulacao = {};
    const tipoAnexos = JSON.parse('<?= json_encode($tipoAnexos) ?>');
    const maxInputFile = 1;
    const wrappers = document.querySelectorAll('#ListaAnulacoes');
    const observer = new MutationObserver(() => {
        document.querySelectorAll('.content-cell-objeto, .content-cell-modalidade').forEach(cell => {
            const p = cell.querySelector('p');
            const span = cell.querySelector('span');

            const pId = p ? p.id : null;
            const spanId = span ? span.id : null;

            if(pId && spanId){
                createTooltiptooltipDescricao(pId, spanId, { position: 'bottom' });
            }
        });
    });
    
    wrappers.forEach(wrapper => {
        observer.observe(wrapper, { childList: true, subtree: true });
    })
    
    function toggleLoading(show = true){
        const loadingElement = document.getElementById('loadingAnulacao');
        if(show){
            loadingElement.style.display = 'flex';
        } else {
            loadingElement.style.display = 'none';
        }
    }

    function loadLicitacaoData(row){
        const liclicita = row._cells[0].data;
        const processo = row._cells[1].data;
        const exercicio = row._cells[2].data;
        const modalidade = row._cells[3].data;
        const numeracao = row._cells[4].data;
        const edital = row._cells[5].data;
        const objeto = row._cells[6].data;

        document.getElementById('l11_liclicita').value = liclicita;
        document.getElementById('l20_edital').value = processo;
        document.getElementById('l20_anousu').value = exercicio;
        document.getElementById('l03_descr').value = modalidade;
        document.getElementById('l20_numero').value = numeracao;
        document.getElementById('l20_nroedital').value = edital;
        document.getElementById('l20_objeto_full').value = objeto;
        toggleAnexarDocumentos(false);

        closeModal('modalSearchLicitacoes');
    }

    async function licitacaoSearchByNumber(licitacao){
        if(!licitacao){
            document.getElementById('l11_liclicita').value = '';
            document.getElementById('l20_edital').value = '';
            document.getElementById('l20_anousu').value = '';
            document.getElementById('l03_descr').value = '';
            document.getElementById('l20_numero').value = '';
            document.getElementById('l20_nroedital').value = '';
            document.getElementById('l20_objeto_full').value = '';
            toggleAnexarDocumentos()
            return false;
        }

        await fetchData(`<?= route('Licitacoes.get') ?>?licitacao=${licitacao}`)
            .then(response => response.json())
            .then(data => {
                if(!data.success){
                    createToast(data.message, 'danger', 3000);
                    cleanInputLicitacao();
                    toggleAnexarDocumentos();
                    return false;
                }

                const licitacao = data.data;

                document.getElementById('l11_liclicita').value = licitacao.l20_codigo;
                document.getElementById('l20_edital').value = licitacao.l20_edital;
                document.getElementById('l20_anousu').value = licitacao.l20_anousu;
                document.getElementById('l03_descr').value = licitacao.modalidade;
                document.getElementById('l20_numero').value = licitacao.l20_numero;
                document.getElementById('l20_nroedital').value = licitacao.l20_nroedital;
                document.getElementById('l20_objeto_full').value = licitacao.l20_objeto;
                toggleAnexarDocumentos(false)
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao buscar a licitação.') ?>', 'danger', 3000);
                cleanInputLicitacao();
            });
    }

    function cleanInputLicitacao(){
        document.getElementById('l11_liclicita').value = '';
        document.getElementById('l20_edital').value = '';
        document.getElementById('l20_anousu').value = '';
        document.getElementById('l03_descr').value = '';
        document.getElementById('l20_numero').value = '';
        document.getElementById('l20_nroedital').value = '';
        document.getElementById('l20_objeto_full').value = '';
    }

    function limparDadosAnularLicitacao(){
        cleanInputLicitacao();
        document.getElementById('l11_sequencial').value = '';
        document.getElementById('l11_obs').value = '';
        document.getElementById('l11_liclicita').disabled = false;
        document.getElementById('l11_obs').disabled = false;

        document.getElementById('salvarDadosAnularLicitacao').disabled = false;
        toggleAnexarDocumentos();
    
        filesAnulacao = {};
        loadAnexosAnulacao();
    }

    function salvarDadosAnularLicitacao(){
    
        if(!validateSave()){
            return false;
        }

        toggleLoading(true);
        
        if(document.getElementById('l11_sequencial').value){
            updateAnulacao();
            return;
        }

        createAnulacao();
    }

    async function updateAnulacao(){
        const l11_liclicita = document.getElementById('l11_liclicita').value;
        const l11_obs = document.getElementById('l11_obs').value;
        const l11_sequencial = document.getElementById('l11_sequencial').value;

        let oParam = {
            l11_sequencial,
            l20_codigo: l11_liclicita,
            l11_obs
        };

        await fetchData('<?= route('AnularLicitacoes.update') ?>', 'POST', oParam)
            .then(response => response.json())
            .then(data => {
                if(!data.success){
                    createToast(data.message, 'danger', 3000);
                    return false;
                }

                createToast('<?= StringHelper::convertToUtf8('Anulação atualizada com sucesso.') ?>', 'success', 3000);
                limparDadosAnularLicitacao();
                refreshGridListaAnulacoes();
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao atualizar a anulação.') ?>', 'danger', 3000);
            })
            .finally(() => {
                toggleLoading(false);
            });
    }

    async function createAnulacao(){
        const l11_liclicita = document.getElementById('l11_liclicita').value;
        const l11_obs = document.getElementById('l11_obs').value;

       const formData = new FormData();
        formData.append('l20_codigo', l11_liclicita);
        formData.append('l11_obs', l11_obs);
        Object.keys(filesAnulacao).forEach(key => {
            const anexo = filesAnulacao[key];
            formData.append('arquivo[]', anexo.arquivo, anexo.nomeDocumento);
            formData.append(`metadados[${key}]`, anexo.tipoDocumento)
        });

        await fetchData('<?= route('AnularLicitacoes.store') ?>', 'POST', formData)
            .then(response => response.json())
            .then(data => {
                if(!data.success){
                    createToast(data.message, 'danger', 3000);
                    return false;
                }

                createToast('<?= StringHelper::convertToUtf8('Anulação criada com sucesso.') ?>', 'success', 3000);
                limparDadosAnularLicitacao();
                refreshGridListaAnulacoes();
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao criar a anulação.') ?>', 'danger', 3000);
            }).finally(() => {
                toggleLoading(false);
            });
    }

    function validateSave(){
        const l11_liclicita = document.getElementById('l11_liclicita').value;
        const l11_obs = document.getElementById('l11_obs').value;

        if(!l11_liclicita){
            createToast('<?= StringHelper::convertToUtf8('Por favor, selecione a licitação.') ?>', 'warning', 3000);
            return false;
        }

        if(!l11_obs){
            createToast('<?= StringHelper::convertToUtf8('Por favor, informe o motivo da anulação.') ?>', 'warning', 3000);
            return false;
        }

        if(l11_obs.length < 10){
            createToast('<?= StringHelper::convertToUtf8('O motivo da anulação deve ter no mínimo 10 caracteres.') ?>', 'warning', 3000);
            return false;
        }

        if(l11_obs.length > 3000){
            createToast('<?= StringHelper::convertToUtf8('O motivo da anulação deve ter no máximo 3000 caracteres.') ?>', 'warning', 3000);
            return false;
        }
        
        if(Object.keys(filesAnulacao).length <= 0){
            createToast('<?= StringHelper::convertToUtf8('Por favor, informe o anexo.') ?>', 'warning', 3000);
            return false;
        }

        return true;
    }

    async function editAnulacao(row){
        const l11_sequencial = row._cells[0].data;
        
        filesAnulacao = {};
        limparDadosAnularLicitacao();
        loadAnexosAnulacao();
        toggleLoading(true);

        await fetchData('<?= route('AnularLicitacoes.get') ?>?l11_sequencial=' + l11_sequencial)
            .then(response => response.json())
            .then(data => {
                if(!data.success){
                    createToast(data.message, 'danger', 3000);
                    return false;
                }

                const anulacao = data.data;

                document.getElementById('l11_sequencial').value = anulacao.l11_sequencial;
                document.getElementById('l11_liclicita').value = anulacao.l20_codigo;
                document.getElementById('l20_edital').value = anulacao.l20_edital;
                document.getElementById('l20_anousu').value = anulacao.l20_anousu;
                document.getElementById('l03_descr').value = anulacao.modalidade;
                document.getElementById('l20_numero').value = anulacao.l20_numero;
                document.getElementById('l20_nroedital').value = anulacao.l20_nroedital;
                document.getElementById('l20_objeto_full').value = anulacao.l20_objeto;
                document.getElementById('l11_obs').value = anulacao.l11_obs;

                document.getElementById('l11_liclicita').disabled = true;
                document.getElementById('l11_obs').disabled = true;

                document.getElementById('salvarDadosAnularLicitacao').disabled = true;
                toggleAnexarDocumentos(false);
            })
            .catch(error => {
                console.log(error);
                createToast('<?= StringHelper::convertToUtf8('Erro ao buscar a anulação.') ?>', 'danger', 3000);
            }).finally(() => {
                toggleLoading(false);
            });
    }

    function deleteAnulacao(row){
        const l11_sequencial = row._cells[0].data;

        document.getElementById('contentDialogoAnulacao').innerHTML = `
            <p><?= StringHelper::convertToUtf8('Tem certeza que deseja cancelar a anulação') ?> <strong>${l11_sequencial}</strong>?</p>
            <p><?= StringHelper::convertToUtf8('Esta ação não poderá ser desfeita!') ?></p>
        `;

        document.getElementById('aceiteDialogoAnulacaoModal').onclick = function(){
            cancelarAnulacao(l11_sequencial);
            closeModal('dialogoAnulacao');
        }

        openModal('dialogoAnulacao');
    }

    function cancelarAnulacao(l11_sequencial){
        document.getElementById('l11_sequecial_cancelamento').value = l11_sequencial;
        document.getElementById('inputJustificativaCancelamentoAnulacao').value = '';
        openModal('justificativaCancelamentoAnulacao');
    }

    async function salvarJustificativaCancelamentoAnulacao(){
        const l11_sequencial = document.getElementById('l11_sequecial_cancelamento').value;
        const justificativa = document.getElementById('inputJustificativaCancelamentoAnulacao').value;

        if(!justificativa){
            createToast('<?= StringHelper::convertToUtf8('Por favor, informe a justificativa para o cancelamento da anulação.') ?>', 'warning', 3000);
            return false;
        }

        if(justificativa.length < 10){
            createToast('<?= StringHelper::convertToUtf8('A justificativa deve ter no mínimo 10 caracteres.') ?>', 'warning', 3000);
            return false;
        }

        if(justificativa.length > 3000){
            createToast('<?= StringHelper::convertToUtf8('A justificativa deve ter no máximo 3000 caracteres.') ?>', 'warning', 3000);
            return false;
        }
        
        toggleLoading(true);

        let oParam = {
            l11_sequencial,
            l11_obs: justificativa
        };

        await fetchData('<?= route('AnularLicitacoes.delete') ?>', 'POST', oParam)
            .then(response => response.json())
            .then(data => {
                if(!data.success){
                    createToast(data.message, 'danger', 3000);
                    return false;
                }

                createToast('<?= StringHelper::convertToUtf8('Anulação cancelada com sucesso.') ?>', 'success', 3000);
                limparDadosAnularLicitacao();
                refreshGridListaAnulacoes();
                closeModal('justificativaCancelamentoAnulacao');
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao cancelar a anulação.') ?>', 'danger', 3000);
            }).finally(() => {
                toggleLoading(false);
            });
    }
    
    async function loadAnexosAnulacao(){
        const l20_codigo = document.getElementById('l11_liclicita').value;
        
        if(Object.keys(filesAnulacao).length){
            let tabelaAnexosHtml = '';

            Object.keys(filesAnulacao).forEach(key => {
                const anexo = filesAnulacao[key];
                tabelaAnexosHtml += `
                    <tr>
                        <td>${anexo.nomeDocumento}</td>
                        <td>${anexo.tipoDescricao}</td>
                        <td style="display: flex;flex-wrap: wrap; gap: 5px; justify-content: center;">
                            <button class="btn-SG136 solid-SG136 danger-SG136 sm-SG136" onclick="deleteAnexoAnulacaoLocal('${key}')">
                                <i class="icon trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            document.querySelector('#anexosAnulacao table tbody').innerHTML = tabelaAnexosHtml;
            
            checkAddMoreFiles();
            return false;
        }
        
        if(!l20_codigo){
            document.querySelector('#anexosAnulacao table tbody').innerHTML = `
                <tr>
                    <td colspan="3" style="text-align: center;">Ops, nenhum anexo foi encontrado</td>
                </tr>
            `;
            
            checkAddMoreFiles();
            return false;
        }

        await fetchData('<?= route('AnularLicitacoes.getAnexos') ?>?l20_codigo=' + l20_codigo)
            .then(response => response.json())
            .then(data => {
                if(!data.success){
                    createToast(data.message, 'danger', 3000);
                    return false;
                }

                const anexos = data.data;
                let tabelaAnexosHtml = '';

                if(anexos.length === 0){
                    tabelaAnexosHtml = `
                        <tr>
                            <td colspan="3" style="text-align: center;">Ops, nenhum anexo foi encontrado</td>
                        </tr>
                    `;
                } else {
                    anexos.forEach(function(anexo, key) {
                        tabelaAnexosHtml += `
                            <tr>
                                <td>${anexo.l216_nomedocumento}</td>
                                <td>${anexo.l213_descricao}</td>
                                <td style="display: flex;flex-wrap: wrap; gap: 5px; justify-content: center;">
                                    <button class="btn-SG136 solid-SG136 success-SG136 sm-SG136" onclick="downloadAnexoAnulacao('${anexo.l216_sequencial}')">
                                        <i class="icon arrow-down-tray white"></i>
                                    </button>
                                    <button class="btn-SG136 solid-SG136 danger-SG136 sm-SG136" onclick="deleteAnexoAnulacao('${anexo.l216_sequencial}', '${anexo.l216_nomedocumento}')">
                                        <i class="icon trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;

                        filesAnulacao[anexo.l216_nomedocumento] = {
                            nomeDocumento: anexo.l216_nomedocumento,
                            tipoDocumento: anexo.l213_sequencial,
                            tipoDescricao: anexo.l213_descricao
                        };
                    });
                }

                document.querySelector('#anexosAnulacao table tbody').innerHTML = tabelaAnexosHtml;
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao buscar os anexos.') ?>', 'danger', 3000);
            }).finally(() => {
                checkAddMoreFiles();
            });
    }

    async function openModalAnexosLicSituacao(){
        await loadAnexosAnulacao();
        openModal('anexosAnulacao');
    }

    function handleFileSelectAnulacao(input) {
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            document.getElementById('inputNomeArquivoAnulacao').value = fileName;
        } else {
            document.getElementById('inputNomeArquivoAnulacao').value = '';
        }
    }

    function limparDocumentoAnulacao() {
        const fileInput = document.getElementById('inputFileDocumentoAnulacao');
        fileInput.value = '';
        document.getElementById('inputNomeArquivoAnulacao').value = '';
        // resetSelectToDefault_selectTipoDocumentoAnulacao();
    }

    async function salvarDocumentoAnulacao(){
        const fileInput = document.getElementById('inputFileDocumentoAnulacao');
        const tipoDocumento =getSelectValues_selectTipoDocumentoAnulacao();
        const l20_codigo = document.getElementById('l11_liclicita').value;
        const l11_sequencial = document.getElementById('l11_sequencial').value;

        if(!fileInput.files || !fileInput.files[0]){
            createToast('<?= StringHelper::convertToUtf8('Por favor, selecione um arquivo.') ?>', 'warning', 3000);
            return false;
        }

        if(!tipoDocumento){
            createToast('<?= StringHelper::convertToUtf8('Por favor, selecione o tipo do documento.') ?>', 'warning', 3000);
            return false;
        }
        
        if(!l11_sequencial){
            const nameFile = fileInput.files[0].name;
            const tipo = tipoAnexos[tipoDocumento] || '';

            filesAnulacao[nameFile] = {
                nomeDocumento: nameFile,
                tipoDocumento: tipoDocumento,
                tipoDescricao: tipo,
                arquivo: fileInput.files[0]
            };
            
            limparDocumentoAnulacao();
            loadAnexosAnulacao();
            return false;
        }
        
        toggleLoading(true);

        const formData = new FormData();
        formData.append('arquivo', fileInput.files[0]);
        formData.append('tipo_documento', tipoDocumento);
        formData.append('l20_codigo', l20_codigo);

        await fetchData('<?= route('AnularLicitacoes.uploadAnexo') ?>', 'POST', formData)
            .then(response => response.json())
            .then(data => {
                if(!data.success){
                    createToast(data.message, 'danger', 3000);
                    return false;
                }

                createToast('<?= StringHelper::convertToUtf8('Documento salvo com sucesso!') ?>', 'success', 3000);
                limparDocumentoAnulacao();
                loadAnexosAnulacao();
            })
            .catch(error => {
                createToast('<?= StringHelper::convertToUtf8('Erro ao salvar o documento.') ?>', 'danger', 3000);
            }).finally(() => {
                toggleLoading(false);
            });
    }
    
    async function downloadAnexoAnulacao(l216_sequencial) {
        toggleLoading(true);
        try {
            const response = await fetch("<?= route('AnularLicitacoes.downloadAnexo') ?>?l216_sequencial=" + l216_sequencial);

            if (!response.ok) {
                createToast('Falha no download.', 'danger', 3000);
                return;
            }

            const blob = await response.blob();

            const disposition = response.headers.get("Content-Disposition");
            let filename = "arquivo.bin";

            if (disposition && disposition.includes("filename=")) {
                filename = disposition.split("filename=")[1].replace(/"/g, "");
            }

            const url = window.URL.createObjectURL(blob);

            const a = document.createElement("a");
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();

            a.remove();
            window.URL.revokeObjectURL(url);

            createToast('Download realizado com sucesso!', 'success', 3000);

        } catch (error) {
            console.log(error);
            createToast('Erro ao realizar o download do documento.', 'danger', 3000);
        } finally {
            toggleLoading(false);
        }
    }
    
    async function deleteAnexoAnulacao(l216_sequencial, l216_nomedocumento) {
        document.getElementById('contentDialogoAnexoAnulacao').innerHTML = `
            <p><?= StringHelper::convertToUtf8('Tem certeza que deseja remover o anexo') ?> <strong>${l216_nomedocumento}</strong>?</p>
            <p><?= StringHelper::convertToUtf8('Esta ação não poderá ser desfeita!') ?></p>
        `;
        
        document.getElementById('aceiteDialogoAnexoAnulacaoModal').onclick = async function(){
            await removerAnexo(l216_sequencial);
            await deleteAnexoAnulacaoLocal(l216_nomedocumento);
            closeModal('dialogoAnexoAnulacao');
        }

        openModal('dialogoAnexoAnulacao');
        
    }
    
    function deleteAnexoAnulacaoLocal(key) { 
        delete filesAnulacao[key];
        loadAnexosAnulacao();
    }

    async function removerAnexo(l216_sequencial){
        toggleLoading(true);
        try {
            const response = await fetch("<?= route('AnularLicitacoes.deleteAnexo') ?>?l216_sequencial=" + l216_sequencial);

            if (!response.ok) {
                createToast('Falha ao remover o arquivo.', 'danger', 3000);
                return;
            }

            createToast('Arquivo removido com sucesso!', 'success', 3000);
        } catch (error) {
            console.log(error);
            createToast('Erro ao realizar o download do documento.', 'danger', 3000);
        } finally {
            toggleLoading(false);
        }
    }
    
    function checkAddMoreFiles(){
        if(Object.keys(filesAnulacao).length >= maxInputFile){
            document.getElementById('btnUploadDocumentoAnulacao').disabled = true;
            document.getElementById('btnUploadDocumentoAnulacao').classList.add('disabled');
        } else {
            document.getElementById('btnUploadDocumentoAnulacao').disabled = false;
            document.getElementById('btnUploadDocumentoAnulacao').classList.remove('disabled');
        }
    }
    
    function toggleAnexarDocumentos(disabled = true){
        document.getElementById('openModalAnexosLicSituacao').disabled = disabled
        if(disabled){
            document.getElementById('openModalAnexosLicSituacao').classList.add('disabled');
        } else {
            document.getElementById('openModalAnexosLicSituacao').classList.remove('disabled');
        }
    }

    async function fetchData(endpoint, method = 'GET', body = null) {
        try {
            const options = {
                method,
                headers: {}
            };

            if (body instanceof FormData) {
                options.body = body;
            } else if (body) {
                options.headers['Content-Type'] = 'application/json';
                options.body = JSON.stringify(body);
            }

            const response = await fetch(endpoint, options);
            return response;

        } catch (error) {
            console.error(`Erro em ${endpoint}:`, error);
            throw error;
        }
    }

</script>

</html>
