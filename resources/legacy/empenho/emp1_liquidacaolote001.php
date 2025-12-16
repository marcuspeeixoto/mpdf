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
    <title>DBSeller Informática Ltda - Liquidação em Lote</title>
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
            width: 95%;
            max-width: 1024px;
            min-width: 300px; 
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: auto; 
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        form {
            margin-top: 10px;
        }

        select {
            width: 100%;
        }

        .DBJanelaIframeTitulo {
            text-align: left;
        }

        label {
            font-weight: bold;
        }

        .contain-buttons {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 7px;
            margin-top: 15px;
        }

        fieldset {
            padding: 10px;
        }

        .required-field::after {
            content: " *";
            color: red;
        }

        .totalizadores {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }

        .valor-total {
            color: #316648;
            font-weight: bold;
        }

        .campo-nome-grande {
            width: 256% !important;
            max-width: 256%;
        }

        .conta-fornecedor {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: white;
            font-size: 13px;
        }

        .DBGridCell select {
            max-width: 100%;
            box-sizing: border-box;
        }
    </style>
</head>
<body class="container">
    <form name="form1" id="form1" method="post">
        <fieldset >
            <div class="row">
                <form id="frmLiquidacao" method="post">
                    <fieldset>
                        <legend><b>Dados da Liquidação</b></legend>
                        <div class="row">
                            <div class="col-12 col-sm-3 form-group mb-2">
                                <label for="e91_dataliq" class="required-field">Data da Liquidação:</label>
                                <?= db_input(
                                    'e91_dataliq',
                                    10,
                                    '',
                                    true,
                                    'date',
                                    1,
                                    "",
                                    "",
                                    "",
                                    "max='" . date('Y-m-d') . "'",
                                    null,
                                    'form-control'
                                ) ?>
                            </div>

                            <div class="col-12 col-sm-3 form-group mb-2">
                                <label for="e91_quantidade" class="required-field">Quantidade a Liquidar:</label>
                                <?= db_input(
                                    'e91_quantidade',
                                    10,
                                    '',
                                    true,
                                    'number',
                                    1,
                                    "",
                                    "",
                                    "",
                                    "min='0.01' step='0.01'",
                                    null,
                                    'form-control'
                                ) ?>
                            </div>
                            <div class="col-12 col-sm-3 form-group">
                                <label for="e91_valorunitario" class="required-field">Valor Unitário a Liquidar:</label>
                                <?= db_input(
                                    'e91_valorunitario',
                                    15,
                                    '',
                                    true,
                                    'number',
                                    1,
                                    "",
                                    "",
                                    "",
                                    "min='0.01' step='0.01'",
                                    null,
                                    'form-control'
                                ) ?>
                            </div>
                            <div class="col-12 col-sm-6 form-group">
                                <label for="e91_contapagadora">
                                    <?php db_ancora('Conta Pagadora:', 'js_pesquisaConta(true)', 1) ?>
                                </label>
                                <div class="row">
                                    <div class="col-12 col-sm-4 mb-6 pl-0">
                                        <?= db_input(
                                            'e91_contapagadora',
                                            10,
                                            '',
                                            true,
                                            'text',
                                            1,
                                            "onchange='js_pesquisaConta(false);'",
                                            "",
                                            "",
                                            "",
                                            null,
                                            'form-control'
                                        ) ?>
                                    </div>
                                    <div class="col-12 col-sm-8 mb-2 pr-0">
                                        <?= db_input(
                                            'e83_descr',
                                            200,
                                            '',
                                            true,
                                            'text',
                                            3,
                                            "",
                                            "",
                                            "",
                                            "",
                                            null,
                                            'form-control campo-nome-grande'
                                        ) ?>

                                    </div>
                                    <div class="col-12 col-sm-8 mb-2 pr-0">
                                        <?= db_input(
                                            'e91_tipoconta',
                                            200,
                                            '',
                                            true,
                                            'hidden',
                                            3,
                                            "",
                                            "",
                                            "",
                                            "",
                                            null,
                                            'form-control campo-nome-grande'
                                        ) ?>

                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 form-group">
                                <label for="e91_historico" class="required-field">Histórico:</label>
                                <?= db_input(
                                    'e91_historico',
                                    80,
                                    '',
                                    true,
                                    'text',
                                    1,
                                    "",
                                    "",
                                    "",
                                    "",
                                    null,
                                    'form-control'
                                ) ?>
                            </div>
                            <div class="col-12 col-sm-6 form-group">
                                <label for="e91_ordenador" class="required-field">
                                    <?php db_ancora('Ordenador da Liquidação:', "js_pesquisaCGM(true);", 1) ?>
                                </label>
                                <div class="row">
                                    <div class="col-12 col-sm-4 mb-6 pl-0">
                                        <?=
                                        db_input(
                                            'e91_ordenador',
                                            10,
                                            '',
                                            true,
                                            'text',
                                            1,
                                            "onchange='js_pesquisaCGM(false);'",
                                            "",
                                            "",
                                            "",
                                            null,
                                            'form-control'
                                        ) ?>
                                    </div>
                                    <div class="col-12 col-sm-8 mb-2 pr-0">
                                        <?= db_input(
                                            'z01_nome',
                                            200,
                                            '',
                                            true,
                                            'text',
                                            3,
                                            "",
                                            "",
                                            "",
                                            "",
                                            null,
                                            'form-control campo-nome-grande'
                                        ) ?>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-sm-6 form-group">
                                <label for="e91_coditem" class="required-field">
                                    <?php db_ancora('Código do Item:', 'js_pesquisaItem(true)', 1) ?>
                                </label>
                                <div class="row">
                                    <div class="col-12 col-sm-4 mb-6 pl-0">
                                        <?= db_input(
                                            'e91_coditem',
                                            10,
                                            '',
                                            true,
                                            'text',
                                            1,
                                            "onchange='js_pesquisaItem(false);'",
                                            "",
                                            "",
                                            "",
                                            null,
                                            'form-control'
                                        ) ?>
                                    </div>
                                    <div class="col-12 col-sm-8 mb-2 pr-0">
                                        <?= db_input(
                                            'pc01_descricao',
                                            50,
                                            '',
                                            true,
                                            'text',
                                            3,
                                            "",
                                            "",
                                            "",
                                            "",
                                            null,
                                            'form-control'
                                        ) ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 form-group">
                                <label for="e91_dotacao">
                                    <?php db_ancora('Dotação:', 'js_pesquisaDotacao(true)', 1) ?>
                                </label>
                                <div class="row">
                                    <div class="col-12 col-sm-4 mb-4 pl-0">
                                        <?= db_input(
                                            'e91_dotacao',
                                            12,
                                            '',
                                            true,
                                            'text',
                                            1,
                                            "onchange='js_pesquisaDotacao(false);'",
                                            "",
                                            "",
                                            "",
                                            null,
                                            'form-control'
                                        ) ?>
                                    </div>
                                    <div class="col-12 col-sm-8 mb-2 pr-0">
                                        <?= db_input(
                                            'o58_descr',
                                            50,
                                            '',
                                            true,
                                            'text',
                                            3,
                                            "",
                                            "",
                                            "",
                                            "",
                                            null,
                                            'form-control'
                                        ) ?>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </fieldset>
                </form>
            </div>
            <div class="col-12 col-sm-12 mb-2 pr-0">
                <button type="button" class="btn btn-primary" id="btnFiltrar" style="margin: 0 2px;" onclick="js_pesquisarEmpenhos()">Buscar Empenhos</button>
                <button type="button" class="btn btn-success" id="btnLiquidar" style="margin: 0 2px;" onclick="js_liquidarEmpenhos()" disabled>Liquidar Empenhos</button>
            </div>
    </form>

    <div class="row mt-4">
        <div class="col-12" id="containTabelaEmpenhos"></div>
    </div>

    <div class="totalizadores">
        <div class="row">
            <div class="col-md-3">
                <span>
                </span>
            </div>
            <div class="col-md-3">
                <span>
                    Total de Saldo a Liquidar: <span id="total_saldo" class="valor-total">R$ 0,00</span>
                </span>
            </div>
            <div class="col-md-3">
                <span>
                    Quantidade a Liquidar: <span id="quantidade_total" class="valor-total">R$ 0,00</span>
                </span>
            </div>            
            <div class="col-md-3">
                <span>
                    Total de Valor a Liquidar: <span id="total_entregue" class="valor-total">R$ 0,00</span>
                </span>
            </div>
        </div>
    </div>
</body>

</html>

<script>
    const url = 'emp1_liquidacaolote001.RPC.php';
    const oGridEmpenhos = new DBGrid('containTabelaEmpenhos');

    function initGrid()
    {
        oGridEmpenhos.nameInstance = 'oGridEmpenhos';
        oGridEmpenhos.setCheckbox(0);
        oGridEmpenhos.inicializaTooltip();
        oGridEmpenhos.setHeader([
            'Empenho',
            'Credor',
            'Conta Fornecedor',
            'Saldo a Liquidar',
            'Quantidade a Liquidar',
            'Valor Total a Liquidar',
            'Cgm'
        ]);

        oGridEmpenhos.setCellAlign([
            'center',
            'left',
            'left',
            'center',
            'center',
            'center'
        ]);

        oGridEmpenhos.setCellWidth([
            '80px',
            '235px',
            'auto',
            'auto',
            '80px',
            'auto',

        ]);

        oGridEmpenhos.allowSelectColumns(true);
        oGridEmpenhos.setHeight(350);
        oGridEmpenhos.aHeaders[7].lDisplayed = false;
        oGridEmpenhos.showV2(document.getElementById('containTabelaEmpenhos'));
        atualizarTotaisSelecionados();
    }

    function js_pesquisaConta(mostra) 
    {
        if (mostra == true) {
            let sUrl = 'func_contapagadora_view.php?funcao_js=parent.carregaContaAncora|e83_conta|e83_descr|e83_codtipo';

            if (typeof db_iframe_compra != 'undefined') {
                db_iframe_compra.jan.location.href = sUrl;
                db_iframe_compra.setAltura("100%");
                db_iframe_compra.setLargura("100%");
                db_iframe_compra.setPosX("0");
                db_iframe_compra.setPosY("0");
                db_iframe_compra.setCorFundoTitulo('#316648');
                db_iframe_compra.show();
                return false;
            }

            let frame = js_OpenJanelaIframe(
                '',
                'db_iframe_compra',
                sUrl,
                'Pesquisa',
                false,
                '0',
                '1'
            );

            if (frame) {
                frame.setAltura("100%");
                frame.setLargura("100%");
                frame.setPosX("0");
                frame.setPosY("0");
                frame.hide();
                frame.setCorFundoTitulo('#316648');
                db_iframe_compra.show();
            }
        } else {

            coditem = document.getElementById('e91_contapagadora').value;
            if (coditem != '') {

                js_OpenJanelaIframe(
                    'top.corpo',
                    'db_iframe_compra',
                    'func_contapagadora_view.php?pesquisa_chave=' + coditem + '&funcao_js=parent.carregaConta',
                    'Pesquisa', false
                );

            } else {
                document.getElementById('e91_contapagadora').value = "";
                document.getElementById('e83_descr').value = "";
            }
        }
    }

    function carregaContaAncora(cod, desc,tipo) 
    {  

        document.getElementById('e91_tipoconta').value = tipo;
        document.getElementById('e91_contapagadora').value = cod;
        document.getElementById('e83_descr').value = desc;
        validateChangeInteger('e91_contapagadora')
        db_iframe_compra.hide();
    }

    function carregaConta(chave,erro,tipo) 
    {
        document.getElementById('e91_tipoconta').value = tipo;
        document.getElementById('e83_descr').value = chave;
        if (erro == true) {
            document.getElementById('e91_contapagadora').value = "";
            document.getElementById('e83_descr').value = "";
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Item não encontrado!',
            });
        }
    }

    function js_pesquisaCGM(mostra) 
    {

        if (mostra == true) {
            let sUrl = 'func_cgm_view.php?funcao_js=parent.carregaCgmAncora|z01_numcgm|z01_nome|tipo&filtro=1';
            if (typeof db_iframe_cgm != 'undefined') {
                db_iframe_cgm.jan.location.href = sUrl;
                db_iframe_cgm.setAltura("100%");
                db_iframe_cgm.setLargura("100%");
                db_iframe_cgm.setPosX("0");
                db_iframe_cgm.setPosY("0");
                db_iframe_cgm.setCorFundoTitulo('#316648');
                db_iframe_cgm.show();
                return false;
            }

            let frame = js_OpenJanelaIframe(
                '',
                'db_iframe_cgm',
                sUrl,
                'Pesquisa',
                false,
                '0',
                '1'
            );

            if (frame) {
                frame.setAltura("100%");
                frame.setLargura("100%");
                frame.setPosX("0");
                frame.setPosY("0");
                frame.hide();
                frame.setCorFundoTitulo('#316648');
                db_iframe_cgm.show();
            }
        } else {

            numcgm = document.getElementById('e91_ordenador').value;
            if (numcgm != '') {

                js_OpenJanelaIframe(
                    'top.corpo',
                    'db_iframe_cgm',
                    'func_cgm_view.php?pesquisa_chave=' + numcgm + '&funcao_js=parent.carregaCgm',
                    'Pesquisa', false
                );

            } else {
                document.getElementById('e91_ordenador').value = "";
                document.getElementById('z01_nome').value = "";
            }
        }
    }

    function carregaCgmAncora(cod, desc,tipo) 
    {
        
        if (tipo == 'JURIDICA') {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'É obrigatório que o ordenador seja uma pessoa física!',
            });

            document.form1.e91_ordenador.value = '';
            document.form1.z01_nome.value = '';
            document.form1.e91_ordenador.focus();
        } else {
            document.getElementById('e91_ordenador').value = cod;
            document.getElementById('z01_nome').value = desc;
            validateChangeInteger('e91_ordenador')
        }
        db_iframe_cgm.hide();
    }

    function carregaCgm(erro, chave,tipo) 
    {
        
        if (tipo == 'JURIDICA') {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'É obrigatório que o ordenador seja uma pessoa física!',
            });

            document.form1.e91_ordenador.value = '';
            document.form1.z01_nome.value = '';
            document.form1.e91_ordenador.focus();
        } else {
            document.getElementById('z01_nome').value = chave;

            if (erro == true) {
                document.getElementById('e91_ordenador').value = "";
                document.getElementById('z01_nome').value = "";
                Swal.fire({
                    icon: 'warning',
                    title: 'Atenção!',
                    text: 'Responsável não encontrado!',
                });
            }
        }

        
    }

    function js_pesquisaItem(mostra) 
    {

        if (mostra == true) {
            let sUrl = 'func_itemcompras_view.php?taxatabela=false&funcao_js=parent.carregaItemAncora|pc01_codmater|pc01_descrmater';

            if (typeof db_iframe_item != 'undefined') {
                db_iframe_item.jan.location.href = sUrl;
                db_iframe_item.setAltura("100%");
                db_iframe_item.setLargura("100%");
                db_iframe_item.setPosX("0");
                db_iframe_item.setPosY("0");
                db_iframe_item.setCorFundoTitulo('#316648');
                db_iframe_item.show();
                return false;
            }

            let frame = js_OpenJanelaIframe(
                '',
                'db_iframe_item',
                sUrl,
                'Pesquisa',
                false,
                '0',
                '1'
            );

            if (frame) {
                frame.setAltura("100%");
                frame.setLargura("100%");
                frame.setPosX("0");
                frame.setPosY("0");
                frame.hide();
                frame.setCorFundoTitulo('#316648');
                db_iframe_item.show();
            }
        } else {

            coditem = document.getElementById('e91_coditem').value;
            if (coditem != '') {

                js_OpenJanelaIframe(
                    'top.corpo',
                    'db_iframe_item',
                    'func_itemcompras_view.php?pesquisa_chave=' + coditem + '&funcao_js=parent.carregaItem',
                    'Pesquisa', false
                );

            } else {
                document.getElementById('e91_coditem').value = "";
                document.getElementById('pc01_descricao').value = "";
            }
        }
    }

    function carregaItemAncora(cod, desc) 
    {
        
        document.getElementById('e91_coditem').value = cod;
        document.getElementById('pc01_descricao').value = desc;
        validateChangeInteger('e91_coditem')
        db_iframe_item.hide();
    }

    function carregaItem(chave,erro) 
    {
        
        document.getElementById('pc01_descricao').value = chave;
        if (erro == true) {
            document.getElementById('e91_coditem').value = "";
            document.getElementById('pc01_descricao').value = "";
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Item não encontrado!',
            });
        }
    }

    function js_pesquisaDotacao(mostra) 
    {

        if (mostra == true) {
            let sUrl = 'func_dotacao_view.php?funcao_js=parent.carregaDotacaoAncora|o58_coddot|o56_descr';

            if (typeof db_iframe_dotacao != 'undefined') {
                db_iframe_dotacao.jan.location.href = sUrl;
                db_iframe_dotacao.setAltura("100%");
                db_iframe_dotacao.setLargura("100%");
                db_iframe_dotacao.setPosX("0");
                db_iframe_dotacao.setPosY("0");
                db_iframe_dotacao.setCorFundoTitulo('#316648');
                db_iframe_dotacao.show();
                return false;
            }

            let frame = js_OpenJanelaIframe(
                '',
                'db_iframe_dotacao',
                sUrl,
                'Pesquisa',
                false,
                '0',
                '1'
            );

            if (frame) {
                frame.setAltura("100%");
                frame.setLargura("100%");
                frame.setPosX("0");
                frame.setPosY("0");
                frame.hide();
                frame.setCorFundoTitulo('#316648');
                db_iframe_dotacao.show();
            }
        } else {

            coddot = document.getElementById('e91_dotacao').value;
            if (coddot != '') {

                js_OpenJanelaIframe(
                    'top.corpo',
                    'db_iframe_dotacao',
                    'func_dotacao_view.php?pesquisa_chave=' + coddot + '&funcao_js=parent.carregaDotacao',
                    'Pesquisa', false
                );

            } else {
                document.getElementById('e91_dotacao').value = "";
                document.getElementById('o58_descr').value = "";
            }
        }
    }

    function carregaDotacaoAncora(cod, desc) 
    {

        document.getElementById('e91_dotacao').value = cod;
        document.getElementById('o58_descr').value = desc;
        validateChangeInteger('e91_dotacao')
        db_iframe_dotacao.hide();
    }

    function carregaDotacao(chave,erro) 
    {
        document.getElementById('o58_descr').value = chave;
        if (erro == true) {
            document.getElementById('e91_dotacao').value = "";
            document.getElementById('o58_descr').value = "";
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Item não encontrado!',
            });
        }
    }

    function js_buscarEmpenhos(numeroEmpenho)
    {
        js_OpenJanelaIframe('top.corpo', 'db_iframe_empempenho', 'func_empempenho001.php?e60_numemp=' + numeroEmpenho, 'Pesquisa', true);
    }


    function js_pesquisarEmpenhos() 
    {

        if (!js_validaCamposBuscar()) {
            return false;
        }
        
        let oParam = new Object();
        oParam.exec = 'pesquisarEmpenhos';
        oParam.e91_dataliq = $F('e91_dataliq');
        oParam.e91_quantidade = $F('e91_quantidade');
        oParam.e91_valorunitario = $F('e91_valorunitario');
        oParam.e91_contapagadora = $F('e91_contapagadora');
        oParam.e91_historico = $F('e91_historico');
        oParam.e91_ordenador = $F('e91_ordenador');
        oParam.e91_coditem = $F('e91_coditem');
        oParam.e91_dotacao = $F('e91_dotacao');

        oGridEmpenhos.showLoading();
        new Ajax.Request(
            url,
            {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParam),
                onComplete: (oAjax) => {
                let oRetorno = JSON.parse(oAjax.responseText);
                oGridEmpenhos.clearAll(true);

                if(oRetorno.data.length <= 0){
                    Swal.fire({
                        icon: 'warning',
                        title: 'Atenção!',
                        text: 'Ops, nenhum dado foi encontrado.',
                    });
                    document.getElementById('btnLiquidar').disabled = true;
                } else {
                    document.getElementById('btnLiquidar').disabled = false;
                }

                oRetorno.data.forEach(function(oValue, iSeq){
                    let valorEntregue = $F('e91_quantidade') * $F('e91_valorunitario');  

                    let aLinha = new Array();

                    let selectConta = '<select class="form-control conta-fornecedor" data-empenho="'+oValue.empenho+'" onclick="event.stopPropagation()">';
                    
                    if (oValue.conta && Array.isArray(oValue.conta)) {
                        oValue.conta.forEach(function(conta) {
                            const value = conta.value || 0;
                            const text = conta.text || "Sem conta definida";
                            const selected = (conta.tipo === 1) ? ' selected' : '';
                            
                            selectConta += `<option value="${value}"${selected}>${text}</option>`;
                        });
                    } else {
                        selectConta += '<option value="0">Sem conta definida</option>';
                    }
                    
                    selectConta += '</select>';

                    aLinha[0] = `<span class="empenho-link" 
                                    data-empenho="${oValue.numeroempenho}"
                                    style="color: #316648; text-decoration: underline; cursor: pointer;">
                                    ${oValue.empenho.replace(/[^0-9\/]/g, '').trim()}
                                </span>`;
                    aLinha[1] = `${oValue.cgccpf} - ${oValue.nome}` || '';
                    aLinha[2] = `<div class="grid-selectable">${selectConta}</div>`;
                    aLinha[3] = formatMoeda(oValue.saldo || 0);
                    aLinha[4] = $F('e91_quantidade');
                    aLinha[5] = formatMoeda(valorEntregue || 0);
                    aLinha[6] = oValue.cgm || '';
                
                    oGridEmpenhos.addRow(aLinha);
                });

                oGridEmpenhos.renderRows();
                atualizarTotaisSelecionados();
                oGridEmpenhos.hideLoading();
                oGridEmpenhos.fixedColumns(0, 1);
                
                document.on('click', '.empenho-link', function(e, el) {
                    e.stop();
                    js_buscarEmpenhos(el.readAttribute('data-empenho'));
                });
                oGridEmpenhos.setCellSelectable(true);

                
                document.on('change', '.conta-fornecedor', function(e, select) {
                    e.stop();
                    const empenho = select.readAttribute('data-empenho');
                    const contaSelecionada = select.value;
                    console.log(`Empenho: ${empenho}, Conta selecionada: ${contaSelecionada}`);
                });
                
                document.on('click', '.grid-selectable', function(e, el) {
                    let row = el.up('.DBGridRow');
                    if (row) {
                        row.simulate('click');
                    }
                });
            }
               
            }
            
        );
    }

    async function js_liquidarEmpenhos() 
    {

        var aEventos = oGridEmpenhos.getSelection("object");
        
        if (!js_validaCamposObrigatorios()) {
            return false;
        }

        if (aEventos.length == 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Ops, nenhum empenho foi selecionado.',
            });
            return false;
        }

        const resultado = await Swal.fire({
            icon: 'question',
            title: 'Confirmação',
            html: 'Confirma a liquidação dos empenhos selecionados?',
            showCancelButton: true,
            confirmButtonText: 'Sim',
            cancelButtonText: 'Não'
        });

        if (!resultado.isConfirmed) {
            return false;
        }

        Swal.fire({
            title: 'Processando...',
            html: 'Aguarde, liquidando empenhos...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        let oParam    = new Object();
        oParam.exec   = 'liquidarEmpenhos';
        oParam.e91_dataliq    = $F('e91_dataliq');
        oParam.e91_quantidade = $F('e91_quantidade');
        oParam.e91_valorunitario = $F('e91_valorunitario');
        oParam.e91_contapagadora = $F('e91_contapagadora');
        oParam.e91_tipoconta = $F('e91_tipoconta');
        oParam.e91_historico = $F('e91_historico');
        oParam.e91_ordenador = $F('e91_ordenador');
        oParam.e91_coditem = $F('e91_coditem');
        oParam.e91_dotacao = $F('e91_dotacao');
        oParam.empenhos    = new Array();

        for (var i = 0; i < aEventos.length; i++) {

            with(aEventos[i]) {
                var evento = new Object();
                evento.Empenho        = aCells[1].getValue();
                evento.credor         = aCells[2].getValue();
                let contaValue = aCells[3].getValue();
                let contaSelecionada = '0';
                
                if (typeof contaValue === 'string' && contaValue.includes('select')) {
                    let empenhoAtual = evento.Empenho.replace(/[^0-9\/]/g, '').trim();
                    let selectElement = document.querySelector(`.conta-fornecedor[data-empenho="${empenhoAtual}"]`);
                    contaSelecionada = selectElement ? selectElement.value : '0';
                } else {
                    contaSelecionada = contaValue;
                }
                
                evento.conta = contaSelecionada;
                evento.saldoaliquidar = aCells[4].getValue();
                evento.quantidade     = aCells[5].getValue();
                evento.valorentregue  = aCells[6].getValue();
                evento.cgm            = aCells[7].getValue();
                oParam.empenhos.push(evento);
            }
        }
       
        new Ajax.Request(
            url, {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParam),
                onComplete: function(oAjax) {
                    Swal.close();
                    let oRetorno = JSON.parse(oAjax.responseText);
                    if (oRetorno.status == 200) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Sucesso!',
                            text: 'Liquidação realizada com sucesso!',
                        });
                        js_emitir(oRetorno.e50_codord);
                        js_pesquisarEmpenhos();
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Atenção!',
                                text: oRetorno.message,
                        });
                    }
                },
                onException: function() {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro!',
                        text: 'Ocorreu um erro inesperado durante o processamento.',
                    });
                }
            }
        );
    }

    function js_emitir(codordem){
        jan = window.open('emp2_emiteliqlote002.php?codordem=' + codordem,'', 'width=' + (screen.availWidth - 5) + ',height=' + (screen.availHeight - 40) + ',scrollbars=1,location=0');
        jan.moveTo(0,0);

        const oParam = new Object();
        oParam.exec = 'solicitarAssinatura';
        oParam.ordens = codordem;

        const oAjax = new Ajax.Request(
            url,
            {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParam),
                onComplete: function(oAjax) {
                    Swal.close();
                    let oRetorno = JSON.parse(oAjax.responseText);
                    if (oRetorno.status !== 200) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Atenção!',
                            text: oRetorno.message,
                        });
                    }
                },
            }
        );
    }

    function js_validaCamposBuscar() 
    {
        const camposObrigatorios = [
            'e91_quantidade',
            'e91_valorunitario',
            'e91_coditem'

        ];

        const camposNome = [
            'Quantidade',
            'Valor Unitário',
            'Código do Item'
        ];

        let mensagem = '';
        camposObrigatorios.forEach((campo, idx) => {
            if ($F(campo).trim() === '') {
                mensagem += '* Campo ' + camposNome[idx] + ' é obrigatório.<br>';
            }
        });

        if (mensagem !== '') {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                html: mensagem,
            });
            return false;
        }

        return true;
    }

    function js_validaCamposObrigatorios() 
    {
        const camposObrigatorios = [
            'e91_dataliq',
            'e91_quantidade',
            'e91_valorunitario',
            'e91_historico',
            'e91_ordenador',
            'e91_coditem'
        ];

        const camposNome = [
            'Data da Liquidação',
            'Quantidade',
            'Valor Unitário',
            'Histórico',
            'Ordenador da Liquidação',
            'Código do Item'
        ];

        let mensagem = '';
        camposObrigatorios.forEach((campo, idx) => {
            if ($F(campo).trim() === '') {
                mensagem += '* Campo ' + camposNome[idx] + ' é obrigatório.<br>';
            }
        });

        if (mensagem !== '') {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                html: mensagem,
            });
            return false;
        }

        return true;
    }

    function formatMoeda(valor) 
    {
        return Number(valor).toLocaleString('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        });
    }

    function init() 
    {
        initGrid();
    }

    function validateChangeInteger(id, integer = true) 
    {
        const inputElement = document.getElementById(id);

        if (!inputElement) return false;

        const validator = initializeValidationInput(inputElement);

        const isValid = validator.validate();
        if (!isValid) {
            if (integer) {
                inputElement.value = inputElement.value.replace(/\D/g, '').substr(0, 10);
            }
            return false;
        }

        return true;
    }

    function validateChange(id, value = true) 
    {
        const inputElement = document.getElementById(id);

        if (!inputElement) return false;

        const validator = initializeValidationInput(inputElement);

        const isValid = validator.validate();
        if (!isValid) {
            return false;
        }

        return true;
    }
              
    function atualizarTotaisSelecionados() 
    {

        let totalSaldo = 0;
        let quantidade = 0;
        let totalEntregue = 0;

        const selecionados = oGridEmpenhos.getSelection();

        selecionados.forEach(function(linha) {
            totalSaldo += parseFloat((linha[4] || '0').replace(/[^\d,.-]/g, '').replace('.', '').replace(',', '.')) || 0;
            totalEntregue += parseFloat((linha[6] || '0').replace(/[^\d,.-]/g, '').replace('.', '').replace(',', '.')) || 0;
            quantidade += parseFloat(linha[5]);
        });

        document.getElementById('total_saldo').textContent = formatMoeda(totalSaldo);
        document.getElementById('quantidade_total').textContent = quantidade;
        document.getElementById('total_entregue').textContent = formatMoeda(totalEntregue);

        document.getElementById('btnLiquidar').disabled = selecionados.length === 0;
    }

    function setupTabindex() 
    {
        const tabbableFields = [
            'e91_dataliq', 'e91_quantidade', 'e91_valorunitario','e91_contapagadora', 
            'e91_historico','e91_ordenador', 'e91_coditem','e91_dotacao'
        ];
        
        $$('input, select, textarea').each(function(el) {
            el.tabIndex = -1;
        });
        
        tabbableFields.each(function(id) {
            const el = $(id);
            if (el) el.tabIndex = 1;
        });
    }

    document.observe('dom:loaded', setupTabindex);
    
    init();

    document.getElementById('containTabelaEmpenhos').addEventListener('click', function(event) {
        
        if (event.target.type === 'checkbox' || oGridEmpenhos.getSelection().length >= 0) {
            atualizarTotaisSelecionados();
        }
    });

    function limparGridEmpenhos() {
        oGridEmpenhos.clearAll(true);
        atualizarTotaisSelecionados();
        document.getElementById('btnLiquidar').disabled = true;
    }

    // Adiciona o evento para limpar o grid ao alterar os campos
    document.getElementById('e91_valorunitario').addEventListener('change', limparGridEmpenhos);
    document.getElementById('e91_quantidade').addEventListener('change', limparGridEmpenhos);
    document.getElementById('e91_coditem').addEventListener('change', limparGridEmpenhos);
</script>