<?php
    use App\Support\String\StringHelper;
    require_once("libs/renderComponents/index.php");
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
        'id' => 'situacaoFornecedor',
        'size' => 'lg',
    ], true); ?>

    <div class="row">
        <div class="col-12">
            <div class="divider-row">
                <span class="divider-label"><?= StringHelper::convertToUtf8('Dê um duplo clique para selecionar o participante') ?></span>
            </div>
        </div>

        <div class="col-12">
            <?php $component->render('tables/gridJs/serverSideLegacy', [
                'id' => 'fornecedores0789676815502',
                'emptyTableFirstLoadMessage' => 'Para exibir os itens da licitação, selecione uma licitação.',
                'search' => true,
                'sort' => true,
                'fixedHeader' => true,
                'rowDoubleClick' => true,
                'rowDoubleClickFunction' => 'situacoesDoParticipante',
            ]); ?>
        </div>
    </div>

    <div class="row d-none" id="situacoesDoParticipante">
        <div class="col-12">
            <div class="divider-row">
                <span class="divider-label">Dados do Participante</span>
            </div>
        </div>

        <input type="hidden" id="idsStatusItem">

        <div id="situacaoFornecedorCodigoDiv" class="col xs-12 sm-12 md-12 lg-4 xl-3">
            <?php $component->render('inputs/text/simple', [
                'id' => 'fornecedorCodigoLic',
                'placeholder' => StringHelper::convertToUtf8('Código do Fornecedor'),
                'label' => StringHelper::convertToUtf8('Código'),
                'size' => 'md',
                'disabled' => true,
            ]) ?>
        </div>

        <div id="situacaoFornecedorRazaoSocialDiv" class="col xs-12 sm-12 md-12 lg-8 xl-9">
            <?php $component->render('inputs/text/simple', [
                'id' => 'fornecedorRazaoSocialLic',
                'placeholder' => StringHelper::convertToUtf8('Razão Social'),
                'label' => StringHelper::convertToUtf8('Razão Social'),
                'size' => 'md',
                'disabled' => true,
            ]) ?>
        </div>

        <div id="situacaoFornecedorCnpjDiv" class="col xs-12 sm-12 md-12 lg-12 xl-12">
            <?php $component->render('inputs/text/simple', [
                'id' => 'fornecedorCnpjLic',
                'placeholder' => StringHelper::convertToUtf8('Cnpj'),
                'label' => StringHelper::convertToUtf8('CNPJ'),
                'size' => 'md',
                'disabled' => true,
            ]) ?>
        </div>

        <div class="col-12">
            <?php $component->render('inputs/selects/choices/simple', [
                'id' => 'fornecedorStatusLic',
                'name' => 'categorias',
                'label' => StringHelper::convertToUtf8('Situação:'),
                'size' => 'md',
                'options' => $statusFornecedoresLabels,
            ]) ?>
        </div>

        <div class="col-12">
            <?php $component->render('inputs/textarea/simple', [
                'id' => 'fornecedorMotivoLic',
                'placeholder' => 'Motivo do processo...',
                'label' => 'Motivo',
                'name' => 'motivo',
                'size' => 'md',
            ]) ?>
        </div>

        <div class="col-12" style="display: flex; justify-content: center;">
            <?php $component->render('buttons/solid', [
                'id' => 'btnAlterarSituacaoDoFornecedorLic',
                'designButton' => 'success',
                'message' => 'Salvar',
                'onclick' => 'alterarSituacaoDoFornecedorLic()'
            ]); ?>
        </div>
    </div>

    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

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

    <!-- Alerta de confirmação para limpar lances -->
    <?php $component->render('modais/simpleModal/startModal', [
        'id' => 'limparLancesAlerta',
        'size' => 'sm',
    ], true); ?>

    <div class="row">
        <div class="col-12" style="display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 15px; color: gray;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 70px; color: #dc3545;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>

            <p style="font-size: 1.3rem; text-align: center; margin: 0px; width: 90%;">
                Tem certeza de que deseja apagar os registros dos lances do Julgamento?
            </p>

            <div style="display: flex;">
                <?php $component->render('buttons/solid', [
                    'designButton' => 'danger',
                    'onclick' => 'limparLancesAlerta()',
                    'message' => StringHelper::convertToUtf8('Sim, limpar lances')
                ]); ?>

                <?php $component->render('buttons/solid', [
                    'onclick' => 'closeModal(`limparLancesAlerta`)',
                    'message' => StringHelper::convertToUtf8('Não')
                ]); ?>
            </div>
        </div>
    </div>

    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

    <!-- Alterar status do item -->
    <?php $component->render('modais/simpleModal/startModal', [
        'id' => 'situacaoLicitacaoItens',
        'size' => 'lg'
    ], true); ?>

    <div style="margin-top: 10px;"></div>
    <div class="row">
        <input type="hidden" id="idsStatusItem">

        <div id="tooltip-badges-div" class="col-12">
            <?php $component->render('tooltip/defaultRightLegacy', [
                'id' => 'tooltip-badges',
                'body' => '<i class="icon exclamation-circle info"></i>',
                'color' => '',
                'size' => 'md'
            ]) ?>
        </div>

        <div id="situacaoItemCodigoDiv" class="col-12">
            <?php $component->render('inputs/text/simple', [
                'id' => 'situacaoItemCodigo',
                'placeholder' => StringHelper::convertToUtf8('Código'),
                'label' => StringHelper::convertToUtf8('Código do item'),
                'size' => 'md',
                'disabled' => true,
            ]) ?>
        </div>

        <div id="situacaoItemDescDiv" class="col-12">
            <?php $component->render('inputs/text/simple', [
                'id' => 'situacaoItemDesc',
                'placeholder' => StringHelper::convertToUtf8('Descrição'),
                'label' => StringHelper::convertToUtf8('Descrição'),
                'size' => 'md',
                'disabled' => true,
            ]) ?>
        </div>

        <div class="col-12">
            <?php $component->render('inputs/selects/choices/simple', [
                'id' => 'categoriasstatusitem',
                'name' => 'categorias',
                'label' => StringHelper::convertToUtf8('Situação:'),
                'size' => 'md',
                'options' => $statusItensLabels,
            ]) ?>
        </div>

        <div class="col-12">
            <?php $component->render('inputs/textarea/simple', [
                'id' => 'motivoStatusItem',
                'placeholder' => 'Motivo do processo',
                'label' => 'Motivo',
                'name' => 'motivo',
                'size' => 'md',
            ]) ?>
        </div>

        <div class="col-12" style="display: flex; justify-content: center;">
            <?php $component->render('buttons/solid', [
                'id' => 'alterarSituacoesDosItens',
                'designButton' => 'success',
                'message' => 'Salvar',
                'onclick' => 'alterarSituacoesDosItens()'
            ]); ?>
        </div>
    </div>

    <?php $component->render('modais/simpleModal/endModal', [], true); ?>

    <?php $component->render('modais/simpleModal/startModal', [
        'id' => 'anexarDocumento',
        'size' => 'lg'
    ], true); ?>

    <div style="margin-top: 10px;"></div>
    <div class="row">
        <div class="col-12">
            <div class="divider-row">
                <span class="divider-label"><?= StringHelper::convertToUtf8('Ata de Julgamento') ?></span>
            </div>
        </div>

        <div class="col-12">
            <div class="file-input-container-67HGAA">
                <div class="file-input-wrapper-67HGAA">
                    <input type="file" id="pdfFile" class="file-input-67HGAA" accept=".pdf" />
                    <button class="file-button-67HGAA" id="pdfFileBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="file-icon-67HGAA">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                            <path d="M7 9l5 -5l5 5" />
                            <path d="M12 4l0 12" />
                        </svg>
                        Escolher Arquivo
                    </button>
                </div>

                <input type="text" id="filename" class="filename-input-67HGAA" placeholder="Nenhum arquivo selecionado" readonly />

                <button id="clearFile" class="clear-button-67HGAA" style="display: none;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="file-icon-67HGAA">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M18 6l-12 12" />
                        <path d="M6 6l12 12" />
                    </svg>
                </button>

                <button id="saveFileBtn" class="save-button-67HGAA disabled" onclick="saveFile()" disabled>
                    Salvar
                </button>
            </div>

            <div id="errorMessage" class="error-message-67HGAA"></div>
            <div id="successMessage" class="success-message-67HGAA"></div>

            <div id="fileInfo" class="file-info-67HGAA">
                <div class="info-row-67HGAA">
                    <span><strong>Nome:</strong></span>
                    <span id="infoName">-</span>
                </div>

                <div class="info-row-67HGAA">
                    <span><strong>Tamanho:</strong></span>
                    <span id="infoSize">-</span>
                </div>

                <div class="info-row-67HGAA">
                    <span><strong>Tipo:</strong></span>
                    <span id="infoType">-</span>
                </div>
            </div>
        </div>
        
        <div class="col-12">
            <div class="divider-row">
                <span class="divider-label"><?= StringHelper::convertToUtf8('Documento Vinculado') ?></span>
            </div>
        </div>

        <div class="col-12">
            <!-- Hero vazio -->
            <div id="hero-vazio-7GH8DF" class="hero-vazio-7GH8DF">
                <?= StringHelper::convertToUtf8('Não há documento vinculado à licitação selecionada.') ?>
            </div>

            <!-- Tabela -->
            <div id="tabela-container-7GH8DF" class="tabela-container-7GH8DF">
                <table id="tabela-documentos-7GH8DF">
                    <thead>
                        <tr>
                            <th>
                                <?= StringHelper::convertToUtf8('Código') ?>
                            </th>
                            
                            <th>
                                <?= StringHelper::convertToUtf8('Descrição') ?>
                            </th>
                            
                            <th>
                                <?= StringHelper::convertToUtf8('Ação') ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="tabela-body-7GH8DF"></tbody>
                </table>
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
                'apiUrl' => route('datagrid.getLiclicita'),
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

            <div class="col-12">
                <div class="divider-row">
                    <span class="divider-label">Itens do Processo</span>
                </div>
            </div>

        </div>

        <?php $component->render('tables/gridJs/serverSideLegacy', [
            'id' => 'licitacoes0789676811132',
            'emptyTableFirstLoadMessage' => 'Para exibir os itens da licitação, selecione uma licitação.',
            'search' => true,
            'sort' => true,
            'fixedHeader' => true,
            'rowClick' => true,
            'multiSelect' => true,
            'rowClickFunction' => 'clickNaLinhaFunction',
            'rowDoubleClick' => true,
            'perPage' => 99999,
            'fixedHeight' => '300px',
            'rowDoubleClickFunction' => 'licitacoesItensSituacoes',
            'loadFunction' => 'descricaoDescFunction',
        ]); ?>

        <div id="legenda-B3674" class="d-none" style="display: flex; justify-content: start; align-items: start; flex-direction: column;">
            <div>
                <span style="position: relative; top: 3px; left: 20px; font-size: 10px; background-color: #f5fffb;">
                    Legenda:
                </span>

                <div style="padding: 7px; border: 1px solid rgb(44, 44, 44); border-radius: 5px;">
                    <span style="padding: 5px; background-color: rgb(227 228 229); font-size: 10px;">
                        Itens ME/EPP
                    </span>
                </div>
            </div>
        </div>

        <div id="itens-reservados-67HGS" class="d-none"></div>
        <div id="complemento-descricao-67HGS"></div>

        <div class="group-of-buttons-bid-phase" style="margin-top: 20px; max-width: 100%; flex-wrap: wrap;">
            <?php $component->render('buttons/solid', [
                'id' => 'classificar',
                'designButton' => 'success',
                'message' => 'Classificar',
                'disabled' => true,
                'onclick' => "classificarLicitacoesItens()"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'btnFinalizar',
                'designButton' => 'success',
                'message' => 'Finalizar',
                'disabled' => true,
                'attributes' => [
                    'style' => 'display: none;'
                ],
                'onclick' => "finalizar()"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'situacao',
                'designButton' => 'info',
                'message' => StringHelper::convertToUtf8('Situação Itens'),
                'disabled' => true,
                'onclick' => "licitacoesItensSituacoes()"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'btnSituacaoFornecedor',
                'designButton' => 'info',
                'message' => StringHelper::convertToUtf8('Situação Fornecedores'),
                'disabled' => true,
                'onclick' => "openModal(`situacaoFornecedor`)"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'proposta',
                'message' => 'Proposta',
                'onclick' => "CurrentWindow.corpo.document.location.href=`" . url()->to('/') . "/w/1/lic_propostas.php`"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'limparLance',
                'designButton' => 'danger',
                'disabled' => true,
                'message' => 'Limpar Lances',
                'onclick' => "openModal(`limparLancesAlerta`)"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'readequarPropostaBT',
                'designButton' => 'secondary',
                'disabled' => true,
                'message' => 'Readequar Proposta',
                'onclick' => "readequarPropostaLotes()"
            ]); ?>

            <?php $component->render('buttons/solid', [
                'id' => 'anexarDocumentoBT',
                'designButton' => 'secondary',
                'disabled' => true,
                'message' => 'Documentos',
                'onclick' => "licitacoesItensAnexo()"
            ]); ?>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (!empty($redirect)): ?>
                licitacoesItensRedirect(<?= $redirect ?>);

                document.getElementById('anexarDocumentoBT').classList.remove('disabled');
                document.getElementById('anexarDocumentoBT').style.display = "block";
                document.getElementById('anexarDocumentoBT').disabled = false;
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
        
        const mensagens = {
            semDocumento: "<?= StringHelper::convertToUtf8('Não há documento vinculado à licitação selecionada.') ?>",
            pdfValidado: "<?= StringHelper::convertToUtf8('Arquivo PDF validado com sucesso! Você pode prosseguir com o envio pelo botão de salvar.') ?>",
            arquivoTipo: "<?= StringHelper::convertToUtf8('Tipo de arquivo não suportado. Apenas arquivos PDF são permitidos.') ?>",
            arquivoGrande: "<?= StringHelper::convertToUtf8('O arquivo é muito grande. O tamanho máximo permitido é 10 MB.') ?>",
            arquivoVazio: "<?= StringHelper::convertToUtf8('O arquivo selecionado está vazio.') ?>",
            arquivoInvalido: "<?= StringHelper::convertToUtf8('Arquivo inválido.') ?>",
            erroConexao: "<?= StringHelper::convertToUtf8('Erro de conexão. Tente novamente.') ?>",
            confirmaExclusao: "<?= StringHelper::convertToUtf8('Confirma a exclusão do documento?') ?>",
            erroExclusao: "<?= StringHelper::convertToUtf8('Erro ao tentar realizar a exclusão do documento. (#8989GHJ)') ?>"
        };

        function limparLancesAlerta() {
            closeModal('limparLancesAlerta');
            limparLances();
        }

        const routeBase = '<?= url()->to('/') ?>';
        const routeDatagridGetLiclicita = '<?= route('datagrid.getLiclicita') ?>';
        const routeDatagridGetFornecedores = '<?= route('datagrid.getFornecedores') ?>';
        const routeDatagridGetLiclicitaItens = '<?= route('datagrid.getLiclicitaItens') ?>';
        const routeDatagridGetLiclicitaLotes = '<?= route('datagrid.getLiclicitaLotes') ?>';
        const routeFinalizar = '<?= route('faseDeLances.finalizar') ?>';
        const routeAlterarStatusItem = '<?= route('faseDeLances.alterarStatusItem') ?>';
        const routeLimparLances = '<?= route('faseDeLances.limparLances') ?>';
        const routeJulgamento = '<?= route('julgamento.index', ['codigoLicitacao' => ':codigoLicitacao', 'codigoLicitacaoItem' => ':codigoLicitacaoItem']) ?>';
        const routeAlterarStatusFornecedorLic = '<?= route('faseDeLances.alterarStatusFornecedorLic') ?>';
        const routeFornecedoresPropostasTemp = '<?= route('julgamento.obterFornecedoresProposta', ['codigoLicitacao' => ':codigoLicitacao', 'codigoLicitacaoItem' => ':codigoLicitacaoItem']) ?>';
        const routeReadequarProposta = '<?= route('readequarProposta.index', ['codigoLicitacao' => ':codigoLicitacao', 'codigoLicitacaoItem' => ':codigoLicitacaoItem']) ?>';
        const routeAnexarDocumentoLicitacao = '<?= route('faseDeLances.anexarDocumentoLicitacao') ?>';
        const routeVerificarAnexo = '<?= route('faseDeLances.verificarAnexo') ?>';
    </script>

    <script type="module" src="<?= url()->to('/') ?>/scripts/classes/faseDeLances/faseDeLances.js"></script>
</body>

</html>