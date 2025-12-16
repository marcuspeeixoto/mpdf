<?php

require_once("libs/db_stdlib.php");
require_once("libs/db_conecta.php");
require_once("libs/db_sessoes.php");
require_once("libs/db_usuariosonline.php");
require_once("dbforms/db_funcoes.php");

db_postmemory($HTTP_POST_VARS);
?>
<html>

<head>
    <title>DBSeller Inform&aacute;tica Ltda - P&aacute;gina Inicial</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <?php
    db_app::load("scripts.js", date('YmdHis'));
    db_app::load("strings.js");
    db_app::load("prototype.js");
    db_app::load("datagrid.widget.js");
    db_app::load("dbcomboBox.widget.js");
    db_app::load("dbmessageBoard.widget.js");
    db_app::load("dbtextField.widget.js");
    db_app::load("widgets/DBHint.widget.js");
    db_app::load("widgets/dbautocomplete.widget.js");
    db_app::load("widgets/windowAux.widget.js");
    db_app::load("estilos.css, grid.style.css");
    db_app::load("mask.js");
    db_app::load("form.js");
    db_app::load("estilos.bootstrap.css");
    db_app::load("sweetalert.js");
    db_app::load("just-validate.js");
    db_app::load("tabsmanager.js");
    db_app::load("accordion.js");
    db_app::load("dynamicloader.js");
    ?>
    <script language="JavaScript" type="text/javascript" src="scripts/micoxUpload.js"></script>
</head>

<body class="container" style="max-width: 1240px !important;">
<fieldset class="p-4">
    <legend><b>Importar Julgamento</b></legend>
    <form name="form1" method="post" action="" enctype="multipart/form-data">
        <input type="text" hidden id="param">
        <div class="row">
            <div class="col-12 col-sm-4 form-group mb-2">
                <label for="">
                    <?php db_ancora('Licitação:', "js_pesquisa_liclicita(true);", 1); ?>
                </label>
                <?php
                db_input(
                    "l20_codigo",
                    8,
                    $Il20_codigo,
                    true,
                    "text",
                    1,
                    "onchange='js_pesquisa_liclicita(false);'",
                    '',
                    '',
                    '',
                    '',
                    'form-control'
                );
                ?>
            </div>
            <div class="col-12 col-sm-4 form-group mb-2">
                <label for=""><b>Modalidade:</b></label>
                <?php
                db_input(
                    "l03_descr",
                    8,
                    $Il03_descr,
                    true,
                    "text",
                    3,
                    "",
                    "",
                    "",
                    "",
                    "",
                    "form-control"
                );
                ?>
            </div>
            <div class="col-12 col-sm-4 form-group mb-2">
                <label for=""><b>N°:</b></label>
                <?php
                db_input(
                    "l20_numero",
                    8,
                    $Il20_numero,
                    true,
                    "text",
                    3,
                    "",
                    "",
                    "",
                    "",
                    "",
                    "form-control"
                );
                ?>
            </div>
        </div>
        <div class="row">
            <div class="col-12 form-group mb-2">
                <label for=""><b>Objeto:</b></label>
                <?php
                $pc67_motivo = "";
                db_textarea(
                    "l20_objeto",
                    10,
                    100,
                    "",
                    true,
                    "text",
                    3,
                    "",
                    "",
                    "",
                    "",
                    "form-control-plaintext form-control-lg",
                    [],
                    'height: 90px; min-height: auto;'
                );
                ?>
            </div>
        </div>
        <div class="row" id="conferirParam">
            <div class="col-12 mb-2" style="text-align: justify;">
                <p><b><span style="color: red;">ATENÇÃO:</span> Ao importar o julgamento para o sistema E-CIDADE,
                        CASO HAJA FORNECEDORES INABILITADOS e/ou ITENS FRUSTADOS, é imprescindível entrar em contato
                        com o suporte da Contass Contabilidade e Consultoria, encaminhando o relatório de vencedores
                        da licitação e relatório com fornecedores inabilitados e/ou itens frustrados. A plataforma
                        do Portal de Compras Públicas ainda não realizou a adequação da API para identificar
                        automaticamente esses dados. Portanto, é de total responsabilidade de quem efetuar o
                        julgamento comunicar essas informações ao suporte, garantindo que as adequações necessárias
                        sejam feitas para o correto registro do processo no sistema. Em caso de dúvidas, entre em
                        contato com o Portal de Compras Públicas pelos telefones 3003-5455, 0800 730 5455, (61)
                        3120-3700, (61) 3142-4887 ou pelo e-mail comprador@portaldecompraspublicas.com.br.</b></p>
            </div>
        </div>
        <div class="row">
            <div class="col-12 mt-3 mb-2 text-center">
                <button type="button" id="btn_processar" name="btn_processar" class="btn btn-success"
                        onclick="js_processa_julgamento()">Processar
                </button>
            </div>
        </div>
    </form>
    <form id="frmDocumento" method="post" style="display: none;">
        <input type="hidden" name="json[exec]" value="uploadLicitacaoDocumento">
        <input type="hidden" id="l20_codigo_upload" name="json[l20_codigo]">
        <fieldset class="p-4 mt-4">
            <legend><b>Documento</b></legend>
            <div class="row">
                <div class="col-12 col-sm-12 form-group mb-2">
                    <label for=""><b>Ata de Julgamento:</b></label>
                    <div class="custom-file mt-2">
                        <label for="documento">
                            <button type="button" class="btn btn-success">Procurar</button>
                        </label>
                        <input type="file" name="documento" id="documento" class="custom-file-input"
                               accept="application/pdf">
                        <span class="custom-file-name">Escolher arquivo</span>
                    </div>
                </div>
                <div class="col-12 col-sm-12 text-center form-group mb-2 mt-4" style="text-align: center;">
                    <button type="submit" class="btn btn-success" id="btnAplicar">Salvar</button>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mt-4">
                    <div id="gridListagemDocumentos"></div>
                </div>
            </div>
        </fieldset>
    </form>
</fieldset>
<script>
    function js_pesquisa_liclicita(mostra) {
        if (mostra == true) {
            js_OpenJanelaIframe('top.corpo', 'db_iframe_liclicita', 'func_liclicita.php?funcao_js=parent.js_mostraliclicita1|l20_codigo', 'Pesquisa', true);
        } else {
            if (document.form1.l20_codigo.value != '') {
                js_OpenJanelaIframe('top.corpo', 'db_iframe_liclicita', 'func_liclicita.php?pesquisa_chave=' + document.form1.l20_codigo.value + '&funcao_js=parent.js_mostraliclicita', 'Pesquisa', false);
            } else {
                document.form1.l20_codigo.value = '';
            }
        }
    }

    function js_mostraliclicita(_, erro) {
        if (erro == true) {
            document.form1.l20_codigo.value = '';
            document.form1.l20_codigo.focus();
            return;
        }
        codigo = document.form1.l20_codigo.value;

        js_divCarregando('carregando.', 'msgbox');
        js_busca_dados_liclicita(codigo, "BuscarDados", "js_retornobuscarlicitacao");
    }

    function js_mostraliclicita1(chave1) {
        db_iframe_liclicita.hide();
        js_divCarregando('carregando.', 'msgbox');
        js_busca_dados_liclicita(chave1, "BuscarDados", "js_retornobuscarlicitacao");
    }

    function js_processa_julgamento() {
        const param = document.getElementById('param')
        codigo = document.form1.l20_codigo.value;
        console.log(param.value);
        if (param.value === '2') {
            importarResultadoJulgamentoLicitar(codigo)
        } else {
            const situacao = document.getElementById('btn_processar').getAttribute('data-situacao');
            const numero = document.getElementById('btn_processar').getAttribute('data-numero');
            if (situacao != 0) {
                return alert(`
                    O processo ${numero} deve estar com a situação "Em Andamento" para poder ser importado
                `)
            }
            js_divCarregando('carregando. Esse processo por demorar alguns minutos', 'msgbox');
            js_busca_dados_liclicita(codigo, "ProcessaJulgamento", "js_retornoimportarjulgamento");
        }
    }

    async function importarResultadoJulgamentoLicitar(codigo) {
        const swalInstance = Swal.fire({
            title: 'Aguarde...',
            text: 'Estamos processando sua solicitação.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            },
        });
        if (codigo === '') {
            swalInstance.close()
            Swal.fire({
                title: 'Alerta!',
                icon: 'warning',
                text: 'Selecione a licitação'
            })
            return;
        }
        const response = await fetch('web/patrimonial/licitacoes/procedimentos/resultadoLicitar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                l20_codigo: codigo
            })
        });

        const data = await response.json();
        swalInstance.close()
        if (data.errors) {
            Swal.fire({
                title: 'Alerta!',
                icon: 'warning',
                text: data.message
            })
            return;
        }
        Swal.fire({
            title: 'Sucesso!',
            icon: 'success',
            text: data.message
        })
    }

    async function getParam() {
        try {
            const response = await fetch('web/patrimonial/licitacoes/procedimentos/getParam', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                }
            });

            if (!response.ok) {
                throw new Error(`Erro HTTP: ${response.status}`);
            }

            const data = await response.json();
            document.getElementById('param').value = data;

            if (data === 2) {
                document.getElementById('conferirParam').style = 'display: none'
            }

        } catch (error) {
            console.error('Erro ao buscar parâmetro:', error);
            throw error;
        }
    }

    function js_busca_dados_liclicita(codigo, opcao, funcaoRetorno) {
        var sUrl = 'lic1_importajulgamento.RPC.php';
        var oParam = new Object();
        oParam.codigo = codigo;
        oParam.exec = opcao;
        const parametros = {
            method: 'post',
            parameters: 'json=' + Object.toJSON(oParam),
            onComplete: window[funcaoRetorno]
        };

        var oAjax = new Ajax.Request(sUrl, parametros);
    }

    function js_retornobuscarlicitacao(oAjax) {
        js_removeObj('msgbox');
        let oRetorno = eval("(" + oAjax.responseText + ")");

        const numero = oRetorno.message.numero;
        document.getElementById('btn_processar').setAttribute('data-situacao', oRetorno.message.situacao)
        document.getElementById('btn_processar').setAttribute('data-numero', numero)

        checkVisualizacaoDocumentos(oRetorno.message.id, oRetorno.message.l03_pctipocompratribunal, oRetorno.message.l20_anousu)

        document.form1.l20_codigo.value = oRetorno.message.id;
        document.form1.l03_descr.value = oRetorno.message.modalidade;
        document.form1.l20_objeto.value = oRetorno.message.objeto;
        document.form1.l20_numero.value = oRetorno.message.numero;
        document.form1.btn_processar.disabled = false;
    }

    function js_retornoimportarjulgamento(oAjax) {
        js_removeObj('msgbox');

        let oRetorno = eval("(" + oAjax.responseText + ")");

        alert(oRetorno.message);
        document.form1.l20_codigo.value = "";
        document.form1.l03_descr.value = "";
        document.form1.l20_objeto.value = "";
        document.form1.l20_numero.value = "";
        document.form1.btn_processar.disabled = true;
    }

    let url = 'lic1_importarjulgamentodocumentos001.RPC.php'
    const btnAplicar = document.getElementById('btnAplicar');
    const oGridDocumentos = new DBGrid('gridListagemDocumentos');

    document.getElementById('documento').addEventListener('change', function (event) {
        let fileName = event.target.files[0] ? event.target.files[0].name : 'Escolher arquivo';
        document.querySelector('.custom-file-name').textContent = fileName;
    });

    function initGridDocumentos() {
        oGridDocumentos.nameInstance = 'oGridDocumentos';
        const aAligns = [
            'center',
            'center',
            'center',
        ];
        const aWidth = [
            '80px',
            '100px',
            '90px',
        ];
        const aHeaders = [
            'Código',
            'Arquivo',
            'Ações',
        ];


        oGridDocumentos.setCellAlign(aAligns);
        oGridDocumentos.setCellWidth(aWidth);
        oGridDocumentos.setHeader(aHeaders);

        oGridDocumentos.allowSelectColumns(true);
        oGridDocumentos.setHeight(90);
        oGridDocumentos.showV2(document.getElementById('gridListagemDocumentos'));
        oGridDocumentos.clearAll(true);
        oGridDocumentos.inicializaTooltip();
    }

    function loadingDocumentos(offset = 1) {
        let oParam = {};
        oParam.exec = 'getDocumentosLicitacao';
        oParam.l20_codigo = document.getElementById('l20_codigo').value;
        oGridDocumentos.showLoading();
        new Ajax.Request(
            url, {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParam),
                onComplete: function (oAjax) {
                    let oRetorno = JSON.parse(oAjax.responseText);
                    oGridDocumentos.clearAll(true);

                    if (oRetorno.data.documentos.length <= 0) {
                        oGridDocumentos.setTotalItens(0);
                        oGridDocumentos.hideLoading();
                        return false;
                    }

                    oRetorno.data.documentos.forEach(function (oValue, iSeq) {
                        let aLinha = new Array();

                        aLinha.push(oValue.pc98_sequencial);
                        aLinha.push(oValue.pc98_nomearquivo);
                        aLinha.push(`
                            <a
                            href="#"
                                style="margin: 0 5px; color: #007bff; font-weigth: bold;"
                                onclick="openDownload(
                                    event,
                                    ${oValue.pc98_sequencial}
                                )"
                            ><i class="fa fa-download"></i></a>
                            <a
                                href="#"
                                style="margin: 0 5px; color: #dc3545; font-weigth: bold;"
                                onclick="openExclusao(
                                    event,
                                    ${oValue.pc98_sequencial}
                                )"
                            ><i class="fa fa-trash"></i></a>
                        `);

                        oGridDocumentos.addRow(aLinha, false, false, false);
                    });

                    oGridDocumentos.setTotalItens(oRetorno.data.total || 0);
                    oGridDocumentos.renderRows();
                    oGridDocumentos.hideLoading();
                    oGridDocumentos.fixedColumns(0, 0);
                }
            }
        );
    }

    function openDownload(event, pc98_sequencial) {
        event.preventDefault();
        Swal.fire({
            title: 'Deseja realizar o Download do Documento?',
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Sim',
            cancelButtonText: 'Cancelar',
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Aguarde...',
                    text: 'Estamos processando sua solicitação.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                let oParam = {};
                oParam.exec = 'downloadDocumentoLicitacao';
                oParam.pc98_sequencial = pc98_sequencial;

                new Ajax.Request(
                    url, {
                        method: 'post',
                        parameters: 'json=' + Object.toJSON(oParam),
                        onComplete: function (oAjax) {
                            let oRetorno = JSON.parse(oAjax.responseText);
                            if (oRetorno.status == 200) {
                                Swal.close();
                                window.open("db_download.php?arquivo=" + oRetorno.data.nome);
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

    function openExclusao(event, pc98_sequencial) {
        event.preventDefault();
        Swal.fire({
            title: 'Deseja realmente remover o documento?',
            text: 'Está ação não poderá ser defeita',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sim',
            cancelButtonText: 'Cancelar',
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Aguarde...',
                    text: 'Estamos processando sua solicitação.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                let oParam = {};
                oParam.exec = 'removeDocumentoLicitacao';
                oParam.pc98_sequencial = pc98_sequencial;
                new Ajax.Request(
                    url, {
                        method: 'post',
                        parameters: 'json=' + Object.toJSON(oParam),
                        onComplete: function (oAjax) {
                            let oRetorno = JSON.parse(oAjax.responseText);
                            if (oRetorno.status != null && oRetorno.status == 200) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sucesso!',
                                    text: 'Documento removido com sucesso!',
                                });
                                loadingDocumentos();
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

    function resetDocumentos() {
        document.getElementById('frmDocumento').reset();
        document.querySelector('.custom-file-name').textContent = 'Escolher arquivo';
    }

    function checkVisualizacaoDocumentos(l20_codigo, l03_pctipocompratribunal, l20_anousu) {
        if ([48, 49, 50, 51, 52, 53, 54, 110].includes(l03_pctipocompratribunal) && l20_anousu >= 2025) {
            document.getElementById('frmDocumento').style.display = 'block';
            document.getElementById('l20_codigo_upload').value = l20_codigo;
            loadingDocumentos();
        } else {
            document.getElementById('frmDocumento').style.display = 'none';
            document.getElementById('l20_codigo_upload').value = '';
            resetDocumentos();
        }
    }

    if (btnAplicar != null) {
        btnAplicar.addEventListener('click', async function (e) {
            e.preventDefault();

            if (!document.getElementById('l20_codigo_upload').value.length) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Atenção!',
                    text: 'Informe a Licitação.',
                });

                resetDocumentos();
                return false;
            }

            if (!document.getElementById('documento').files.length) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Atenção!',
                    text: 'Informe o arquivo.',
                });
                return false;
            }

            if (oGridDocumentos.getTotalItens() >= 1) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Atenção!',
                    text: 'Já existe um arquivo anexado à licitação, verifique.',
                });
                return false;
            }

            const file = document.getElementById('documento').files[0];
            if (file) {
                const isPDF = file.name.toLowerCase().endsWith(".pdf");
                const isMimePDF = file.type === "application/pdf";

                if (!isPDF || !isMimePDF) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Arquivo inválido!',
                        text: 'Somente arquivos PDF são permitidos.',
                    });
                    document.getElementById('documento').value = "";
                    return false;
                }
            }

            Swal.fire({
                title: 'Aguarde...',
                text: 'Estamos processando sua solicitação.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const formData = new FormData(document.getElementById('frmDocumento')); // Coleta os dados do formulário

            const resposta = await fetch(url, {
                method: "POST",
                body: formData, // Envia diretamente
            });

            const oRetorno = await resposta.json();

            if (oRetorno.status == 200) {
                Swal.fire({
                    icon: 'success',
                    title: 'Sucesso!',
                    text: oRetorno.message,
                });

                resetDocumentos()

                loadingDocumentos();
                return false;
            }

            Swal.fire({
                icon: 'error',
                title: 'Erro!',
                text: oRetorno.message,
            });
        });
    }

    function init() {
        getParam()
        initGridDocumentos()
        loadingDocumentos()
    }

    init()
</script>
</body>
