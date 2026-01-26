<?php
require("libs/db_stdlib.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("dbforms/db_funcoes.php");
include("dbforms/db_classesgenericas.php");
include("classes/db_pcparam_classe.php");
require_once (modification("classes/db_pctipocompra_classe.php"));
require_once (modification("classes/db_emptipo_classe.php"));

use App\Services\Financeiro\Empenho\EmpparametroService;

$clpcparam      = new cl_pcparam;
$clpctipocompra	= new cl_pctipocompra;
$clemptipo      = new cl_emptipo;
$empparametroService = new EmpparametroService;

$aParametrosRetorno = $empparametroService->buscarPorExercicio(db_getsession('DB_anousu'));

if ($aParametrosRetorno['status'] === true) {
    $buscarOrdenadores = $aParametrosRetorno['dados'][0]->buscarordenadores;
}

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
            db_app::load("classes/autocomplete/AutoComplete_novo.js");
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

            .servico-field::before {
                content: " ** SERVIÇO **";
                color: red;
                font-weight: bold;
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

            .select-record {
                display: flex;
                flex-direction: row;
            }

            .select-record > select:first-of-type {
                width: 10%;
                margin-right: 1%;
            }

            .select-record > select:last-of-type {
                margin-right: 0;
                width: 90%;
            }
            .autocomplete-list { 
                position: absolute;
                max-height: 240px;
                overflow:auto;
                margin:0;
                padding:0;
                list-style:none;
                border:1px solid #ccc;
                background:#fff;
                z-index:1000;
                width: 400px; 
            }
            .autocomplete-list li { 
                padding:8px; 
                cursor:pointer; 
            }
        </style>
    </head>
    <body class="container">
        <form name="form1" id="form1" method="post">
            <fieldset>
                <legend>Dados do Empenho</legend>
                <div class="row">
                    <div class="col-6 form-group mb-2">
                        <label for='numInicial'>Número Inicial: </label>
                        <? 
                            db_input(
                                'numInicial',
                                10,
                                1,
                                true,
                                'text',
                                1,
                                "",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>                  
                    <div class="col-6 form-group mb-2">
                        <label for='dataEmpenho' class='required-field'>Data Empenho: </label>
                        <? 
                            db_input(
                                'dataEmpenho',
                                10,
                                3,
                                true,
                                'date',
                                1,
                                "onchange=js_validaData(this)",
                                "",
                                "",
                                "max='" . date('Y-m-d') . "'",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                </div>
                <div class="row">  
                    <div class="col-12 form-group mb-2">
                        <label for='tipoCompra' class='required-field'>Tipo de Compra: </label>
                        <div class='select-record'>                        
                        <? 
                            $rsParametro = $clpcparam->sql_record($clpcparam->sql_query_file(db_getsession("DB_instit"), "pc30_tipcom as tipocompra"));
                            if ($clpcparam->numrows > 0) {
                                $tipoCompra = db_utils::fieldsMemory($rsParametro, 0)->tipocompra;
                            } else {
                                $tipoCompra = 5;
                            }

                            $result = $clpctipocompra->sql_record($clpctipocompra->sql_query_file(null, "pc50_codcom as tipocompra, pc50_descr as tipocompradescr", 'pc50_codcom'));
                            
                            db_selectrecord(
                                "tipoCompra", 
                                $result, 
                                true,
                                1, 
                                "",
                                "",
                                "",
                                "",
                                "js_verificaTipoCompra(this.value);",
                                2,
                                'form-control'
                            );
                        ?>
                        </div>
                    </div>
                </div>
                <div class="row">  
                    <div class="col-12 form-group mb-2">
                        <label for='tipoEmpenho' class='required-field'>Tipo de Empenho: </label>
                        <div class='select-record'>                        
                        <? 
                            $result = $clemptipo->sql_record($clemptipo->sql_query_file(null, " 0 as tipo, 'SELECIONE' as tipo_descr UNION ALL SELECT e41_codtipo as tipo,e41_descr as tipo_descr"));
                            db_selectrecord(
                                "tipoEmpenho", 
                                $result, 
                                true,
                                1,
                                "",
                                "",
                                "",
                                "",
                                "",
                                2,
                                'form-control'
                            );
                        ?>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-2 form-group mb-2">
                        <label for='historico' class='required-field'>
                            <? db_ancora('Histórico', "js_pesquisaAncora(true, 'emphist')", 1); ?>
                        </label>
                        <? 
                            db_input(
                                'e40_codhist',
                                10,
                                1,
                                true,
                                'text',
                                1,
                                "onchange='js_pesquisaAncora(false, \"emphist\");'",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                    <div class="col-10 mt-2-5 form-group">
                        <? db_input(
                            'e40_descr',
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
                <div class="row">
                    <div class="col-12 form-group mb-2">
                        <label for='resumo' class='required-field'>Resumo: </label>
                        <? 
                            db_textarea('resumo', 1, 100, 5, true, 'text', 1, 'onkeyup=js_preencheInfoOp()', '', '', '','form-control');
                        ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 form-group mb-2">
                        <label for='informacoesOp' class='required-field'>Informações da OP: </label>
                        <? 
                            db_textarea('informacoesOp', 1, 100, 5, true, 'text', 1, '', '', '', '','form-control');
                        ?>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend>Item</legend>
                <div class="row">
                    <div class="col-2 form-group mb-2">
                        <label for='item' class='required-field'>
                            <? db_ancora('Item', "js_pesquisaAncora(true, 'pcmaterelelibaut')", 1); ?>
                        </label>
                        <? 
                            db_input(
                                'pc01_codmater',
                                10,
                                1,
                                true,
                                'text',
                                1,
                                "onchange='js_pesquisaAncora(false, \"pcmaterelelibaut\");'",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                    <div class="col-10 mt-2-5 form-group">
                        <? db_input(
                            'pc01_descrmater',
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
                <div class='row d-none' id='divEleItem'>
                    <div class="col-12 form-group mb-2">
                        <label for='elementoItem' class='required-field'>Ele. Item: </label>
                        <div class='select-record'>                        
                        <? 
                            db_selectmatriz(
                                "elementoItem", 
                                [['', 'Selecione']],
                                true,
                                1,
                                "",
                                "",
                                "",
                                "",
                                "js_preencheElemento(this.selectedOptions[0].text)",
                                2,
                                'form-control'
                            );
                        ?>
                        </div>
                    </div>
                </div>
                <div class="row">           
                    <div class="col-4 form-group mb-2">
                        <label for='elemento' class='required-field'>Elemento: </label>
                        <? 
                            db_input(
                                'elemento',
                                10,
                                1,
                                true,
                                'text',
                                3,
                                "",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                    <div class="col-8 mt-2-5 form-group">
                        <? 
                            db_input(
                                'elementoDescr',
                                10,
                                3,
                                true,
                                'text',
                                3,
                                "",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                </div>
                <div class='row d-none' id='divAquisicaoRural'>
                    <div class="col-6 form-group mb-2 select-container">
                        <label for='aquisicaoRural'>Aquisição de Produção Rural: </label>
                        <? 
                            $aSelect = [
                                '0' => '0 - Não se aplica',
                                '1' => '1 - Aquisição de produção de produtor rural pessoa física ou segurado especial em geral',
                                '2' => '2 - Aquisição de produção de produtor rural pessoa física ou segurado especial em geral por entidade executora do Programa de Aquisição de Alimentos PAA',
                                '3' => '3 - Aquisição de produção de produtor rural pessoa jurídica por entidade executora do PAA',
                                '4' => '4 - Aquisição de produção de produtor rural pessoa física ou segurado especial em geral Produção isenta (Lei 13.606/2018)',
                                '5' => '5 - Aquisição de produção de produtor rural pessoa física ou segurado especial em geral por entidade executora do PAA Produção isenta (Lei 13.606/2018)',
                                '6' => '6 - Aquisição de produção de produtor rural pessoa jurídica por entidade executora do PAA Produção isenta (Lei 13.606/2018)',
                                '7' => '7 - Aquisição de produção de produtor rural pessoa física ou segurado especial para fins de exportação',
                            ];
                            db_select("aquisicaoRural", $aSelect, true, 1, 'onchange=js_validaCpProducaoRural(this)');
                        ?>
                    </div>
                    <div id='divCpFolhaRural' class="col-6 form-group mb-2 select-container d-none">
                        <label for='cpFolhaRural'>O Produtor Rural opta pela CP sobre a folha: </label>
                        <? 
                            $aSelect = [
                                '1' => 'Não',
                                '2' => 'Sim',
                            ];
                            db_select("cpFolhaRural", $aSelect, true, 1);
                        ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 form-group mb-2 select-container">
                        <label for='unidade' class='required-field'>Unidade: </label>
                        <? 
                            $clmatunid = new cl_matunid;
                            $result_unidade = array ();
                            $result_sql_unid = $clmatunid->sql_record($clmatunid->sql_query_file(null, "m61_codmatunid,substr(m61_descr,1,20) as m61_descr,m61_usaquant,m61_usadec", "m61_codmatunid","m61_ativo = 't' and m61_ativo = 't'"));
                            $numrows_unid = $clmatunid->numrows;

                            for ($i = 0; $i < $numrows_unid; $i++){
                                db_fieldsmemory($result_sql_unid, $i);
                                $result_unidade[$m61_codmatunid] = $m61_descr;
                            }

                            db_select("unidade", $result_unidade, true, 1,"")
                        ?>
                    </div>
                    <div class="col-6 form-group mb-2">
                        <label for='quantidade' class='required-field'>Quantidade: </label>
                        <? 
                            db_input(
                                'quantidade',
                                10,
                                4,
                                true,
                                'text',
                                1,
                                "onchange='js_calculaTotal()'",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 form-group mb-2">
                        <label for='valorUnitario' class='required-field'>Valor Unitário: </label>
                        <? 
                            db_input(
                                'valorUnitario',
                                10,
                                4,
                                true,
                                'text',
                                1,
                                "onchange='js_calculaTotal()'",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                    <div class="col-6 form-group mb-2">
                        <label for='valorTotal' class='required-field'>Valor Total: </label>
                        <? 
                            db_input(
                                'valorTotal',
                                10,
                                4,
                                true,
                                'text',
                                3,
                                "",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                </div>
                <div class='row d-none' id='divControlarQtd'>
                    <div class="col-6 form-group mb-2 select-container">
                        <label for='controlaQuantidade' class='servico-field required-field'> Controlar por quantidade: </label>
                        <? 
                            db_select("controlaQuantidade", [true => 'SIM', false => 'NÃO'], true, 1,'onchange="js_verificaControlaQuantidade(this.value);"')
                        ?>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend>Dotação</legend>
                <div class="row">
                    <div class="col-2 form-group mb-2">
                        <label for='o58_coddot' class='required-field'>
                            <? db_ancora('Dotação', "js_pesquisaAncora(true, 'orcdotacao')", 1); ?>
                        </label>
                        <? 
                            db_input(
                                'o58_coddot',
                                10,
                                1,
                                true,
                                'text',
                                1,
                                "onchange='js_pesquisaAncora(false, \"orcdotacao\");'",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                    <div class="col-10 mt-2-5 form-group">
                        <? db_input(
                            'dotacaoEstrutural',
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
                <div class="row">
                    <div class="col-12 mt-2 mb-1 form-group">
                        <? db_input(
                            'o56_descr',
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
                    <div class="col-12 mt-2 mb-2 form-group">
                        <label for='saldoDotacao' id='labelSaldoDotacao'>
                            Saldo da Dotação em :
                        </label>
                        <? db_input(
                            'saldoDotacao',
                            10,
                            3,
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
                <div class='row d-none' id='divEmendaParlamentar'>
                    <div class="col-6 form-group mb-2 select-container">
                        <label for='emendaParlamentar' class='required-field'>Referente a Emenda Parlamentar: </label>
                        <? 
                            $aEmenda = [
                                '' => 'Selecione',
                                '1' => '1 - Emenda Parlamentar Individual',
                                '2' => '2 - Emenda Parlamentar de Bancada ou Bloco',
                                '3' => '3 - Não se aplica',
                                '4' => '4 - Emenda Não Impositiva'
                            ];

                            db_select("emendaParlamentar", $aEmenda, true, 1, "disabled onchange='js_verificarEsfera()'");
                        ?>
                    </div>
                    <div class="col-6 form-group mb-2 select-container">
                        <label for='esferaParlamentar' class='required-field'>Esfera da Emenda Parlamentar: </label>
                        <? 
                            $aEsfera = [
                                '' => 'Selecione',
                                '1' => '1 - União',
                                '2' => '2 - Estados'
                            ];

                            db_select("esferaParlamentar", $aEsfera, true, 1, 'disabled');
                        ?>
                    </div>
                </div>
                <div class='row d-none' id='divConvenio'>
                    <div class="col-2 form-group mb-2">
                        <label for='c206_sequencial' class='required-field'>
                            <? db_ancora('Convênio', "js_pesquisaAncora(true, 'convconvenios')", 1); ?>
                        </label>
                        <? 
                            db_input(
                                'c206_sequencial',
                                10,
                                1,
                                true,
                                'text',
                                1,
                                "onchange='js_pesquisaAncora(false, \"convconvenios\");'",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                    <div class="col-10 mt-2-5 form-group">
                        <? db_input(
                            'c206_objetoconvenio',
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
                            'form-control campo-nome-grande');
                        ?>
                    </div>
                </div>
                <div class='row d-none' id='divDivida'>
                    <div class="col-2 form-group mb-2">
                        <label for='op01_sequencial' class='required-field' >
                            <? db_ancora('Divida Consolidada', "js_pesquisaAncora(true, 'db_operacaodecredito')", 1); ?>
                        </label>
                        <? 
                            db_input(
                                'op01_sequencial',
                                10,
                                1,
                                true,
                                'text',
                                1,
                                "onchange='js_pesquisaAncora(false, \"db_operacaodecredito\");'",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                    <div class="col-10 mt-2-5 form-group">
                        <? db_input(
                            'op01_numerocontratoopc',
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
                            'form-control campo-nome-grande');
                        ?>
                    </div>
                </div>
                </div>
                <div class='row d-none' id='divSentenca'>
                    <div class="col-6 form-group mb-2">
                        <label for='dataSentenca' class='required-field'>Data da Sentença Judicial: </label>
                        <? 
                            db_input(
                                'dataSentenca',
                                10,
                                3,
                                true,
                                'date',
                                1,
                                "",
                                "",
                                "",
                                "max='" . date('Y-m-d') . "'",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend><strong>Dados Adicionais</strong></legend>
                <div class="row">
                    <? 
                        if ($buscarOrdenadores === 1 ) {
                    ?>
                    <div class="col-2 form-group mb-2">
                        <label for='ordenador' class='required-field'><b>Ordenador da Despesa</b></label>
                        <? 
                            db_input(
                                'ordenador',
                                10,
                                1,
                                true,
                                'text',
                                3,
                                "",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                    <div class="col-10 mt-2-5 form-group">
                        <? db_input(
                            'ordenadorDescr',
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
                    <?
                        } elseif ($buscarOrdenadores === 2 ) {
                    ?>
                    <div class="col-12 form-group mb-2">
                        <label for='ordenador' class='required-field'><b>Ordenador da Despesa</b></label>
                        <div class='ml-1 select-record'>
                            <?
                                db_selectmatriz(
                                    "ordenador",
                                    [['0', 'Selecione']],
                                    true,
                                    1,
                                    "",
                                    "",
                                    "",
                                    "",
                                    "",
                                    2,
                                    'form-control');
                            ?>
                        </div>
                    </div>
                    <?
                    } else {
                    ?>
                    <div class="col-2 form-group mb-2">
                        <label for='ordenador' class='required-field'>
                            <? db_ancora('Ordenador da Despesa', "js_pesquisaAncora(true, 'ordenador')", 1); ?>
                        </label>
                        <? 
                            db_input(
                                'ordenador',
                                10,
                                1,
                                true,
                                'text',
                                2,
                                "onchange='js_pesquisaAncora(false, \"ordenador\");'",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                    <div class="col-10 mt-2 form-group">
                        <? db_input(
                            'ordenadorDescr',
                            200,
                            3,
                            true,
                            'text',
                            1,
                            "",
                            "",
                            "",
                            "",
                            null,
                            'form-control campo-nome-grande'
                        ) ?>
                    </div>
                    <? } ?>
                </div>
                <div class='row'>
                    <div class='col-12' id='divAutocompleteOrdenador'>
                        <ul id="autocompleteOrdenador" class="autocomplete-list" role="listbox" hidden></ul>
                    </div>
                </div>
                <div class='row'>
                    <div class="col-12 form-group mb-2 select-container">
                        <label for='tipoDespesa'>Tipo de Despesa: </label>
                        <? 
                            $aSelect = [
                                '0' => 'Não se aplica',
                                '1' => 'Benefícios Previdenciários do Poder Executivo',
                                '2' => 'Benefícios Previdenciários do Poder Legislativo'
                            ];
                            db_select("tipoDespesa", $aSelect, true, 1);
                        ?>
                    </div>
                </div>
                <div class='row'>
                    <div class="col-12 form-group mb-2 select-container">
                        <label for='cessaoEmpreitada'>Cessão de Mão de Obra/Empreitada: </label>
                        <? 
                            $aSelect = [
                                '1' => 'Não',
                                '2' => 'Sim'
                            ];
                            db_select("cessaoEmpreitada", $aSelect, true, 1, 'onchange=js_validaReinf()');
                        ?>
                    </div>
                </div>
                 <?php if (db_getsession("DB_anousu") > 2024) { ?>
                 <div class='row'>
                    <div class="col-12 form-group mb-2 select-container">
                        <label for='EmendaMunicipalImpositiva'>Emenda Municipal Impositiva:</label>         
                        <?php
                        $arr  = array(
                            'f' => 'Não',
                            't' => 'Sim'
                        );
                        db_select("EmendaMunicipalImpositiva", $arr, true, 1);
                        ?>
                    </div>
                </div>
                <?php } ?>
                
                <div class='d-none' id="divReinf">
                    <fieldset>
                        <legend><strong>EFD-REINF</strong></legend>
                        <div class="row">
                            <div class="col-12 form-group mb-2 select-container">
                                <label for="reinf_possuicno" class="required-field" title="Possui Cadastro Nacional de Obras (CNO)">
                                    Possui Cadastro Nacional de Obras (CNO):
                                </label>
                                <?php
                                $aSelect = [
                                    '' => 'Selecione',
                                    '1' => 'Sim',
                                    '2' => 'Não'
                                ];
                                db_select("reinf_possuicno", $aSelect, true, 1, "onchange='js_validaCNO(this);'", null, null, null, null, null, 'form-control');
                                ?>
                            </div>
                        </div>
                        <div class="row d-none" id="divNumCno" >
                            <div class="col-12 form-group mb-2">
                                <label for="reinf_numcno" title="Número do CNO">
                                    Número do CNO:
                                </label>
                                <?php
                                db_input('reinf_numcno', 12, '', true, 'text', 1, 'oninput=js_formataCNO()', null, null, null, null, 'form-control');
                                ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 form-group mb-2 select-container">
                                <label for="reinf_indprestservico" class="required-field" title="Indicativo de Prestação de Serviços em Obra de Construção Civil:">
                                    Indicativo de Prestação de Serviços em Obra de Construção Civil:
                                </label>
                                <?php
                                $aSelect = [
                                    '' => 'Selecione',
                                    '0' => '0 - Não é obra de construção civil ou não está sujeita a matrícula de obra',
                                    '1' => '1 - É obra de construção civil, modalidade empreitada total',
                                    '2' => '2 - É obra de construção civil, modalidade empreitada parcial.'
                                ];
                                db_select("reinf_indprestservico", $aSelect, true, 1, null, null, null, null, null, null, 'form-control');
                                ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 form-group mb-2 select-container">
                                <label for="reinf_prescontricprb" class="required-field" title="Prestador é contribuinte da CPRB">
                                    Prestador é contribuinte da CPRB:
                                </label>
                                <?php
                                $aSelect = [
                                    '' => 'Selecione',
                                    '0' => '0 - Não é contribuinte da CPRB retenção de 11%',
                                    '1' => '1 - É contribuinte da CPRB retenção de 3,5%.'
                                ];
                                db_select("reinf_prescontricprb", $aSelect, true, 1, null, null, null, null, null, null, 'form-control');
                                ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 form-group mb-2 select-container">
                                <label for="reinf_tiposervico" class="required-field" title="Tipo de Serviço">
                                    Tipo de Serviço:
                                </label>
                                <?php
                                $aSelect = [
                                    '' => 'Selecione',
                                    '100000001' => '100000001 - Limpeza, conservação ou zeladoria',
                                    '100000002' => '100000002 - Vigilância ou segurança',
                                    '100000003' => '100000003 - Construção civil',
                                    '100000004' => '100000004 - Serviços de natureza rural',
                                    '100000005' => '100000005 - Digitação',
                                    '100000006' => '100000006 - Preparação de dados para processamento',
                                    '100000007' => '100000007 - Acabamento',
                                    '100000008' => '100000008 - Embalagem',
                                    '100000009' => '100000009 - Acondicionamento',
                                    '100000010' => '100000010 - Cobrança',
                                    '100000011' => '100000011 - Coleta ou reciclagem de lixo ou de resíduos',
                                    '100000012' => '100000012 - Copa',
                                    '100000013' => '100000013 - Hotelaria',
                                    '100000014' => '100000014 - Corte ou ligação de serviços públicos',
                                    '100000015' => '100000015 - Distribuição',
                                    '100000016' => '100000016 - Treinamento e ensino',
                                    '100000017' => '100000017 - Entrega de contas e de documentos',
                                    '100000018' => '100000018 - Ligação de medidores',
                                    '100000019' => '100000019 - Leitura de medidores',
                                    '100000020' => '100000020 - Manutenção de instalações, de máquinas ou de equipamentos',
                                    '100000021' => '100000021 - Montagem',
                                    '100000022' => '100000022 - Operação de máquinas, de equipamentos e de veículos',
                                    '100000023' => '100000023 - Operação de pedágio ou de terminal de transporte',
                                    '100000024' => '100000024 - Operação de transporte de passageiros',
                                    '100000025' => '100000025 - Portaria, recepção ou ascensorista',
                                    '100000026' => '100000026 - Recepção, triagem ou movimentação de materiais',
                                    '100000027' => '100000027 - Promoção de vendas ou de eventos',
                                    '100000028' => '100000028 - Secretaria e expediente',
                                    '100000029' => '100000029 - Saúde',
                                    '100000030' => '100000030 - Telefonia ou telemarketing',
                                    '100000031' => '100000031 - Trabalho temporário na forma da Lei nº 6.019, de janeiro de 1974'
                                ];
                                db_select("reinf_tiposervico", $aSelect, true, 1, null, null, null, null, null, null, 'form-control');
                                ?>
                            </div>
                        </div>
                    </fieldset>
                </div>
            </fieldset>
            <fieldset>
                <legend>Credores</legend>
                <div class="row">
                    <div class="col-2 form-group mb-2">
                        <label for='z01_numcgm' >
                            <? db_ancora('CGM', "js_pesquisaAncora(true, 'cgm_view')", 1); ?>
                        </label>
                        <? 
                            db_input(
                                'z01_numcgm',
                                10,
                                1,
                                true,
                                'text',
                                1,
                                "onchange='js_pesquisaAncora(false, \"cgm_view\");'",
                                "",
                                "",
                                "",
                                null,
                                'form-control'
                            );
                        ?>
                    </div>
                    <div class="col-10 mt-2-5 form-group">
                        <? db_input(
                            'z01_nome',
                            200,
                            3,
                            true,
                            'text',
                            1,
                            "",
                            "",
                            "",
                            "",
                            null,
                            'form-control campo-nome-grande');

                            db_input(
                            'z01_cgccpf',
                            200,
                            3,
                            true,
                            'hidden',
                            3)
                        ?>
                    </div>
                </div>
                <div class='row'>
                    <div class='col-12' id='divAutocompleteCGM'>
                        <ul id="autocompleteCGM" class="autocomplete-list" role="listbox" hidden></ul>
                    </div>
                </div>
                <div class="col-12 col-sm-12 pr-0">
                    <button type="button" class="btn btn-success" id="btnLancar" style="margin: 0 2px;" onclick="js_lancarCGMGrid()" >Lançar</button>                                              
                </div>
                <div class="inner-container">
                    <div class="row mt-4">
                        <div class="col-12" id="containerGridCGM"></div>
                    </div>
                </div>
            </fieldset>
            <div class="col-12 col-sm-12 mb-2 pr-0">
                <button type="button" class="btn btn-success" id="btnEmitir" style="margin: 0 2px;" onclick="js_emitir()" >Emitir Empenho</button>
                <button type="button" class="btn btn-primary" id="btnLimpar" style="margin: 0 2px;" onclick="js_limpar()" >Limpar</button>
            </div>
        </form>
    </body>
</html>

<script>
    const url = 'emp1_empenhoemlote.RPC.php';
    const oGridCGM = new DBGrid('containerGridCGM');
    const iTipoCompra = <?echo $tipoCompra;?>;
    let lEsferaEmendaParlamentar = false;
    let lEmenda = false;
    let lConvenio = false;
    let lDivida = false;
    let lSentenca = false;
    let aEleItens = {};
    let aElementos = {}; 
    let aCredores = [];

    const ANCORA_EM_PROCESSO = {
        name: null
    };

    function init() 
    {
        initGrid();
        
        if ($('ordenador').tagName === 'INPUT') {
            initAutocomplete({
                inputSelector: '#ordenadorDescr',
                codeSelector: '#ordenador',
                listSelector: '#autocompleteOrdenador',
                rpcUrl: 'con4_planoContas.RPC.php',
                minChars: 3,
                debounceMs: 300,
                remote: true, 
                method: 'verificaFavorecidoAutoComplete',
                onSelect: js_preencheAutoCompleteOrdenador,
            });
        }

        initAutocomplete({
            inputSelector: '#z01_nome',
            codeSelector: '#z01_numcgm',
            listSelector: '#autocompleteCGM',
            rpcUrl: 'con4_planoContas.RPC.php',
            minChars: 3,
            debounceMs: 300,
            remote: true, 
            method: 'verificaFavorecidoAutoComplete',
            onSelect: js_preencheAutoCompleteCGM,
        });
        $('e40_codhist').value = 0;
        js_pesquisaAncora(false, 'emphist');
    }

    function initGrid()
    {
        oGridCGM.nameInstance = 'oGridCGM';
        oGridCGM.inicializaTooltip();
        
        oGridCGM.setHeader([
            'CGM', 'CPF/CNPJ', 'Nome', 'Ação'
        ]);

        oGridCGM.setCellAlign([
            'center','center','center','center',
        ]);

        oGridCGM.setCellWidth([
            '15%', '25%','45%','14%'
        ]);

        oGridCGM.setHeight(230);
        oGridCGM.showV2(document.getElementById('containerGridCGM'));
        oGridCGM.clearAll(true);

        let tabela = document.getElementById("tablecontainerGridCGMfooter");
 
        let linha = tabela.querySelector("tr");

        let celula = document.createElement("td");

        celula.innerHTML = `
        <div style="border:1px inset white;height:100%;padding:2px">
            <span>Valor Total:</span>
            <span style="color:blue;padding:3px" id="containerGridCGMcifrao">R$</span>
            <span style="color:blue;padding:3px" id="containerGridCGMtotal">0,00</span>
            <span style="border-left:1px inset #eeeee2" id="containerGridCGMtotalstatus">&nbsp;</span>&nbsp;
        </div>
        `;

        linha.appendChild(celula);
    }

    function js_calculaTotal()
    {
        const iQtd = $("quantidade").value !== '' ? $("quantidade").value : 0;
        const iValorUnit = $("valorUnitario").value !== '' ? $("valorUnitario").value : 0;

        let iValorTotal = iQtd * iValorUnit;

        $("valorTotal").value = iValorTotal;

        const iTotalCredores = Number($('containerGridCGMnumrows').innerText);
        
        $('containerGridCGMtotal').innerText = js_formatar((iValorTotal * iTotalCredores), 'f');
    }

    function js_excluirCgm(linha, iCgm)
    {
        const indexLinha = Array.from(linha.closest('tr').parentNode.children).indexOf(linha.closest('tr'));
        oGridCGM.removeRow([indexLinha]);
        oGridCGM.renderizar2();

        const indexCredor = aCredores.indexOf(iCgm);
        if (indexCredor !== -1) {
            aCredores.splice(indexCredor, 1); 
        }

    }

    async function js_emitir()
    {
        const resultado = await Swal.fire({
            icon: 'question',
            title: 'Confirmação',
            html: 'Deseja emitir empenhos?',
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
            text: 'Nenhum credor lançado.',
        });
        
        if (!js_validaCamposObrigatorios()) return false;

        const aEventos = oGridCGM.getRows();
        if (aEventos.length === 0) {
            erroNenhumItemSelecionado();
            return false;
        }

        const oParam = new Object();
        oParam.exec = 'emitirEmpenhos';
        oParam.codigoempenho      = $("numInicial").value;
        oParam.dataempenho        = $("dataEmpenho").value;
        oParam.tipocompra         = $("tipoCompra").value;
        oParam.tipoempenho        = $("tipoEmpenho").value;
        oParam.ordenador          = $("ordenador").value;
        oParam.resumo             = $("resumo").value;
        oParam.infoop             = $("informacoesOp").value;
        oParam.historico          = $('e40_codhist').value;
        oParam.item               = $("pc01_codmater").value;
        oParam.codele             = $("elementoItem").value;
        oParam.elemento           = $("elemento").value;
        oParam.unidade            = $("unidade").value;
        oParam.quantidade         = $("quantidade").value;
        oParam.valorunidade       = $("valorUnitario").value;
        oParam.valortotal         = $("valorTotal").value;
        oParam.dotacao            = $("o58_coddot").value;
        oParam.controlaquantidade = $("controlaQuantidade").value;
        oParam.emendapalamentar   = lEmenda ? $("emendaParlamentar").value : null; 
        oParam.esferaemenda       = lEsferaEmendaParlamentar ? $("esferaParlamentar").value: null;
        oParam.convenio           = lConvenio ? $("c206_sequencial").value : null;
        oParam.divida             = lDivida ? $("op01_sequencial").value : null;
        oParam.sentenca           = lSentenca ? $("dataSentenca").value : null;
        oParam.tipodespesa        = $('tipoDespesa').value
        oParam.reinfcessao        = $('cessaoEmpreitada').value
        oParam.emendaimpositiva   = $('EmendaMunicipalImpositiva').value
        oParam.reinfcno           = $('reinf_possuicno').value
        oParam.reinfnumcno        = $('reinf_numcno').value
        oParam.reinfprestserv     = $('reinf_indprestservico').value
        oParam.reinfcprb          = $('reinf_prescontricprb').value
        oParam.reinftiposerv      = $('reinf_tiposervico').value
        oParam.reinfoptacp        = $('cpFolhaRural').value
        oParam.reinfaquisicaorural = $('aquisicaoRural').value
        oParam.credores = aEventos
        .map(linha =>linha.aCells[0].getValue())
        .join(',');

        Swal.fire({
            title: 'Processando...',
            html: 'Aguarde...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        }); 

        var oAjax = new Ajax.Request(url, {
            method: 'post',
            parameters: 'json=' + Object.toJSON(oParam),
            onComplete: function(oAjax) {
                    Swal.close();
                    let oRetorno = JSON.parse(oAjax.responseText);
                    if (oRetorno.status === 200) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Sucesso!',
                            html: oRetorno.message,
                        });
                        js_imprimirEmpenhos(oRetorno.empenhos);
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Atenção!',
                            html: oRetorno.message,
                        });
                        if (oRetorno.empenhos) {
                            js_imprimirEmpenhos(oRetorno.empenhos);
                        }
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
        });
        
    }

    function js_formataCNO() {
        const cnoInput = $('reinf_numcno');
        cnoInput.value = cnoInput.value.replace(/\D/g, '')
            .slice(0, 12)
            .replace(/(\d{2})(\d{3})(\d{5})(\d{2})/, '$1.$2.$3/$4');
    }
    
    function js_validaCNO(inputCno)
    {
        const divNumCno = $('divNumCno');
        $('reinf_indprestservico').value = '';

        if (inputCno.value === '1') {
            divNumCno.classList.remove('d-none');
        } else {
            divNumCno.classList.add('d-none');
            $('reinf_numcno').value = '';
            if (inputCno.value === '2') {
                $('reinf_indprestservico').value = 0;
            }
        }
    }

    function js_validaReinf()
    {
        const divReinf = $('divReinf');
        const sCessao = $('cessaoEmpreitada').value;

        if (sCessao === '2') {
            divReinf.classList.remove('d-none');
        } else {
            divReinf.classList.add('d-none');
        }
    }

    function js_imprimirEmpenhos(sEmpenhos)
    {
        jan = window.open('emp2_emitenotaemp002.php?sEmpenhos=' + sEmpenhos,'', 'width=' + (screen.availWidth - 5) + ',height=' + (screen.availHeight - 40) + ',scrollbars=1,location=0');
        jan.moveTo(0,0);

        const oParam = new Object();
        oParam.exec = 'solicitarAssinatura';
        oParam.empenhos = sEmpenhos;

        const oAjax = new Ajax.Request(
            url,
            {
                method: 'post',
                parameters: `json=${Object.toJSON(oParam)}`,
                onComplete: function(oAjax) {
                    Swal.close();
                    let oRetorno = JSON.parse(oAjax.responseText);
                    if (oRetorno.status !== 200) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Atenção!',
                            html: oRetorno.message,
                        });
                    }
                },
            }
        );
    }

    function js_preencheAutoCompleteOrdenador(item, li) {

        const sOrdenador = (item.desc || item.displayText || '').trim();
        const aDados = sOrdenador.match(/^\s*([0-9.\-\/]+)\s*[-??]\s*(.+)$/);
        const sCpfCnpj = aDados ? aDados[1].replace(/\D/g,'') : '';
        const sNome = (aDados ? aDados[2] : sOrdenador).trim();
        
        $('autocompleteOrdenador').innerHTML = '';

        if (sCpfCnpj.length === 14) {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'É obrigatório que o ordenador seja uma pessoa física!',
            });
            $('ordenadorDescr').value = '';
            $('ordenador').value = '';
        } else {
            $('ordenadorDescr').value = sNome;
            $('ordenador').value = item.code || '';    
        }
    }

    function js_preencheAutoCompleteCGM(item, li) {

        const sCredor = (item.desc || item.displayText || '').trim();
        const aDados = sCredor.match(/^\s*([0-9.\-\/]+)\s*[-??]\s*(.+)$/);
        const sCpfCnpj = aDados ? aDados[1].replace(/\D/g,'') : '';
        const sNomeCredor = (aDados ? aDados[2] : sCredor).trim();

        $('z01_nome').value = sNomeCredor;
        $('z01_numcgm').value = item.code || '';
        $('z01_cgccpf').value = sCpfCnpj; 

        $('autocompleteCGM').innerHTML = '';
    }

    function js_verificarRecurso()
    {
        const oParam = new Object();
        oParam.exec = 'verificaDotacao';
        oParam.dotacao = $('o58_coddot').value;
        oParam.dataempenho = $('dataEmpenho').value;

        const oAjax = new Ajax.Request(
            url,
            {
                method: 'post',
                parameters: `json=${Object.toJSON(oParam)}`,
                onComplete: js_validarDotacao,
                onException:() => {Swal.close()},
            }
        );
    }

    function js_validarDotacao(oAjax)
    {
        var oRetorno = eval("(" + oAjax.responseText + ")");

        lEsferaEmendaParlamentar = oRetorno.lEsferaEmendaParlamentar;
        lEmenda = oRetorno.lEmendaParlamentar;

        selectEmenda = $('emendaParlamentar');

        if (oRetorno.lEmendaParlamentar) {
            $('divEmendaParlamentar').classList.remove('d-none');
            selectEmenda.disabled = false;
            if (oRetorno.lEmendaIndividual) {
                selectEmenda.options[2].disabled = true;
                selectEmenda.options[3].disabled = true;
                selectEmenda.options[4].disabled = true;
            } else {
                selectEmenda.options[2].disabled = false;
                selectEmenda.options[3].disabled = false;
                selectEmenda.options[4].disabled = false;
            }

            if (oRetorno.lEmendaIndividualEBancada) {
                selectEmenda.options[3].disabled = true;
                selectEmenda.options[4].disabled = true;
            } else {
                selectEmenda.options[3].disabled = false;
                selectEmenda.options[4].disabled = false;
            }
        } else {
            selectEmenda.disabled = true;
            $('divEmendaParlamentar').classList.add('d-none');
        }

        if ($('emendaParlamentar').value !== '3' && lEsferaEmendaParlamentar === true) {
            $('esferaParlamentar').disabled = false;
        } else {
            $('esferaParlamentar').disabled = true;
        }

        if (oRetorno.lConvenio === true) {
            $('divConvenio').classList.remove('d-none');
            lConvenio = true;
        } else {
            $('divConvenio').classList.add('d-none');
            lConvenio = false;
        }

        const elementoDivida = $('dotacaoEstrutural').value.substr(24, 2);

        if (elementoDivida === '32' || elementoDivida === '46') {
            $('divDivida').classList.remove('d-none');
            lDivida = true;
        } else {
            $('divDivida').classList.add('d-none');
            lDivida = false;
        }

        const elementoSentenca = $('dotacaoEstrutural').value.substr(28, 2);

        if (elementoSentenca === '91') {
            $('divSentenca').classList.remove('d-none');
            lSentenca = true;
        } else {
            $('divSentenca').classList.add('d-none');
            lSentenca = false;
        }

        $('saldoDotacao').value = js_formatar(oRetorno.saldo, 'f');

        if (oRetorno.parametroOrdenador === 1) {
            $('ordenador').value = oRetorno.ordenador.cgm;
            $('ordenadorDescr').value = oRetorno.ordenador.ordenador;
        } else if (oRetorno.parametroOrdenador === 2) {
            oRetorno.assinantes.forEach(function (oAssinante) {
                const selectOrdenador = $('ordenador')
                const selectOrdenadorDescr = $('ordenadordescr')

                selectOrdenador.innerHTML = selectOrdenadorDescr.innerHTML = '';

                selectOrdenador.add(new Option(oAssinante.cgm, oAssinante.cgm));
                selectOrdenadorDescr.add(new Option(oAssinante.nome, oAssinante.cgm));
            });
        }

        Swal.close()
    }

    function js_lancarCGMGrid()
    {
        const iNumCgm = $('z01_numcgm').value;
        const sNomeCgm = $('z01_nome').value;
        const sCgcCpf = $('z01_cgccpf').value;

        if (iNumCgm !== '') {

            if (aCredores.includes(iNumCgm)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Atenção!',
                    text: 'Credor ja lançado!'
                });

                $('z01_numcgm').value = '';
                $('z01_nome').value = '';
                $('z01_cgccpf').value = '';

                return false;
            }

            let aLinha = new Array();
            aLinha[0] = iNumCgm;
            aLinha[1] = js_formatar(sCgcCpf, 'cpfcnpj');
            aLinha[2] = sNomeCgm;
            aLinha[3] = `<button type="button" class="btn btn-success" id="btnExcluir" style="padding: 0 10px; height: 25px;" onclick="js_excluirCgm(this, '${iNumCgm}')">Excluir</button>`;
            oGridCGM.addRow(aLinha);
            oGridCGM.renderRows();

            aCredores.push(iNumCgm);

            $('z01_numcgm').value = '';
            $('z01_nome').value = '';
            $('z01_cgccpf').value = '';
        }

        const fTotalAtual = $('valorTotal').value;
        const iTotalCredores = Number($('containerGridCGMnumrows').innerText);
        
        $('containerGridCGMtotal').innerText = js_formatar((fTotalAtual * iTotalCredores), 'f');
    }

    const oAncoras = {
        cgm_view : {
            seq  : 'z01_numcgm',
            desc : 'z01_nome',
        },
        ordenador : {
            seq  : 'z01_numcgm',
            desc : 'z01_nome',
        },
        orcdotacao : {
            seq  : 'o58_coddot',
            desc : 'o56_descr',
        },
        pcmaterelelibaut : {
            seq  : 'pc01_codmater',
            desc : 'pc01_descrmater',
        },
        convconvenios : {
            seq  : 'c206_sequencial',
            desc : 'c206_objetoconvenio',
        },
        db_operacaodecredito : {
            seq  : 'op01_sequencial',
            desc : 'op01_numerocontratoopc',
        },
        emphist : {
            seq  : 'e40_codhist',
            desc : 'e40_descr',
        }
    };

    function js_pesquisaAncora(mostra, campo) 
    {
        ANCORA_EM_PROCESSO.name = campo;
        let sUrl, sParam = '';

        const oAncora  = oAncoras[campo];
        
        const sCampoSeq  = oAncora.seq;
        const sCampoDesc = oAncora.desc;
        const sCampoNome = campo === 'ordenador' ? 'cgm_view' : campo;        
        
        if (campo === 'orcdotacao' && ($('elementoItem').value === '0' || $('dataEmpenho').value === '')) {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Campos Data Empenho e Item devem ser preenchidos antes de selecionar a dotação!',
            });
            $('o58_coddot').value = '';
            return false;
        } else {
            iElemento = $('elemento').value;
        }

        if (mostra == true) {
            window.scrollTo(0, 0);

            if (campo === 'ordenador') {
                sParam = '|tipo&filtro=1';
            } else if (campo === 'cgm_view'){
                sParam = '|z01_cgccpf&lNovoDetalhe=1';
            } else if (campo === 'orcdotacao') {
                sParam = `|dl_estrutural&sSubelemento=${iElemento.substring(0,7)}&todasInstits=0`;
            } else if (campo === 'emphist'){
                sParam = '|e40_historico';
            }

            sUrl = `func_${sCampoNome}.php?funcao_js=parent.carregaDadosAncora|${sCampoSeq}|${sCampoDesc}${sParam}`;            

            const sFrame = `db_iframe_${sCampoNome}`;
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
                window[`db_iframe_${sCampoNome}`].show();
            }

        } else {
            let sCampo = campo === 'ordenador' ? campo : sCampoSeq
            const sCodItem = document.getElementById(sCampo).value;

            if (sCodItem != '') {            
                Swal.fire({
                    title: 'Processando...',
                    html: 'Aguarde...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });                

                if (campo === 'cgm_view'){
                    sParam = '&lNovoDetalheDesc=1';
                }else if (campo === 'ordenador'){
                    sParam = '&lNovoDetalhe=1';
                } else if (campo === 'orcdotacao') {
                    sParam = `&sSubelemento=${iElemento.substring(0,7)}&todasInstits=0&filtrarDescr=1`;
                }else if (campo === 'emphist'){
                    sParam = '&retorno=1';
                };

                sUrl = `func_${sCampoNome}.php?pesquisa_chave=${sCodItem}&funcao_js=parent.carregaDescAncora${sParam}`;                          

                js_OpenJanelaIframe(
                    'top.corpo',
                    `db_iframe_${sCampoNome}`,
                    sUrl,
                    'Pesquisa', false
                );

            } else {
                document.getElementById(oAncora.seq).value = "";
                document.getElementById(oAncora.desc).value = "";
                if (campo === 'orcdotacao' || campo === 'pcmaterelelibaut') js_limparDotacao();
                if ( campo === 'pcmaterelelibaut') js_limparItem(); 
            }
        }
    }

    function carregaDadosAncora(iCodigo, sDescricao, sParamExtra) 
    {  
        const sAncoraProcesso = ANCORA_EM_PROCESSO.name;
        const oAncora = oAncoras[sAncoraProcesso];
        const sFrameNome = sAncoraProcesso === 'ordenador' ? 'cgm_view' : sAncoraProcesso;        

        if (sAncoraProcesso === 'ordenador') {
            if (sParamExtra === 'JURIDICA') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Atenção!',
                    text: 'É obrigatório que o ordenador seja uma pessoa física!',
                });
                $('ordenador').value = '';
                $('ordenadorDescr').value = '';
            } else {
                $('ordenador').value = iCodigo;
                $('ordenadorDescr').value = sDescricao;
            }
        } else {            
            $(oAncora.seq).value = iCodigo;
            $(oAncora.desc).value = sDescricao;
            
            if (sAncoraProcesso === 'cgm_view') $(z01_cgccpf).value = sParamExtra;
            if (sAncoraProcesso === 'emphist') {
                $('resumo').value = $('informacoesOp').value = sParamExtra;
            }
            if (sAncoraProcesso === 'orcdotacao'){
                $('dotacaoEstrutural').value = sParamExtra; 
                js_verificarRecurso();
            } 
        }

        const sFrame = `db_iframe_${sFrameNome}`;
        if (window[sFrame]) window[sFrame].hide();

        if (sAncoraProcesso === 'pcmaterelelibaut') js_validaItem();
    }

    function carregaDescAncora(sDescricao, sErro, sParamExtra) 
    {
        const sAncoraProcesso = ANCORA_EM_PROCESSO.name;
        const oAncora = oAncoras[sAncoraProcesso];
        let sSeq = oAncora.seq;
        let sDesc = oAncora.desc;

        if (sAncoraProcesso === 'ordenador') {
            sSeq = 'ordenador'
            sDesc = 'ordenadorDescr';
            if (sParamExtra === 'JURIDICA') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Atenção!',
                    text: 'É obrigatório que o ordenador seja uma pessoa física!',
                });
                $(sSeq).value = "";
                $(sDesc).value = "";
                return false;
            }
        }

        if (sErro == true) {
            $(sSeq).value = "";
            $(sDesc).value = "";
            if (sAncoraProcesso === 'orcdotacao' || sAncoraProcesso === 'pcmaterelelibaut') js_limparDotacao();
            if (sAncoraProcesso === 'pcmaterelelibaut') js_limparItem();
            if (sAncoraProcesso === 'emphist') $('resumo').value = $('informacoesOp').value = '';

            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Registro não encontrado!',
            });
            return false;
        }

        $(sDesc).value = sDescricao;

        if (sAncoraProcesso === 'cgm_view') $(z01_cgccpf).value = sParamExtra;

        if (sAncoraProcesso === 'emphist') {
            $('resumo').value = $('informacoesOp').value = sParamExtra;
        }

        if (sAncoraProcesso === 'orcdotacao') {
            $('dotacaoEstrutural').value = sParamExtra;
            js_verificarRecurso();
        } else {
            Swal.close();
        } 
        

        if (sAncoraProcesso === 'pcmaterelelibaut') js_validaItem();
    }

    function js_verificarEsfera()
    {
        if ($('emendaParlamentar').value !== '3' && lEsferaEmendaParlamentar === true) {
            $('esferaParlamentar').disabled = false;
        } else {
            $('esferaParlamentar').disabled = true;
        }
    }

    function js_validaItem()
    {
        js_limparDotacao();
        const sUrlRPC = 'emp1_empenhoemlote.RPC.php';
        const oParam = new Object();
        oParam.exec = 'getInfoItem';
        oParam.item = $("pc01_codmater").value;

        const oAjax = new Ajax.Request(sUrlRPC, {
            method: 'post',
            parameters: 'json=' + Object.toJSON(oParam),
            onComplete: js_retornoValidaItem
        });
    }

    function js_limparItem() 
    {
        aElementos = {};
        aEleItens = {};
        $("unidade").disabled = true;

        const aDivs = [
            'divEleItem',
            'divControlarQtd',
            'divCpFolhaRural',
            'divAquisicaoRural'
        ];

        aDivs.forEach(function(campo) {
            $(campo).classList.add('d-none');
        });

        const aCampos = [
            'valorTotal',
            'valorUnitario',
            'quantidade',
            'elementoDescr',
            'elemento'
        ];

        aCampos.forEach(function(campo) {
            $(campo).value = '';
        });

        $('controlaQuantidade').value = 0;
    }

    function js_validaCpProducaoRural(campo)
    {
        const sAquisicaoRural = campo.value;
        
        if (sAquisicaoRural !== '0'){
            $('divCpFolhaRural').classList.remove('d-none');
        } else {
            $('cpFolhaRural').value = 1;
            $('divCpFolhaRural').classList.add('d-none');
        }
    }

    function js_retornoValidaItem(oAjax)
    {
        const oDados = eval("(" + oAjax.responseText + ")");
        const eleItemSelect = $('elementoItem');
        const eleItemDescrSelect = $('elementoItemdescr');
        eleItemSelect.innerHTML = '';
        eleItemDescrSelect.innerHTML = '';
        $("unidade").disabled = false;

        oDados.eleitens.forEach(function(elemento, index){
            const optionItem = document.createElement('option');
            const optionDescr = document.createElement('option');

            optionItem.text = elemento.elemento;
            optionItem.value = elemento.elemento;
            optionDescr.text = elemento.descr;

            optionItem.value = optionDescr.value = elemento.elemento;
            eleItemSelect.appendChild(optionItem);
            eleItemDescrSelect.appendChild(optionDescr);
        })
        $('divEleItem').classList.remove('d-none');

        aElementos = {};

        for (const [index, dados] of Object.entries(oDados.elementos)) {
            aElementos[index] = dados;
        }

        for (const [index, dados] of Object.entries(oDados.eleitens)) {
            aEleItens[dados.elemento] = dados;
        }

        js_preencheElemento(eleItemSelect.options[0].text);
    }

    function js_preencheElemento()
    {   
        const codele = $('elementoItem').value;
        if (aElementos[codele]) {
            $('elemento').value = aElementos[codele].elemento;
            $('elementoDescr').value = aElementos[codele].elementoDescr;
        }

        if (aEleItens[codele]) {
            $("unidade").value = aEleItens[codele].unidade;
            $("unidade").disabled = true;
            
            if (aEleItens[codele].servico === true) {
                $("divControlarQtd").classList.remove('d-none');
                js_verificaControlaQuantidade(false);
            } else {
                $("divControlarQtd").classList.add('d-none');
                $('controlaQuantidade').value = 0;
            }
        }

        if (aElementos[codele].elemento.substr(0,6) === '339030') {
            $('divAquisicaoRural').classList.remove('d-none');
        } else {
            $('divAquisicaoRural').classList.add('d-none');
            $('aquisicaoRural').value = '0';
        }

        const campoData = $('dataEmpenho');

        if (campoData.value !== '') {
            js_validaData(campoData);
        } else {
            js_limparDotacao();
        }
    }

    function js_limparDotacao()
    {         
        $('o58_coddot').value = '';
        $('dotacaoEstrutural').value = '';
        $('o56_descr').value = '';
        $('saldoDotacao').value = '';
        $('labelSaldoDotacao').innerText = 'Saldo da Dotação em : '
        $('divEmendaParlamentar').classList.add('d-none');
        $('divEmendaParlamentar').classList.add('d-none');            
        $('divConvenio').classList.add('d-none');
        $('divDivida').classList.add('d-none');
        $('divSentenca').classList.add('d-none');

        const aCampos = [
            'divEmendaParlamentar',
            'divEmendaParlamentar',
            'divConvenio',
            'divDivida',
            'divSentenca'
        ];

        aCampos.forEach(function(campo) {
            $(campo).classList.add('d-none');
        });

        $('dotacaoEstrutural').value = '';

        $('emendaParlamentar').disabled = $('esferaParlamentar').disabled = true;

        lConvenio = lDivida = lSentenca = false;

        if ($('ordenador').tagName === 'INPUT') {
            $('ordenador').value = $('ordenadorDescr').value = '';
        } else if ($('ordenador').tagName === 'SELECT'){
            const selectOrdenador = $('ordenador')
            const selectOrdenadorDescr = $('ordenadordescr')

            selectOrdenador.innerHTML = selectOrdenadorDescr.innerHTML = '';

            selectOrdenador.add(new Option(0, 0));
            selectOrdenadorDescr.add(new Option('Selecione', 0));
        }
    }

    function js_verificaControlaQuantidade(lControla) 
    {
        const inputQtd = $("quantidade");
        if (lControla == true) {
            inputQtd.style.backgroundColor = "#FFFFFF";
            inputQtd.removeAttribute("readonly");
            inputQtd.value = '';
        } else {
            inputQtd.style.backgroundColor = "#DEB887";
            inputQtd.setAttribute("readonly", true);
            inputQtd.value = 1;
        }
        js_calculaTotal();
    }

    function js_verificaTipoCompra(codigoTipoCompra) 
    {
        const oParam = new Object();
        oParam.sExecucao = 'getTipocompratribunal';
        oParam.Codtipocom = codigoTipoCompra;

        var oAjax = new Ajax.Request(
            'com4_tipocompra.RPC.php',
            {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParam),
                onComplete: js_validaMudancaTipoCompra
            }
        );
    }

    function js_validaMudancaTipoCompra(oAjax)
    {
        let oRetorno = eval("(" + oAjax.responseText + ")");

        if (oRetorno.tipocompratribunal != 13) {            
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                html: 'Tipo de compra inválido para este tipo de autorizao',
            });

            $('tipoCompra').value = iTipoCompra;
            $('tipoCompradescr').value = iTipoCompra;

            return;
        }
        
    }

    function js_preencheInfoOp()
    {
        $('informacoesOp').value = $('resumo').value;
    }

    function js_validaCamposObrigatorios() 
    {
        const camposObrigatorios = [
            'dataEmpenho',
            'tipoCompra',
            'tipoEmpenho',
            'resumo',
            'informacoesOp',
            'e40_codhist',
            'pc01_codmater',
            'elemento',
            'unidade',
            'quantidade',
            'valorUnitario',
            'valorTotal',
            'o58_coddot',
            'ordenador',
            'quantidade',
            'dataSentenca',
            'op01_sequencial',
            'c206_sequencial',
            'emendaParlamentar',
            'esferaParlamentar',
        ];

        const camposNome = [
            'Data Empenho',
            'Tipo de Compra',
            'Tipo de Empenho',
            'Resumo',
            'Informações da OP',
            'Histórico',
            'Item',
            'Elemento',
            'Unidade',
            'Quantidade',
            'Valor Unitário',
            'Valor Total',
            'Dotação',
            'Ordenador da Despesa',
            'Sentença',
            'Quantidade',
            'Divida Consolidada',
            'Convênio',
            'Emenda Parlamentar',
            'Esfera Parlamentar',
        ];

        let mensagem = '';

        camposObrigatorios.forEach((campo, idx) => {
            if ((campo === 'c206_sequencial' && !lConvenio) ||
            (campo === 'op01_sequencial' && !lDivida) ||
            (campo === 'dataSentenca' && !lSentenca) ||
            (campo === 'emendaParlamentar' && !lEmenda) ||
            (campo === 'esferaParlamentar' && !lEsferaEmendaParlamentar) 
            ) {
                return;
            }

            if ($F(campo).trim() === '' || ($F(campo) === '0' && campo === 'tipoEmpenho')) {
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

    function js_validaData(campoData)
    {
        if (campoData.value !== '') {
            const partes = campoData.value.split('-');
            
            js_limparDotacao();
            
            $('labelSaldoDotacao').innerText = `Saldo da dotação em ${partes[2]}/${partes[1]}/${partes[0]}: `;
        }
    }

    async function js_limpar()
    {
        const resultado = await Swal.fire({
            icon: 'question',
            title: 'Confirmação',
            html: 'Deseja limpar todos os campos?',
            showCancelButton: true,
            confirmButtonText: 'Sim',
            cancelButtonText: 'Não'
        });

        if (!resultado.isConfirmed) {
            return false;
        }

        document.querySelectorAll("input, textarea").forEach(el => {
            el.value = "";
        });

        document.querySelectorAll("#divEleItem, #divControlarQtd").forEach(div => {
            div.classList.add("d-none");
        });

        oGridCGM.clearAll(true);

        aEleItens = {};
        aElementos = {};
    }

    init();

</script>