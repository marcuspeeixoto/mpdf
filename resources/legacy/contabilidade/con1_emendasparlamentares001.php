<?php
    require("libs/db_stdlib.php");
    require("libs/db_conecta.php");
    include("libs/db_sessoes.php");
    include("libs/db_usuariosonline.php");
    include("dbforms/db_funcoes.php");
    include("dbforms/db_classesgenericas.php");
    include("classes/db_pcparam_classe.php");
?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
        <meta http-equiv="Expires" CONTENT="0">
        <title>DBSeller Informática Ltda - Página Inicial</title>
        <?php
            db_app::load("scripts.js");
            db_app::load("prototype.js");
            db_app::load("datagrid.widget.js");
            db_app::load("strings.js");
            db_app::load("grid.style.css");
            db_app::load("classes/dbViewAvaliacoes.classe.js");
            db_app::load("widgets/windowAux.widget.js");
            db_app::load("widgets/dbmessageBoard.widget.js");
            db_app::load("dbcomboBox.widget.js");
            db_app::load("estilos.bootstrap.css");
            db_app::load("sweetalert.js");
            db_app::load("just-validate.js");
            db_app::load("estilos.css", date('YmdHis'));
        ?>
        <style>
            body {
                background-color: #CCCCCC;
                margin: 0;
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: flex-start;
            }

            .container {
                margin-top: 20px;
                background-color: #FFFFFF;
                padding: 20px;
                max-width: 100%;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            form {
                margin-top: 10px;
            }

            select{
                width: 100%;
            }

            .DBJanelaIframeTitulo{
                text-align: left;
            }
        </style>
    </head>
    <body class="container">
        <form id="frmFiltro" method="post" style="margin-top: 10px">
            <fieldset class="p-4">
                <legend><b>Pesquisa</b></legend>
                <div class="row">
                    <div class="col-12 col-sm-3 form-group" style="margin-bottom: 10px;">
						<label for="c04_esfera"><b>Esfera: </b></label>
						<?= db_select('c04_esfera', 
                            [
                                'todos' => ' Todos',
								'estadual' => 'Estadual',
								'municipal' => 'Municipal'
                            ],
                            true,
                            2,
                            'class="form-control" ');
                        ?>
					</div>
                    <div class="col-12 col-sm-3 form-group" style="margin-bottom: 10px;">
                        <label for="c04_tipoemenda"><b>Tipo Emenda: </b></label>
						<?= db_select('c04_tipoemenda', 
                            [
								'todos' => ' Todos',
								'individual' => 'Individual',
								'bancada' => 'Bancada',
								'comissao' => 'Comissão',
								'relatoria' => 'Relatoria'
                            ],
                            true,
                            2,
                            'class="form-control" ');
                        ?>
                    </div>
                    <div class="col-12 col-sm-3 form-group" style="margin-bottom: 10px;">
                        <label for="c04_parlamentarproponente"><b>Parlamentar Proponente: </b></label>
                        <?= db_input(
                            'c04_parlamentarproponente',
                            10,
                            '',
                            true,
                            'text',
                            44,
                            "",
                            "",
                            "",
                            "",
                            null,
                            'form-control',
                            [
                                'validate-maxlength' => '10',
                                'validate-no-special-chars' => 'true',
                                'validate-integer' => 'true',
                                'validate-maxlength-message' => 'A Numeração deve ter no máximo 10 caracteres',
                                'validate-no-special-chars-message' => 'A Numeração não deve conter aspas simples, ponto e vírgula ou porcentagem',
                                'validate-integer-message' => 'O campo Numeração deve conter apenas numeros'
                            ]
                        ); ?>
                    </div>
                    <div class="col-12 col-sm-3 form-group" style="margin-bottom: 10px;">
                        <label for="c04_identificacaoemenda"><b>Identificação da Emenda: </b></label>
                        <?= db_input(
                            'c04_identificacaoemenda',
                            10,
                            '',
                            true,
                            'text',
                            44,
                            "",
                            "",
                            "",
                            "",
                            null,
                            'form-control',
                            [
                                'validate-maxlength' => '10',
                                'validate-no-special-chars' => 'true',
                                'validate-integer' => 'true',
                                'validate-maxlength-message' => 'O Edital deve ter no máximo 10 caracteres',
                                'validate-no-special-chars-message' => 'O Edital não deve conter aspas simples, ponto e vírgula ou porcentagem',
                                'validate-integer-message' => 'O campo Edital deve conter apenas numeros'
                            ]
                        ); ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-10 form-group" style="margin-bottom: 10px;">
                        <label for="l20_codtipocom"><b>Objeto: </b></label>
                        <?=
                            db_input(
                                'l20_codtipocom',
                                50,
                                '',
                                true,
                                'text',
                                44,
                                "",
                                "",
                                "",
                                "",
                                null,
                                'form-control',
                                [
                                    'validate-maxlength' => '50',
                                    'validate-no-special-chars' => 'true',
                                    'validate-maxlength-message' => 'Descrição do tipo deve ter no máximo 50 caracteres',
                                    'validate-no-special-chars-message' => 'Descrição do tipo não deve conter aspas simples, ponto e vírgula ou porcentagem',
                                ]
                            );
                        ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="button" class="btn btn-success" id="btnNovo" style="margin: 0 2px;">Novo</button>
                        <button class="btn btn-primary" type="button" id="btnFiltrar" style="margin: 0 2px;">Pesquisar</button>
                        <button class="btn btn-danger" type="button" id="btnLimpar" style="margin: 0 2px;">Limpar</button>
                    </div>
                </div>
            </fieldset>
        </form>
        <div class="inner-container">
            <div class="row mt-4">
                <div class="col-12" id="containTabelaEmendasParlamentares" style="padding: 0px;"></div>
            </div>
        </div>
    </body>
</html>
<script>
    const url = 'con1_emendasparlamentares.RPC.php';
    const form = document.getElementById('frmFiltro');
    const btnFiltrar = document.getElementById('btnFiltrar');
    const btnLimpar = document.getElementById('btnLimpar');
    const btnNovo = document.getElementById('btnNovo');
    const c04_esfera = document.getElementById('c04_esfera');
    const c04_tipoemenda = document.getElementById('c04_tipoemenda');
    const c04_parlamentarproponente = document.getElementById('c04_parlamentarproponente');
    const c04_identificacaoemenda = document.getElementById('c04_identificacaoemenda');
    const validator = initializeValidation('#frmFiltro');
    const oGridEmendas = new DBGrid('containTabelaEmendasParlamentares');
    const formatData = new Intl.DateTimeFormat('pt-BR', { dateStyle: 'short', timeZone: 'America/Sao_Paulo' })
    let limit = 30;

    function validateChangeInteger(id, integer = true) {
        const inputElement = document.getElementById(id);

        if (!inputElement) return false;

        const validator = initializeValidationInput(inputElement);
        const isValid = validator.validate();
        if (!isValid) {
            if(integer){
                inputElement.value = inputElement.value.replace(/\D/g, '');
            }
            return false;
        }

        return true;
    }

    if (c04_esfera) {
        c04_esfera.addEventListener('input', function (e) {
            validateChangeInteger('c04_esfera');
        });
    }
    if (c04_tipoemenda) {
        c04_tipoemenda.addEventListener('input', function (e) {
            validateChangeInteger('c04_tipoemenda');
        });
    }
    if (c04_identificacaoemenda) {
        c04_identificacaoemenda.addEventListener('input', function (e) {
            validateChangeInteger('c04_identificacaoemenda', false);
        });
    }
    if (c04_parlamentarproponente) {
        c04_parlamentarproponente.addEventListener('input', function (e) {
            validateChangeInteger('c04_parlamentarproponente');
        });
    }

    function initGrid(){
        oGridEmendas.nameInstance = 'oGridEmendas';
        oGridEmendas.setCellAlign([
            'center',
            'center',
            'center',
            'center',
            'center',
            'center',
            // 'center',
            // 'center',
            // 'center',
            // 'center',
            // 'center'
        ]);

        oGridEmendas.setCellWidth([
            '140px',
            '150px',
            '100px',
            '300px',
            '150px',
            '100px',
            // '150px',
            // '300px',
            // '150px',
            // '160px',
            // '100px',
        ]);

        oGridEmendas.setHeaderOrderable([
            {orderable: true, slug: 'c04_esfera'},
            {orderable: true, slug: 'c04_tipoemenda', default: true, order: 'desc'},
            {orderable: true, slug: 'c04_parlamentarproponente'},
            {orderable: true, slug: 'c04_identificacaoemenda'},
            {orderable: true, slug: 'c04_objetodespesa'},
            {orderable: false, slug: ''}
        ]);

        oGridEmendas.setHeader([
            'Esfera',
            'Tipo Emenda',
            'Parlamentar Proponente', 
            'Identificação da Emenda',
            'Objeto da Despesa', 
            'Ações'
        ]);

        oGridEmendas.allowSelectColumns(true);
        oGridEmendas.setHeight(450);
        oGridEmendas.showV2(document.getElementById('containTabelaEmendasParlamentares'));
        oGridEmendas.clearAll(true);
        oGridEmendas.inicializaTooltip();
        oGridEmendas.paginatorInitialize((pageNumber) => {
            EmendasParlamentares(pageNumber);
        });
        oGridEmendas.orderableInitialize((activeSortColumns) => {
            EmendasParlamentares(1, activeSortColumns);
        });
        oGridEmendas.initializeInpuSearch((search) => {
            EmendasParlamentares(1);
        });
    }

    function EmendasParlamentares(offset = 1, activeSortColumns = [], search = ''){
        const oParam = {
            exec: 'listarEmendasParlamentares',
            c04_esfera: document.getElementById('c04_esfera').value,
            c04_tipoemenda: c04_tipoemenda.value,
            c04_parlamentarproponente: c04_parlamentarproponente.value,
            c04_identificacaoemenda: c04_identificacaoemenda.value,
            offset,
            limit
        };

        oGridEmendas.showLoading();

        new Ajax.Request(url, {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParam),
                onComplete: function (oAjax) {

                    const retorno = JSON.parse(oAjax.responseText);
                    grid.clearAll(true);

                    if (!retorno.data || retorno.data.length === 0) {
                        Swal.fire('Atenção', 'Nenhuma emenda encontrada.', 'warning');
                        grid.hideLoading();
                        return;
                    }

                    oRetorno.data.forEach(function(oValue, iSeq){
                        console.log(oValue);
                        let aLinha = new Array();
                        aLinha[0] = oValue.c04_esfera || '';
                        aLinha[1] = oValue.c04_tipoemenda || '';
                        aLinha[3] = oValue.c04_tipoemenda || '';
                        aLinha[4] = oValue.c04_tipoemenda || '';
                        aLinha[5] = oValue.c04_tipoemenda || '';
                        aLinha[6] = (oValue.c04_tipoemenda && oValue.c04_tipoemenda.length > 0) ? formatData.format(new Date(oValue.c04_tipoemenda + 'T00:00:00')) : '';
                        aLinha[7] = `<div class="tooltip-target" data-tooltip="${oValue.c04_tipoemenda.trim() || ''}">${oValue.c04_tipoemenda.trim() || ''}</div>`;
                        aLinha[8] = oValue.c04_tipoemenda || '';
                        aLinha[9] = oValue.c04_tipoemenda || '';
                        aLinha[10] = `
                            <a
                                href="#"
                                style="margin: 0 5px; color: #007bff; font-weigth: bold;"
                                onclick="openEdicao(
                                    event,
                                    ${oValue.c04_esfera},
                                    '${oValue.c04_tipoemenda}'
                                )"
                            ><i class="fa fa-pen"></i></a>
                            <a
                                href="#"
                                style="margin: 0 5px; color: #dc3545; font-weigth: bold;"
                                onclick="openExclusao(
                                    event,
                                    ${oValue.c04_esfera},
                                    '${oValue.c04_tipoemenda}',
                                    ${oValue.c04_tipoemenda == 0},
                                    ${oValue.c04_tipoemenda != null},
                                    ${oValue.c04_tipoemenda != null},
                                    ${oValue.c04_tipoemenda	== 1}
                                )"
                            ><i class="fa fa-trash"></i></a>
                        `;

                        oGridEmendas.addRow(aLinha);
                    });

                    let totalPages = (oRetorno.data.total) ? (oRetorno.data.total / limit) : 0;
                    oGridEmendas.setTotalItens(oRetorno.total || 0);
                    oGridEmendas.renderRows();
                    oGridEmendas.renderPagination(totalPages, offset);
                    oGridEmendas.hideLoading();
                    oGridEmendas.fixedColumns(0, 1);
                }
            }
        );
    }

    btnFiltrar.addEventListener('click', function(event){
        event.preventDefault();

        const inputs = document.getElementById('frmFiltro').querySelectorAll('input')
        inputs.forEach(input => {
            const event = new Event('input', { bubbles: true });
            input.dispatchEvent(event);
        });
        
        if(document.querySelectorAll('input.error').length > 0){
            return false;
        }
        oGridEmendas.resetOrderableColumns((activeSortColumns) => {
            EmendasParlamentares(1, activeSortColumns);
        })
    });

    btnLimpar.addEventListener('click', function(event){
        event.preventDefault();
        document.getElementById('frmFiltro').reset();
    })

    btnNovo.addEventListener('click', function(event){
        event.preventDefault();
        let sUrl = 'con1_emendasparlamentares002.php';

        if(typeof db_iframe_emendasparlamentares != 'undefined'){
            db_iframe_emendasparlamentares.jan.location.href = sUrl;
            db_iframe_emendasparlamentares.setCorFundoTitulo('#316648');
            db_iframe_emendasparlamentares.setAltura("100%");
            db_iframe_emendasparlamentares.setLargura("100%");
            db_iframe_emendasparlamentares.setPosX("0");
            db_iframe_emendasparlamentares.setPosY("0");
            db_iframe_emendasparlamentares.show();
            document.querySelector(`div.DBJanelaIframe`).style.position = 'fixed';
            return false;
        }

        let frame = js_OpenJanelaIframe(
            'CurrentWindow.corpo',
            'db_iframe_emendasparlamentares',
            sUrl,
            'Emendas Parlamentares > Inclusão',
            false
        );

        if(frame){
            frame.setAltura("100%");
            frame.setLargura("100%");
            frame.setPosX("0");
            frame.setPosY("0");
            frame.hide();
            db_iframe_emendasparlamentares.setCorFundoTitulo('#316648');
            db_iframe_emendasparlamentares.show();
            document.querySelector(`div.DBJanelaIframe`).style.position = 'fixed';
        }
    });

    function closeLicitacao(refresh = true, redirect = false){
        if(redirect){
            window.location.href = 'lic4_editalabas.php';
            return false;
        }

        if(typeof db_iframe_emendasparlamentares != 'undefined'){
            db_iframe_emendasparlamentares.hide();
        }

        if(typeof db_iframe_emendasparlamentares_edit != 'undefined'){
            db_iframe_emendasparlamentares_edit.hide();
        }

        if(refresh){
            EmendasParlamentares();
        }
    }

    function openExclusao(event, c04_esfera, descricao, isDelete, isEdital, isItem, isFornecedor){

        if(isFornecedor){
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: `Usuário: A exclusão da licitação não é permitida, pois há fornecedores vinculados a ela. Verifique e ajuste antes de prosseguir.`
            });
            return false;
        }

        json = {
            title: 'Deseja remover a Licitação?',
            text: 'Essa ação não pode ser desfeita!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sim, excluir!',
            cancelButtonText: 'Cancelar',
        };

        if(isEdital && isItem){
            json.title = 'A Licitação possui edital e itens vinculados, estes também deverão ser removidos!';
        } else if(isEdital){
            json.title = 'A Licitação possui edital vinculado e também será ser removido!';
        } else if(isItem){
            json.title = 'A Licitação possui itens vinculados e também serão ser removidos!';
        }

        Swal.fire(json).then((result) => {
            if(result.isConfirmed){
                Swal.fire({
                    title: 'Aguarde...',
                    text: 'Estamos processando sua solicitação.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                let oParam = {};
                oParam.exec = 'removeLicitacao';
                oParam.c04_esfera = c04_esfera;
                new Ajax.Request(
                    url,
                    {
                        method: 'post',
                        parameters: 'json=' + Object.toJSON(oParam),
                        onComplete: function(oAjax){
                            let oRetorno = JSON.parse(oAjax.responseText);
                            if(oRetorno.status != null && oRetorno.status == 200){
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sucesso!',
                                    text: 'Licitação removida com sucesso!',
                                });
                                EmendasParlamentares();
                                return false;
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Erro!',
                                text: oRetorno.message,
                            });
                        }
                    }
                );
            }
        });
    }

    function openEdicao(event, c04_esfera, l20_tipojulg){
        event.preventDefault();
        let currentUrl = new URL('lic_licitacoes002.php', window.location.href);
        currentUrl.searchParams.set('c04_esfera', c04_esfera);
        currentUrl.searchParams.set('isProcessoItem', l20_tipojulg == '1' ? 1 : 0);
        currentUrl.searchParams.set('isProcessoLote', l20_tipojulg == '3' ? 1 : 0);

        if(typeof db_iframe_emendasparlamentares_edit != 'undefined'){
            window.scroll({
                top:0,
                left:0,
                behavior: 'smooth'
            });
            db_iframe_emendasparlamentares_edit.setCorFundoTitulo('#316648');
            db_iframe_emendasparlamentares_edit.jan.location.href = currentUrl.toString();
            db_iframe_emendasparlamentares_edit.setAltura("100%");
            db_iframe_emendasparlamentares_edit.setLargura("100%");
            db_iframe_emendasparlamentares_edit.setPosX("0");
            db_iframe_emendasparlamentares_edit.setPosY("0");
            db_iframe_emendasparlamentares_edit.show();
            document.querySelector(`div.DBJanelaIframe`).style.position = 'fixed';
            return false;
        }

        let frame = js_OpenJanelaIframe(
            '',
            'db_iframe_emendasparlamentares_edit',
            currentUrl.toString(),
            'Atualização Licitações',
            true
        );

        if(frame){
            frame.setAltura("100%");
            frame.setLargura("100%");
            frame.setPosX("0");
            frame.setPosY("0");
            frame.hide();
            db_iframe_emendasparlamentares_edit.setCorFundoTitulo('#316648');
            db_iframe_emendasparlamentares_edit.show();
            document.querySelector(`div.DBJanelaIframe`).style.position = 'fixed';
        }
    }

    function init(){
        initGrid();
        EmendasParlamentares();
    }

    init();

</script>
