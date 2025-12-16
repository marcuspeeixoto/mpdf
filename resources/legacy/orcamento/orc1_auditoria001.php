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
        db_app::load("DBToogle.widget.js");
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
                width: 50%;
                max-width: 80%;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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

            .d-none {
                display: none !important;
            }

            .mt-2-5 {
                margin-top: 0.9rem;
            }        

        </style>
    </head>
    <body >
        <div class="container" >
        <form name="form1" id="form1" method="post">
            <fieldset>
                <div class="row">
                    <fieldset>
                        <legend><b>Dados do PPA</b></legend>
                        <div class="row">
                            <div class="col-2 form-group mb-2">
                                <label for='o01_sequencial' class='required-field'>
                                    <? db_ancora('Lei do PPA', "js_pesquisaAncora(true, 'ppalei')", 1); ?>
                                </label>
                                <?= 
                                    db_input(
                                        'o01_sequencial',
                                        10,
                                        1,
                                        true,
                                        'text',
                                        2,
                                        "onchange='js_pesquisaAncora(false, \"ppalei\");'",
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
                            <div class="inner-container">
                                <div class="row mt-4">
                                    <div class="col-12" id="containerGridAuditoriaPpa"></div>
                                </div>
                            </div>
                        </div>                    
                        <div class="col-12 col-sm-12 mb-2 pr-0">
                            <button type="button" class="btn btn-success" id="btnEmitir" style="margin: 0 2px;" onclick="js_emitir()" disabled>Emitir Auditoria</button>                                              
                        </div>
                    </fieldset>
                </div>
            </fieldset>
        </form>
        </div>
    </body>
</html>

<script>
    const oGridAuditoriaPpa = new DBGrid('containerGridAuditoriaPpa');

    function init() 
    {
        initGrid();
    }

    function initGrid()
    {
        oGridAuditoriaPpa.nameInstance = 'oGridAuditoriaPpa';
        oGridAuditoriaPpa.setCheckbox(1);
        oGridAuditoriaPpa.inicializaTooltip();
        
        oGridAuditoriaPpa.setHeader([
            'Auditorias', 'Tipo Auditoria'
        ]);

        oGridAuditoriaPpa.setCellAlign([
            'center',
        ]);

        oGridAuditoriaPpa.setCellWidth([
            '97%',
        ]);

        oGridAuditoriaPpa.allowSelectColumns(true);
        oGridAuditoriaPpa.setHeight(200);
        oGridAuditoriaPpa.showV2(document.getElementById('containerGridAuditoriaPpa'));
        oGridAuditoriaPpa.clearAll(true);
        oAuditoriasPpa = {
            1 : 'Programas com cadastro incompleto',
            2 : 'Projetos/Atividades com cadastro incompleto',
            3 : `Dotações Inferiores a R$ <input type="text" id='valorDotacao' style='width: 50px; height: 15px' value='2000' oninput="js_ValidaCampos(this,4,'','','',event);">`,
            4 : 'Dotações com fonte de superávit',
        };
                              
        for(let iTipo in oAuditoriasPpa){
            let aLinha = new Array();
            aLinha[0] = oAuditoriasPpa[iTipo];
            aLinha[1] = iTipo;
            oGridAuditoriaPpa.addRow(aLinha);
        };
        oGridAuditoriaPpa.renderRows();
    }
 
    function js_pesquisaAncora(mostra) 
    {
        if (mostra == true) {
            let sUrl = 'func_ppalei.php?funcao_js=parent.js_carregaAncora|o01_sequencial|o01_descricao|o01_anoinicio';

            const sFrame = `db_iframe_ppalei`;

            if (typeof window[sFrame] != 'undefined') {
                const oFrame = window[sFrame];
                oFrame.jan.location.href = sUrl;
                oFrame.setAltura("100%");
                oFrame.setLargura("100%");
                oFrame.setPosX("0");
                oFrame.setPosY("0");
                oFrame.setCorFundoTitulo('#316648');
                oFrame.show();
                return false;
            }

            const oFrame = js_OpenJanelaIframe(
                '',
                sFrame,
                sUrl,
                'Pesquisa',
                false,
                '0',
                '1'
            );

            if (oFrame) {
                oFrame.setAltura("100%");
                oFrame.setLargura("100%");
                oFrame.setPosX("0");
                oFrame.setPosY("0");
                oFrame.hide();
                oFrame.setCorFundoTitulo('#316648');
                window[`db_iframe_ppalei`].show();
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
            coditem = document.getElementById('o01_sequencial').value;
            if (coditem != '') {

                js_OpenJanelaIframe(
                    'top.corpo',
                    'db_iframe_ppalei',
                    'func_ppalei.php?pesquisa_chave=' + coditem + '&anoInicial=1&funcao_js=parent.js_carregaDescAncora',
                    'Pesquisa', false
                );

            } else {
                document.getElementById('o01_sequencial').value = "";
                document.getElementById('o01_descricao').value = "";
            }
        }
    }

    function js_carregaAncora(cod, desc, ano) 
    {  
        document.getElementById('o01_sequencial').value = cod;
        document.getElementById('o01_descricao').value = desc;
        js_carregaAno(Number(ano));
        js_carregaVersao(cod);
        db_iframe_ppalei.hide();

    }

    function js_carregaDescAncora(desc, erro, ano) 
    {        
        if (erro == true) {
            Swal.close();
            document.getElementById("ppaano").disabled = true;
            document.getElementById('o01_sequencial').value = "";
            document.getElementById('o01_descricao').value = "";
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Item não encontrado!',
            });
        } else{
            js_carregaVersao($F('o01_sequencial'));
            js_carregaAno(ano);
            document.getElementById('o01_descricao').value = desc;
            Swal.close();
        }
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

    function js_validaCamposObrigatorios() 
    {
        const camposObrigatorios = [
            'o01_sequencial',
            'ppaversao',
            'ppaano'
        ];

        const camposNome = [
            'Lei do PPA',
            'Versão',
            'Ano'
        ];

        let mensagem = '';

        camposObrigatorios.forEach((campo, idx) => {
            if ($F(campo).trim() === '' || $F(campo) === '0') {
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

    async function js_emitir()
    {
        const resultado = await Swal.fire({
            icon: 'question',
            title: 'Confirmação',
            html: 'Deseja verificar todos os itens selecionados?',
            showCancelButton: true,
            confirmButtonText: 'Sim',
            cancelButtonText: 'Não'
        });

        if (!resultado.isConfirmed) {
            return false;
        }                

        const erroNenhumItemSelecionado = () => Swal.fire({
            icon: 'warning',
            title: 'Atenção!',
            text: 'Nenhum item foi selecionado.',
        });
        
        if (!js_validaCamposObrigatorios()) return false;

        const aEventos = oGridAuditoriaPpa.getSelection();
        if (aEventos.length === 0) {
            erroNenhumItemSelecionado();
            return false;
        }

        let oParam = new Object();
        oParam.ppaLei = $('o01_sequencial').value;
        oParam.ppaVersao = $('ppaversao').value;
        oParam.ppaAno = $('ppaano').value;
        oParam.valorminimo = $('valorDotacao').value;
        oParam.auditoria = 'ppa';
        oParam.tipo = aEventos
        .map(linha =>linha[2])
        .join(',');

        const sParam = encodeURIComponent(JSON.stringify(oParam));

        jan = window.open(`orc1_auditoria002.php?params=${sParam}`,
        '',
        'width='+(screen.availWidth-5)+',height='+(screen.availHeight-40)+',scrollbars=1,location=0 ');
        jan.moveTo(0,0);
    }

    document.getElementById('containerGridAuditoriaPpa').addEventListener('click', function(event) {
    
        if (event.target.type === 'checkbox' || oGridAuditoriaPpa.getSelection().length >= 0) {
            document.getElementById('btnEmitir').disabled = oGridAuditoriaPpa.getSelection().length === 0;
        }
    });

    init();

</script>