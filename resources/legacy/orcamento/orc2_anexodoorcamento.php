<?php

use App\Services\Configuracoes\DbConfigService;
use App\Services\Financeiro\Orcamento\OrcSuplementacaoParametroService;
     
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

    $DbConfigService = new DbConfigService();
    $instituicoesAtivas = $DbConfigService->getInstituicoesAtivas();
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
            height: 140px;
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
        <fieldset>
            <legend><b>Anexos do Orçamento</b></legend>
            <div class='row'>
                <div class="col-12 mb-2 pr-0">
                    <?
                    db_selinstit('', 500, 150);
                    ?>
                </div>
            </div>

            <div>
                <div class='row'>

                    <div class="inner-container">
                        <div class="row mt-4">
                            <div class="col-12" id="containerGridRelatoriosOrcamento"></div>
                        </div>
                    </div>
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
    const oGridRelatoriosOrcamento = new DBGrid('containerGridRelatoriosOrcamento');
    const oRelatorios = {
        1: "Anexo Previsão Ensino",
        2: "Anexo Previsão Saúde",
        3: "Anexo Previsão Fundeb",
        4: "Anexo Previsão Gasto Pessoal",
        5: "Anexo Previsão Receita x Despesa",
        6: "Anexo Previsão RCL",
        7: "Proposta Orçamentária",
        8: "Capa Proposta Orçamentária"
    };
    const oUrlRelatorios = {
        1: "orc2_anexoprevisaoensino002.php",
        2: "orc2_anexoprevisaosaude002.php",
        3: "orc2_anexoprevisaofundeb002.php",
        4: "orc2_anexoprevisaogastopessoal002.php",
        5: "orc2_anexoprevisaoreceitadespesa002.php",
        6: "orc2_anexoprevisaorcl002.php",
        7: "orc2_propostaorcamentaria002.php",
        8: "orc2_capapropostaorcamentaria002.php"
    };

    const iframe = document.querySelector("iframe[name='db_selinstit_iframe']");
    const inputs = iframe.querySelectorAll("input");

    iframe.addEventListener("load", () => {
        <?php
            foreach ($instituicoesAtivas as $instituicao) {
                if ($instituicao->codigo != db_getsession("DB_instit")) {
                    echo "const cod{$instituicao->codigo} = iframe.contentDocument.getElementsByName('cod_{$instituicao->codigo}')[0];";
                    echo "cod{$instituicao->codigo}.click();";
                }
            }
        ?>
    });

    function js_emiteRelatorio() {
        const sInstits = document.form1.db_selinstit.value;

        if (sInstits == "") {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Selecione uma Instituição.',
            });
            return false;
        }

        if (sInstits == "") {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Selecione uma Instituição.',
            });
            return false;
        }

        const erroNenhumRelatorioSelecionado = () => Swal.fire({
            icon: 'warning',
            title: 'Atenção!',
            text: 'Nenhum relatório foi selecionado.',
        });

        const aRelatorios = oGridRelatoriosOrcamento.getSelection();
        if (aRelatorios.length === 0) {
            erroNenhumRelatorioSelecionado();
            return false;
        }

        aRelatorios.forEach((sRelatorio) => {
            var iId = sRelatorio[2];
  
            <?php
                $orcSuplementacaoParametroService = new OrcSuplementacaoParametroService();
                $percentualLimiteLoa = $orcSuplementacaoParametroService->pegarOrcamento(db_getsession("DB_anousu"))[0]->o134_percentuallimiteloa;

                echo "const percentual = " . ($percentualLimiteLoa ? $percentualLimiteLoa : 0) . ";";
            ?>
            if (iId == 7 && percentual == 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Atenção!',
                    text: 'O percentual de suplementação está zero ou não foi informado no menu Orçamento > Procedimentos > Parâmetros > Lei de Orçamento, essa informação é necessária no Art 3º inciso II, tem certeza que deseja prosseguir com a emissão da Proposta Orçamentária?',
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Gerar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        wRelatorio = window.open(oUrlRelatorios[iId] + '?instit=' + sInstits, '', 'width=' + (screen.availWidth - 5) + ',height=' + (screen.availHeight - 40) + ',scrollbars=1,location=0 ');
                        wRelatorio.moveTo(0, 0);
                    }
                });          
            } else {
                wRelatorio = window.open(oUrlRelatorios[iId] + '?instit=' + sInstits, '', 'width=' + (screen.availWidth - 5) + ',height=' + (screen.availHeight - 40) + ',scrollbars=1,location=0 ');
                wRelatorio.moveTo(0, 0);
            }
        });
    }

    function init() {
        initGrid();
    }

    function initGrid() {
        oGridRelatoriosOrcamento.nameInstance = 'oGridRelatoriosOrcamento';
        oGridRelatoriosOrcamento.setCheckbox(0);

        oGridRelatoriosOrcamento.inicializaTooltip();

        oGridRelatoriosOrcamento.setHeader([
            "Relatórios", "id"
        ]);

        oGridRelatoriosOrcamento.setCellAlign([
            'center',
        ]);

        oGridRelatoriosOrcamento.setCellWidth([
            '97%',
        ]);

        oGridRelatoriosOrcamento.allowSelectColumns(true);
        oGridRelatoriosOrcamento.setHeight(190);
        oGridRelatoriosOrcamento.showV2(document.getElementById('containerGridRelatoriosOrcamento'));
        oGridRelatoriosOrcamento.clearAll(true);

        for (let i in oRelatorios) {
            let aLinha = new Array();
            aLinha[0] = oRelatorios[i];
            aLinha[1] = i;
            oGridRelatoriosOrcamento.addRow(aLinha);
        };

        oGridRelatoriosOrcamento.renderRows();
    }

    init();
</script>