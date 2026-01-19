<?php
    require_once 'libs/db_stdlib.php';
    require_once 'libs/db_conecta.php';
    require_once 'libs/db_sessoes.php';
    require_once 'libs/db_usuariosonline.php';
    require_once 'dbforms/db_funcoes.php';
?>

<html>
<head>
    <title>DBSeller Inform&aacute;tica Ltda - P&aacute;gina Inicial</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <?php
        db_app::load('scripts.js');
        db_app::load('prototype.js');
        db_app::load('strings.js');
        db_app::load('arrays.js');
        db_app::load('windowAux.widget.js');
        db_app::load('datagrid.widget.js');
        db_app::load('dbmessageBoard.widget.js');
        db_app::load('dbcomboBox.widget.js');
        db_app::load('dbtextField.widget.js');
        db_app::load('dbtextFieldData.widget.js');
        db_app::load('DBInputHora.widget.js');
        db_app::load('datagrid/plugins/DBOrderRows.plugin.js');;
        db_app::load('datagrid/plugins/DBHint.plugin.js');
        db_app::load('estilos.css');
        db_app::load('estilos.bootstrap.css');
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
            margin-top: 20px; /* Espaï¿½o acima do container */
            background-color: #FFFFFF;
            padding: 20px;
            max-width: 100%; /* Largura mï¿½xima do conteï¿½do */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Sombra leve */
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .tdleft {
            text-align: left;
        }
        .tdright {
            text-align: right;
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

        #body-container-gridAutorizacoes tbody tr td:nth-child(1){
            text-align: center !important;
        }
    </style>
</head>

<body class="container">
    <form name="form1" method="post" action="" style="margin: 10px auto; max-width: 1024;">
        <fieldset class="p-4">
            <legend>Autorizações de Empenho</legend>                
            <div class="row">
                <div class="col-12 col-sm-2 form-group" style="margin-bottom: 10px;">
                    <label for="iCodigoEmpenhoInicial">
                        <b><?= db_ancora('Código Inicio: ', 'pesquisaAutorizacaoInicial(true);', 1); ?></b>
                    </label>
                    <?php
                        db_input(
                            'iCodigoEmpenhoInicial',
                            4,
                            1,
                            true,
                            'text',
                            1,
                            "onchange='pesquisaAutorizacaoInicial(false)'",
                            '',
                            '',
                            '',
                            null,
                            'form-control'
                        );
                    ?>
                </div>
                <div class="col-12 col-sm-2 form-group" style="margin-bottom: 10px;">
                    <label for="iCodigoEmpenhoFinal">
                        <b><?php db_ancora('Código Final:', 'pesquisaAutorizacaoFinal(true);', 1); ?></b>
                    </label>
                    <?php
                        db_input(
                            'iCodigoEmpenhoFinal',
                            4,
                            1,
                            true,
                            'text',
                            1,
                            "onchange='pesquisaAutorizacaoFinal(false)'",
                            '',
                            '',
                            '',
                            null,
                            'form-control'
                        );
                    ?>
                </div>
                <div class="col-12 col-sm-2 form-group" style="padding: 13px 2px 0;">
                    <button type="button" class="btn btn-success" id="btnProcessar" onclick="js_getAutorizacoes();">Processar</button>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-sm-2 form-group" style="margin-bottom: 10px;">
                    <label for="atualizarDataPara">
                        <b>Atualizar para:</b>
                    </label>
                    <?php
                        db_input(
                            'atualizarDataPara',
                            4,
                            '',
                            true,
                            'date',
                            1,
                            "",
                            '',
                            '',
                            '',
                            '',
                            'form-control',
                            [
                                'validate-required' => 'true',
                                'validate-date' => 'true',
                                'validate-date-message' => 'Informe uma data válida'
                            ]
                        );
                    ?>
                </div>
                <div class="col-12 col-sm-1 form-group" style="padding: 13px 2px 0;">
                    <button type="button" class="btn btn-success" id="btnAplicar" onclick="aplicarData();">Aplicar</button>
                </div>
            </div>
        </fieldset>

        <div class="row">
            <div class="col-12">
                <div id='ctnGridAutorizacoes'></div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 mt-4">
                <button type="button" class="btn btn-success" id="btnAplicar" onclick="atualizarData();">Atualizar</button>
            </div>
        </div>
    </form>
</body>
<script>
    const oGridAutorizacoes          = new DBGrid('gridAutorizacoes');
    oGridAutorizacoes.nameInstance = 'oGridAutorizacoes';
    oGridAutorizacoes.setCheckbox(0);
    oGridAutorizacoes.setCellWidth( [ '12%', '65%', '20%'] );
    oGridAutorizacoes.setHeader( [ 'Código', 'Resumo', 'Data'] );
    oGridAutorizacoes.setCellAlign( [ 'center', 'center', 'center'] );
    oGridAutorizacoes.setHeight(320);
    oGridAutorizacoes.show($('ctnGridAutorizacoes'));
    let aOrcamentos = [];
    let sInicialFinal = '';

    const sUrlRpc = "web/configuracao/configuracao/procedimentos/manutencao-de-dados/manutencao-lancamentos-patrimonial/controle-de-datas/autorizacao-de-empenho/empautoriza";

    function pesquisaAutorizacaoInicial(mostra){
        if(mostra==true){
            js_OpenJanelaIframe('CurrentWindow.corpo','db_iframe_empautoriza','func_empautoriza.php?funcao_js=parent.preencheCodigoEmpenhoInicialPorAncora|e54_autori','Pesquisa',true);
            return;
        }

        js_OpenJanelaIframe('CurrentWindow.corpo','db_iframe_empautoriza','func_empautoriza.php?pesquisa_chave='+document.form1.iCodigoEmpenhoInicial.value+'&funcao_js=parent.preencheCodigoEmpenhoInicialManualmente','Pesquisa',false);
        return;
        
    }


    function pesquisaAutorizacaoFinal(mostra){
        if(mostra==true){
            js_OpenJanelaIframe('CurrentWindow.corpo','db_iframe_empautoriza','func_empautoriza.php?funcao_js=parent.preencheCodigoEmpenhoFinalPorAncora|e54_autori','Pesquisa',true);
            return;
        }

        js_OpenJanelaIframe('CurrentWindow.corpo','db_iframe_empautoriza','func_empautoriza.php?pesquisa_chave='+document.form1.iCodigoEmpenhoFinal.value+'&funcao_js=parent.preencheCodigoEmpenhoFinalManualmente','Pesquisa',false);
        return;
        
    }

    function preencheCodigoEmpenhoInicialPorAncora(codigoEmpenho,erro){
        document.getElementById('iCodigoEmpenhoInicial').value = codigoEmpenho;
        db_iframe_empautoriza.hide();
    }

    function preencheCodigoEmpenhoInicialManualmente(codigoEmpenho,erro){
        if(erro){
            document.getElementById('iCodigoEmpenhoInicial').value = "";
            return;
        }
    }

    function preencheCodigoEmpenhoFinalPorAncora(codigoEmpenho,erro){
        document.getElementById('iCodigoEmpenhoFinal').value = codigoEmpenho;
        db_iframe_empautoriza.hide();
    }

    function preencheCodigoEmpenhoFinalManualmente(codigoEmpenho,erro){
        if(erro == true){
            document.getElementById('iCodigoEmpenhoFinal').value = "";
            return;
        }
    }

    function js_getAutorizacoes() {
        iCodigoEmpenhoInicial = document.getElementById('iCodigoEmpenhoInicial').value;
        iCodigoEmpenhoFinal = document.getElementById('iCodigoEmpenhoFinal').value;

        if(iCodigoEmpenhoFinal == ""){
            iCodigoEmpenhoFinal = iCodigoEmpenhoInicial;
        }

        if((iCodigoEmpenhoInicial == "" && iCodigoEmpenhoFinal == "") || iCodigoEmpenhoInicial == ""){
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Usuário: preencha os códigos das autorizacões de empenho.',
            });
            return false;
        }

        Swal.fire({
            title: 'Aguarde...',
            text: 'Estamos processando sua solicitação.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        const oAjax = new Ajax.Request(

            `${sUrlRpc}/getByPrimaryKeyRange/${iCodigoEmpenhoInicial}/${iCodigoEmpenhoFinal}`,
            {
                method: 'get',
                onComplete: js_retornoAutorizacoes
            });
    }

    function js_retornoAutorizacoes(oAjax){

        Swal.close();
        
        const oRetorno = eval('(' + oAjax.responseText + ')');

        if (oAjax.status !== 200) {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                html: oRetorno.responseMessage,
            });
            oGridAutorizacoes.clearAll(true);
            return;
        }

        aAutorizacoes = oRetorno.autorizacoes;

        oGridAutorizacoes.clearAll(true);
        aAutorizacoes.each(function (oAutorizacao, iAutorizacao) {
            const aLinha = [];
            aLinha.push(oAutorizacao.e54_autori);
            aLinha.push(oAutorizacao.e54_resumo.urlDecode());
            const sDBDataFormatada = oAutorizacao.e54_emiss.split('-').reverse().join('/');
            const sDBData = oAutorizacao.e54_emiss.length ? sDBDataFormatada : '';
            const iData = new DBTextFieldData(
                'oDBTextFieldData' + iAutorizacao,
                'oDBTextFieldData' + iAutorizacao,
                sDBData,
                10
            ).toInnerHtml();
            aLinha.push(iData);
            oGridAutorizacoes.addRow(aLinha);
        });
        oGridAutorizacoes.renderRows();

    }

    function aplicarData() {
        if (oGridAutorizacoes.aRows.length == 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                html: 'Nenhuma Autorização de Empenho listada para atualizar data!',
            });
            return;
        }

        const atualizarDataPara = $F('atualizarDataPara').split("-").reverse().join("/");

        if (atualizarDataPara.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                html: 'Insira uma data para atualizar as autorizações!',
            });
            return;
        }

        if (!oGridAutorizacoes.getSelection('array').length) {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                html: 'Nenhum autorização selecionada para atualizar data!',
            });
            return;
        }

        const iLinhas = oGridAutorizacoes.aRows.length;

        for (let i = 0; i < iLinhas; i++) {
            if (oGridAutorizacoes.aRows[i].isSelected) {
                let oCheckGrid = document.getElementById(
                    oGridAutorizacoes.aRows[i].aCells[3].getId()
                ).firstChild;

                oCheckGrid.value = atualizarDataPara;
            }
        }
    }

    function atualizarData(){
        let autorizacoesSelecionadas = oGridAutorizacoes.getSelection();
        if(autorizacoesSelecionadas.length == 0){
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                html: 'Selecione uma autorização para atualizar!',
            });
        }

        let dados = {};

        autorizacoesSelecionadas.forEach(autorizacao => {
            dados[autorizacao[1]] = autorizacao[3];
        });

        if (Object.keys(dados).length === 0) {
            Swal.fire({
            icon: 'warning',
            title: 'Atenção!',
            html: 'Nenhuma autorização selecionada!',
            });
            return;
        }

        Swal.fire({
            title: 'Aguarde...',
            text: 'Estamos processando sua solicitação.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });


        const oAjax = new Ajax.Request(
            `${sUrlRpc}/updateDateByIds`,
            {
                method: 'post', 
                parameters: { dados: JSON.stringify(dados) }, 
                onComplete: retornoAtualizacao,

            }
        );

    }

    function retornoAtualizacao(oAjax){
        Swal.close();
        const oRetorno = eval('(' + oAjax.responseText + ')');
        if(oAjax.status == 200) {
            Swal.fire({
                icon: 'success',
                title: 'Sucesso!',
                html: oRetorno.responseMessage,
            });
        } else {   
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                html: oRetorno.responseMessage,
            });
        }
    }

    function limparCampos(){
        document.getElementById('iCodigoEmpenhoInicial').value = "";
        document.getElementById('iCodigoEmpenhoFinal').value = "";
        document.getElementById('atualizarDataPara').value = "";
        oGridAutorizacoes.clearAll(true);
    }

</script>

</html>
<?php
db_menu(db_getsession('DB_id_usuario'), db_getsession('DB_modulo'), db_getsession('DB_anousu'), db_getsession('DB_instit'));
?>
