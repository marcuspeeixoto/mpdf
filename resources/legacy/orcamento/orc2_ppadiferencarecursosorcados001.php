<?php
require("libs/db_stdlib.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("libs/db_liborcamento.php");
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
        db_app::load("ppaUserInterface.js");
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
                width: 50%;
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
                white-space: nowrap;
            }

            fieldset {
                padding: 10px;
            }

            .required-field::after {
                content: " *";
                color: red;                
            }

            .campo-nome-grande {
                width: 100% !important;
                max-width: 100%;
            }

            .select-container {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                height: 47px;
            }

            .select-container select {
                flex: 1;
            }     

            .mt-2-5 {
                margin-top: 0.9rem;
            }

        </style>
    </head>
    <body class="container">
        <form name="form1" id="form1" method="post">
            <fieldset >
                <legend><b>Diferença dos Recursos Orçados PPA</b></legend>
                <div class="row">
                    <div class="col-2 form-group mb-2">
                        <label for='o05_ppalei' class='required-field'>
                            <? db_ancora('Lei do PPA:', 'js_pesquisaPpaLei(true)', 1); ?>
                        </label>
                        <?= 
                            db_input(
                                'o05_ppalei',
                                10,
                                1,
                                true,
                                'text',
                                2,
                                "onchange='js_pesquisaPpaLei(false);'",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                    <div class="col-10 mt-2-5 form-group">
                        <?= db_input(
                            'o01_descricao',
                            200,
                            3,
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
                <div class='row'>
                    <div class="col-6 mb-2 pr-0 select-container ">
                    <label for='ppaversao' class='required-field'>Versão: </label>
                        <?= db_select('ppaversao', 
                            [
                                0 => ' Selecione',
                            ],
                            true,
                            2,
                            'disabled');
                        ?>
                    </div>
                    <div class="col-6 mb-2 pr-0 select-container ">
                    <label for='ppaano' class='required-field'>Ano: </label>
                        <?= db_select('ppaano', 
                            [
                                0 => ' Selecione',
                            ],
                            true,
                            2,
                            'disabled');
                        ?>
                    </div>
                </div>
                <div class='row'>
                    <div class="col-6 mb-2 pr-0 select-container ">
                        <label for='agrupaFontes' class='required-field'>Agrupar Fontes: </label>
                            <?= db_select(
                                    'agrupaFontes', 
                                    [
                                        0 => ' Não',
                                        1 => ' Sim',
                                    ],
                                    true,
                                    2
                                );
                            ?>
                    </div>
                </div>
                <div class='row'>
                    <div class="col-12 mb-2 pr-0">
                        <?
                            db_selinstit('', 500, 150);
                        ?>
                    </div>
                </div>
                <div class="col-12 col-sm-12 mb-2 pr-0">
                    <button type="button" class="btn btn-success" id="btnEditar" style="margin: 0 2px;" onclick="js_emiteRelatorio()">Emitir Relatorio</button>
                </div>
            </fieldset>
        </form>
    </body>
</html>

<script>
    function js_pesquisaPpaLei(mostra) 
    {
        if (mostra == true) {
            let sUrl = 'func_ppalei.php?funcao_js=parent.js_carregaPpaLeiAncora|o01_sequencial|o01_descricao|o01_anoinicio';

            if (typeof db_iframe_ppalei != 'undefined') {
                db_iframe_ppalei.jan.location.href = sUrl;
                db_iframe_ppalei.setAltura("100%");
                db_iframe_ppalei.setLargura("100%");
                db_iframe_ppalei.setPosX("0");
                db_iframe_ppalei.setPosY("0");
                db_iframe_ppalei.setCorFundoTitulo('#316648');
                db_iframe_ppalei.show();
                return false;
            }

            let frame = js_OpenJanelaIframe(
                '',
                'db_iframe_ppalei',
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
                db_iframe_ppalei.show();
            }
        } else {
        Swal.fire({
            title: 'Processando...',
            html: 'Aguarde...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
            coditem = document.getElementById('o05_ppalei').value;
            if (coditem != '') {

                js_OpenJanelaIframe(
                    'top.corpo',
                    'db_iframe_ppalei',
                    'func_ppalei.php?pesquisa_chave=' + coditem + '&anoInicial=1&funcao_js=parent.js_carregaPpaLei',
                    'Pesquisa', false
                );

            } else {
                document.getElementById('o05_ppalei').value = "";
                document.getElementById('o01_descricao').value = "";
            }
        }
    }

    function js_carregaPpaLeiAncora(cod, desc, ano) 
    {  
        document.getElementById('o05_ppalei').value = cod;
        document.getElementById('o01_descricao').value = desc;
        js_carregaAno(Number(ano));
        js_carregaVersao(cod);
        db_iframe_ppalei.hide();

    }

    function js_carregaPpaLei(desc, erro, ano) 
    {        
        if (erro == true) {
            Swal.close();
            document.getElementById("ppaano").disabled = true;
            document.getElementById('o05_ppalei').value = "";
            document.getElementById('o01_descricao').value = "";
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Item não encontrado!',
            });
        }
        js_carregaVersao($F('o05_ppalei'));
        js_carregaAno(ano);
        document.getElementById('o01_descricao').value = desc;
        Swal.close();
    }

    function js_carregaVersao(iCodigoLei)
    {
        var oParam                 = new Object();
        oParam.iCodigoLei          = iCodigoLei;
        oParam.exec                = "getVersoesPPA";
        oParam.iTipoConsulta       = 0;
        var oAjax   = new Ajax.Request(
                                'orc4_ppaRPC.php', 
                                {
                                    asynchronous:false,
                                    method    : 'post', 
                                    parameters: 'json='+js_objectToJson(oParam), 
                                    onComplete: function (oAjax) {
                                        var oRetorno = eval("("+oAjax.responseText+")");
                                        const select = document.getElementById("ppaversao");
                                        select.innerHTML = "";
                                        
                                        select.appendChild(new Option(" Selecione", 0));
                                        oRetorno.itens.forEach(function (opcao, index) {
                                            const option = new Option("P"+opcao.o119_versao+" - "+
                                                                        js_formatar(opcao.o119_datainicio,"d")+" - "+
                                                                        js_formatar(opcao.o119_datatermino,"d")
                                                                        , opcao.o119_sequencial);
                                            select.appendChild(option);
                                        })
                                        select.disabled = false;
                                        select.selectedIndex = select.options.length - 1;
                                    }
                                }
                            );
    }

    function js_carregaAno(anoLei)
    {
        const select = document.getElementById("ppaano");
        select.innerHTML = "";
        
        select.appendChild(new Option(" Selecione", 0));
        for (let i = anoLei; i <= anoLei + 3; i++) {
            const option = new Option(i, i);
            select.appendChild(option);
        }

        select.disabled = false;
    }

    function js_emiteRelatorio()
    {
        if ($F('o05_ppalei') === '') {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Selecione uma Lei de PPA.',
            });
            return false;
        }

        if ($('ppaversao').selectedOptions[0].value === '0') {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Selecione uma Versão.',
            });
            return false;
        }

        if ($('ppaano').selectedOptions[0].value === '0') {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Selecione um Ano.',
            });
            return false;
        }

        let sInstits = document.form1.db_selinstit.value;
        if (sInstits == "") {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Selecione uma Instituição.',
            });
            return false;
        }

        jan = window.open('orc2_ppadiferencarecursosorcados002.php?agrupar='+$F('agrupaFontes')+'&ppalei='+$F('o05_ppalei')+'&ppaleidesc='+$F('o01_descricao')+'&ppaano='+$F('ppaano')+'&ppaversao='+$F('ppaversao')+'&instit='+sInstits,
                        '',
                        'width='+(screen.availWidth-5)+',height='+(screen.availHeight-40)+',scrollbars=1,location=0 ');
        jan.moveTo(0,0);
    }

    js_drawSelectVersaoPPA($('ppaversao'));
</script>