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
    <body class="container">
        <form name="form1" id="form1" method="post">
            <fieldset >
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
                        <div class='row' id='divTipoAlteracao'>
                         <div class="col-6 mb-2 pr-0 select-container ">
                            <label for='tipoAlteracao' class='required-field'>Tipo de Alteração</label>
                                <?= db_select('tipoAlteracao', 
                                    [
                                        0 => ' Selecione',
                                        1 => ' Programa',
                                        2 => ' Atividades/Projetos',
                                        3 => ' Dotação'
                                    ],
                                    true,
                                    2,
                                    'disabled onchange="js_handleTipo(this.value)"');
                                ?>
                            </div>
                            <div id='divVersao' class="col-6 mb-2 pr-0 select-container d-none">
                                    <label for='ppaVersao' class='required-field'>Versão</label>
                                    <?
                                        db_select('ppaVersao', [], true, 1);
                                    ?>
                            </div>
                        </div>
                        <div class='row'>
                            <div id='divFiltro' class="col-12 mb-2 pr-0 select-container d-none">
                                    <label for='filtroIniciadosEm' >Filtrar iniciados em</label>
                                    <?
                                        db_input(
                                            'filtroIniciadosEm',
                                            10,
                                            3,
                                            true,
                                            'text',
                                            2,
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
                        <div id='divFiltrosDotacao' class='row d-none'>
                            <fieldset id='fieldsetFiltrosDotacao' class="m-0 ml-0 mb-2" style="float: left;">
                                <legend> Filtros </legend>
                                <div class="row" >
                                    <div class="col-2 form-group mb-2">
                                        <label for='o40_orgao'>
                                            <? db_ancora('Orgão', "js_pesquisaAncora(true, 'orcorgao')", 1); ?>
                                        </label>
                                        <?= 
                                            db_input(
                                                'o40_orgao',
                                                10,
                                                1,
                                                true,
                                                'text',
                                                2,
                                                "onchange='js_pesquisaAncora(false,\"orcorgao\")'",
                                                "",
                                                "",
                                                "",
                                                null,
                                                'form-control input-filtro'
                                            );
                                        ?>
                                    </div>
                                    <div class="col-10 mt-2-5 form-group">
                                        <?= 
                                            db_input(
                                                'o40_descr',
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
                                            )
                                        ?>
                                    </div>
                                </div>
                                <div class="row" >
                                    <div class="col-2 form-group mb-2">
                                        <label for='o41_unidade'>
                                            <? db_ancora('Unidade', "js_pesquisaAncora(true, 'orcunidade')", 1); ?>
                                        </label>
                                        <?= 
                                            db_input(
                                                'o41_unidade',
                                                10,
                                                1,
                                                true,
                                                'text',
                                                2,
                                                "onchange='js_pesquisaAncora(false,\"orcunidade\")'",
                                                "",
                                                "",
                                                "",
                                                null,
                                                'form-control input-filtro'
                                            );
                                        ?>
                                    </div>
                                    <div class="col-10 mt-2-5 form-group">
                                        <?= 
                                            db_input(
                                                'o41_descr',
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
                                            )
                                        ?>
                                    </div>
                                </div>
                                <div class="row" >
                                    <div class="col-2 form-group mb-2">
                                        <label for='o52_funcao'>
                                            <? db_ancora('Função', "js_pesquisaAncora(true, 'orcfuncao')", 1); ?>
                                        </label>
                                        <?= 
                                            db_input(
                                                'o52_funcao',
                                                10,
                                                1,
                                                true,
                                                'text',
                                                2,
                                                "onchange='js_pesquisaAncora(false,\"orcfuncao\")'",
                                                "",
                                                "",
                                                "",
                                                null,
                                                'form-control input-filtro'
                                            );
                                        ?>
                                    </div>
                                    <div class="col-10 mt-2-5 form-group">
                                        <?= 
                                            db_input(
                                                'o52_descr',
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
                                            )
                                        ?>
                                    </div>
                                </div>    
                                <div class="row" >
                                    <div class="col-2 form-group mb-2">
                                        <label for='o53_subfuncao'>
                                            <? db_ancora('Subfunção', "js_pesquisaAncora(true, 'orcsubfuncao')", 1); ?>
                                        </label>
                                        <?= 
                                            db_input(
                                                'o53_subfuncao',
                                                10,
                                                1,
                                                true,
                                                'text',
                                                2,
                                                "onchange='js_pesquisaAncora(false,\"orcsubfuncao\")'",
                                                "",
                                                "",
                                                "",
                                                null,
                                                'form-control input-filtro'
                                            );
                                        ?>
                                    </div>
                                    <div class="col-10 mt-2-5 form-group">
                                        <?= 
                                            db_input(
                                                'o53_descr',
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
                                            )
                                        ?>
                                    </div>
                                </div>
                                <div class="row" >
                                    <div class="col-2 form-group mb-2">
                                        <label for='o54_programa'>
                                            <? db_ancora('Programa', "js_pesquisaAncora(true, 'orcprograma')", 1); ?>
                                        </label>
                                        <?= 
                                            db_input(
                                                'o54_programa',
                                                10,
                                                1,
                                                true,
                                                'text',
                                                2,
                                                "onchange='js_pesquisaAncora(false,\"orcprograma\")'",
                                                "",
                                                "",
                                                "",
                                                null,
                                                'form-control input-filtro'
                                            );
                                        ?>
                                    </div>
                                    <div class="col-10 mt-2-5 form-group">
                                        <?= 
                                            db_input(
                                                'o54_descr',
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
                                            )
                                        ?>
                                    </div>
                                </div>    
                                <div class="row" >
                                    <div class="col-2 form-group mb-2">
                                        <label for='o55_projativ'>
                                            <? db_ancora('Projeto/Atividade', "js_pesquisaAncora(true, 'orcprojativ')", 1); ?>
                                        </label>
                                        <?= 
                                            db_input(
                                                'o55_projativ',
                                                10,
                                                1,
                                                true,
                                                'text',
                                                2,
                                                "onchange='js_pesquisaAncora(false,\"orcprojativ\")'",
                                                "",
                                                "",
                                                "",
                                                null,
                                                'form-control input-filtro'
                                            );
                                        ?>
                                    </div>
                                    <div class="col-10 mt-2-5 form-group">
                                        <?= 
                                            db_input(
                                                'o55_descr',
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
                                            )
                                        ?>
                                    </div>
                                </div>    
                                <div class="row" >
                                    <div class="col-2 form-group mb-2">
                                        <label for='o56_elemento'>
                                            <? db_ancora('Elemento', "js_pesquisaAncora(true, 'orcelemento')", 1); ?>
                                        </label>
                                        <?= 
                                            db_input(
                                                'o56_elemento',
                                                10,
                                                1,
                                                true,
                                                'text',
                                                2,
                                                "onchange='js_pesquisaAncora(false,\"orcelemento\")'",
                                                "",
                                                "",
                                                "",
                                                null,
                                                'form-control '
                                            );
                                            db_input(
                                                'o08_elemento',
                                                10,
                                                1,
                                                true,
                                                'hidden',
                                                2,
                                                "",
                                                "",
                                                "",
                                                "",
                                                null,
                                                'form-control input-filtro'
                                            );
                                        ?>
                                    </div>
                                    <div class="col-10 mt-2-5 form-group">
                                        <?= 
                                            db_input(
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
                                            )
                                        ?>
                                    </div>
                                </div>
                                <div class="row" >
                                    <div class="col-2 form-group mb-2">
                                        <label for='o15_codigo'>
                                            <? db_ancora('Fonte', "js_pesquisaAncora(true, 'orctiporec')", 1); ?>
                                        </label>
                                        <?= 
                                            db_input(
                                                'o15_codigo',
                                                10,
                                                1,
                                                true,
                                                'text',
                                                2,
                                                "onchange='js_pesquisaAncora(false,\"orctiporec\")'",
                                                "",
                                                "",
                                                "",
                                                null,
                                                'form-control input-filtro'
                                            );
                                        ?>
                                    </div>
                                    <div class="col-10 mt-2-5 form-group">
                                        <?= 
                                            db_input(
                                                'o15_descr',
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
                                            )
                                        ?>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        <div class="col-12 col-sm-12 mb-2 pr-0">
                            <button type="button" class="btn btn-success" id="btnPesquisar" style="margin: 0 2px;" onclick="js_pesquisarDados()" disabled>Buscar Dados</button>                        
                            <button type="button" class="btn btn-primary d-none" id="btnLimpar" style="margin: 0 2px;" onclick="js_limparCamposFiltro(false)">Limpar Filtros</button>                        
                        </div>
                    </fieldset>
                </div>
                <div class="row d-none" id='containerEdicao'>
                    <fieldset class='col-12'>
                        <legend><b>Dados para edição</b></legend>
                        <div class="d-none" id="divPrograma">
                            <div class="row" >
                                <div class="col-5 form-group mb-2 pr-0 mr-5 select-container">
                                    <label for="o54_tipoprograma">Tipo de Programa</label>
                                    <?
                                        $aTipoPrograma = [
                                            0 => "Selecione",
                                            1 => "Programa Finalístico",
                                            2 => "Programa de Apoio as Políticas e Áreas Especiais",
                                            3 => "Programa Temático",
                                            4 => "Programa de Gestão, Manutenção e Serviços ao Estado",
                                            5 => "Programa de Apoio Administrativo",
                                        ];
                                        db_select("o54_tipoprograma", $aTipoPrograma, true, 2);
                                    ?>
                                </div>
                                <div class="col-3 form-group mb-2">
                                    <label for="o17_dataini">Data de Inicio</label>
                                    <?= 
                                        db_input(
                                            'o17_dataini',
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
                                <div class="col-3 form-group mb-2">
                                    <label for="o17_datafin">Data de Término</label>
                                    <?= 
                                        db_input(
                                            'o17_datafin',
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
                            <div class="row">
                                <div class="col-12 form-group pr-0 mb-2 select-container">
                                    <label for="o54_publicoalvo">Publico Alvo</label>
                                    <? db_input('o54_publicoalvo', 40, null, true, 'text', 2,"","","","",null,"form-control h-100")?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 form-group pr-0 mb-2 select-container">
                                    <label for="o54_justificativa">Justificativa</label>
                                    <? db_input('o54_justificativa', 40, null, true, 'text', 2,"","","","",null,"form-control h-100")?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 form-group pr-0 mb-2 select-container">
                                    <label for="o54_finali">Finalidade</label>
                                    <? db_input('o54_finali', 40, null, true, 'text', 2,"","","","",null,"form-control h-100")?>
                                </div>
                            </div>
                        </div>
                        <div class="d-none" id="divProjAtiv">
                            <div class="row" >
                                <div class="col-2 form-group mb-2">
                                    <label for='o20_sequencial'>
                                        <? db_ancora('Unidade Responsavel', "js_pesquisaAncora(true, 'unidaderesp')", 1); ?>
                                    </label>
                                    <?= 
                                        db_input(
                                            'o20_sequencial',
                                            10,
                                            1,
                                            true,
                                            'text',
                                            1,
                                            "onchange='js_pesquisaAncora(false, \"unidaderesp\")'",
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
                                        'o20_descricao',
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
                            <div class="row" >
                                <div class="col-2 form-group mb-2">
                                    <label for='o22_codproduto'>
                                        <? db_ancora('Produto', "js_pesquisaAncora(true, 'orcproduto')", 1); ?>
                                    </label>
                                    <?= 
                                        db_input(
                                            'o22_codproduto',
                                            10,
                                            3,
                                            true,
                                            'text',
                                            1,
                                            "onchange='js_pesquisaAncora(false, \"orcproduto\")'",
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
                                        'o22_descrprod',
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
                                <div class="col-12 form-group pr-0 mb-2 select-container">
                                    <label for="o55_especproduto">Especificação do Produto</label>
                                    <? db_input('o55_especproduto', 40, null, true, 'text', 2,"","","","",null,"form-control h-100")?>
                                </div>
                            </div>
                            <div class="row" >
                                <div class="col-3 form-group mb-2">
                                    <label for='o55_descrunidade'>Unidade de Medida</label>
                                    <?= 
                                        db_input(
                                            'o55_descrunidade',
                                            10,
                                            3,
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
                                <div class="col-3 form-group mb-2">
                                    <label for='o55_valorunidade'>Unidade de Medida(Valor)</label>
                                    <?= 
                                        db_input(
                                            'o55_valorunidade',
                                            10,
                                            4,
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
                            </div>
                            <div class="row">
                                <div class="col-3 form-group mb-2">
                                    <label for='ano1' id='labelAno1'>Meta Física 1</label>
                                    <?= 
                                        db_input(
                                            'ano1',
                                            10,
                                            4,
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
                                <div class="col-3 form-group mb-2">
                                    <label for='ano2' id='labelAno2'>Meta Física 2</label>
                                    <?= 
                                        db_input(
                                            'ano2',
                                            10,
                                            4,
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
                                <div class="col-3 form-group mb-2">
                                    <label for='ano3' id='labelAno3'>Meta Física 3</label>
                                    <?= 
                                        db_input(
                                            'ano3',
                                            10,
                                            4,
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
                                <div class="col-3 form-group mb-2">
                                    <label for='ano4' id='labelAno4'>Meta Física 4</label>
                                    <?= 
                                        db_input(
                                            'ano4',
                                            10,
                                            4,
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
                            </div>
                            <div class='row'>
                                <div class="col-6 form-group mb-2 pr-0  select-container">
                                    <label for="o55_tipoacao">Tipo de Ação</label>
                                    <?
                                        $aTipoAção = [
                                            0 => "Selecione",
                                            1 => "Orçamentária",
                                            2 => "Não-Orçamentária",
                                        ];
                                        db_select("o55_tipoacao", $aTipoAção, true, 2);
                                    ?>
                                </div>
                                <div class="col-6 form-group mb-2 pr-0  select-container">
                                    <label for="o55_formaimplementacao">Forma de Implementação</label>
                                    <?
                                        $aImplementacao = [
                                            0 => 'Selecione',
                                            1 => 'Direta',
                                            2 => 'Descentralizada',
                                            3 => 'Transferência Obrigatória',
                                            4 => 'Transferência Voluntária',
                                            5 => 'Transferência em Linha de Crédito'];
                                        db_select("o55_formaimplementacao", $aImplementacao, true, 2);
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="d-none" id="divDotacao">
                            <div class="row">
                                <div class="col-5 form-group mb-2 pr-0 mr-5 select-container">
                                    <label for="tipoEdição">Tipo de Edição</label>
                                    <?
                                        $aTipoEdicao = [
                                            0 => "Selecione",
                                            'divEdicaoUnidade' => "Orgão/Unidade",
                                            'divEdicaoFuncao' => "Função",
                                            'divEdicaoSubfuncao' => "Subfunção",
                                            'divEdicaoPrograma' => "Programa",
                                            'divEdicaoProjAtiv' => "Projeto/Atividade",
                                            'divEdicaoElemento' => "Elemento",
                                            'divEdicaoFonte' => "Fonte",
                                        ];
                                        db_select("tipoEdição", $aTipoEdicao, true, 2, "onchange='js_validaTipoEdicao(this.value)'");
                                    ?>
                                </div>
                            </div>
                            <div class="row d-none div-edicao" id="divEdicaoUnidade">
                                <div class="col-2 form-group mb-2">
                                    <label for='edicao_o41_unidade' class='required-field'>
                                        <? db_ancora('Orgão/Unidade', "js_pesquisaAncora(true, 'edicao_orcunidade')", 1); ?>
                                    </label>
                                    <?= 
                                        db_input(
                                            'edicao_o41_unidade',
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
                                        db_input(
                                            'edicao_o41_orgao',
                                            10,
                                            1,
                                            true,
                                            'hidden',
                                            3
                                        );
                                    ?>
                                </div>
                                <div class="col-10 mt-2-5 form-group">
                                    <?=
                                        db_input(
                                            'edicao_o41_descr',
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
                                        )
                                    ?>
                                </div>
                            </div>
                            <div class="row d-none div-edicao" id="divEdicaoFuncao">
                                <div class="col-2 form-group mb-2">
                                    <label for='edicao_o52_funcao' class='required-field'>
                                        <? db_ancora('Função', "js_pesquisaAncora(true, 'edicao_orcfuncao')", 1); ?>
                                    </label>
                                    <?= 
                                        db_input(
                                            'edicao_o52_funcao',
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
                                    <?= 
                                        db_input(
                                            'edicao_o52_descr',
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
                                        )
                                    ?>
                                </div>
                            </div>
                            <div class="row d-none div-edicao" id="divEdicaoSubfuncao">
                                <div class="col-2 form-group mb-2">
                                    <label for='edicao_o53_subfuncao' class='required-field'>
                                        <? db_ancora('Subfunção', "js_pesquisaAncora(true, 'edicao_orcsubfuncao')", 1); ?>
                                    </label>
                                    <?= 
                                        db_input(
                                            'edicao_o53_subfuncao',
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
                                    <?= 
                                        db_input(
                                            'edicao_o53_descr',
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
                                        )
                                    ?>
                                </div>
                            </div>
                            <div class="row d-none div-edicao" id="divEdicaoPrograma">
                                <div class="col-2 form-group mb-2">
                                    <label for='edicao_o54_programa' class='required-field'>
                                        <? db_ancora('Programa', "js_pesquisaAncora(true, 'edicao_orcprograma')", 1); ?>
                                    </label>
                                    <?= 
                                        db_input(
                                            'edicao_o54_programa',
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
                                    <?= 
                                        db_input(
                                            'edicao_o54_descr',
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
                                        )
                                    ?>
                                </div>
                            </div>
                            <div class="row d-none div-edicao" id="divEdicaoProjAtiv">
                                <div class="col-2 form-group mb-2">
                                    <label for='edicao_o55_projativ' class='required-field'>
                                        <? db_ancora('Projeto/Atividade', "js_pesquisaAncora(true, 'edicao_orcprojativ')", 1); ?>
                                    </label>
                                    <?= 
                                        db_input(
                                            'edicao_o55_projativ',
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
                                    <?= 
                                        db_input(
                                            'edicao_o55_descr',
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
                                        )
                                    ?>
                                </div>
                            </div>
                            <div class="row d-none div-edicao" id="divEdicaoElemento">
                                <div class="col-2 form-group mb-2">
                                    <label for='edicao_o56_elemento' class='required-field'>
                                        <? db_ancora('Elemento', "js_pesquisaAncora(true, 'edicao_orcelemento')", 1); ?>
                                    </label>
                                    <?= 
                                        db_input(
                                            'edicao_o08_elemento',
                                            10,
                                            1,
                                            true,
                                            'hidden',
                                            2,
                                            "",
                                            "",
                                            "",
                                            "",
                                            null,
                                            'form-control'
                                        );
                                        db_input(
                                            'edicao_o56_elemento',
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
                                    <?= 
                                        db_input(
                                            'edicao_o56_descr',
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
                                        )
                                    ?>
                                </div>
                            </div>
                            <div class="row d-none div-edicao" id="divEdicaoFonte">
                                <div class="col-2 form-group mb-2">
                                    <label for='edicao_o15_codigo' class='required-field'>
                                        <? db_ancora('Fonte', "js_pesquisaAncora(true, 'edicao_orctiporec')", 1); ?>
                                    </label>
                                    <?= 
                                        db_input(
                                            'edicao_o15_codigo',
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
                                    <?= 
                                        db_input(
                                            'edicao_o15_descr',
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
                                        )
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 mb-2 pr-0">
                            <button type="button" class="btn btn-success" id="btnEditar" style="margin: 0 2px;" onclick="js_editarDados()" disabled>Alterar Dados</button>
                            <button type="button" class="btn btn-primary d-none" id="btnLimparEdicao" style="margin: 0 2px;" onclick="js_limparCamposFiltro(true)">Limpar Campo</button>                        
                        </div>
                    </fieldset>
                </div>
                <div class="inner-container">
                    <div class="row mt-4">
                        <div class="col-12 d-none" id="containerGridPrograma"></div>
                        <div class="col-12 d-none" id="containerGridProjAtiv"></div>
                        <div class="col-12 d-none" id="containerGridDotacao"></div>
                    </div>
                </div>
            </fieldset>
        </form>
    </body>
</html>

<script>
    const url = 'orc1_edicaolote001.RPC.php';    
    const oGridPrograma = new DBGrid('containerGridPrograma');
    const oGridProjAtiv = new DBGrid('containerGridProjAtiv');
    const oGridDotacao = new DBGrid('containerGridDotacao');
    const oDBToogleFiltros = new DBToogle('fieldsetFiltrosDotacao', true);
    const FRAME_FILTROS = 'ppadotacao';
    const tiposPrograma = {
        0 : "Sem Tipo Definido",
        1 : "Programa Finalístico",
        2 : "Programa de Apoio as Políticas e Áreas Especiais",
        3 : "Programa Temático",
        4 : "Programa de Gestão, Manutenção e Serviços ao Estado",
        5 : "Programa de Apoio Administrativo",
    };
    const aTipoAcao = {
        0 : "Sem Tipo Definido",
        1 : "Orçamentária",
        2 : "Não-Orçamentária",
    };
    const aImplementacao = {
        0 : "Sem Tipo Definido",
        1 : 'Direta',
        2 : 'Descentralizada',
        3 : 'Transferência Obrigatória',
        4 : 'Transferência Voluntária',
        5 : 'Transferência em Linha de Crédito',
    };
    let anoLei = 0;
    let ancoraEmProcesso = '';
    
    const ANCORA_EM_PROCESSO = {
        name: null
    };

    function init() 
    {
        initGrid();
    }

    function initGrid()
    {
        oGridPrograma.nameInstance = 'oGridPrograma';
        oGridPrograma.setCheckbox(0);
        oGridPrograma.inicializaTooltip();

        oGridPrograma.setHeaderOrderable([
            {orderable: false, slug: 'o54_programa'},
            {orderable: true, slug: 'o54_descr', default: false},
            {orderable: true, slug: 'o54_tipoprograma', default: false},
            {orderable: true, slug: 'o17_dataini', default: false},
            {orderable: true, slug: 'o54_publicoalvo', default: false},
        ]);
        
        oGridPrograma.setHeader([
            'Código',
            'Nome',
            'Tipo de Programa',
            'Horizonte Temporal',
            'Publico Alvo',
            'Justificativa',
            'Finalidade'
        ]);

        oGridPrograma.setCellAlign([
            'center',
            'left',
            'left',
            'center',
            'left',
            'left',
            'left',
        ]);

        oGridPrograma.setCellWidth([
            '100px',
            '200px',
            '200px',
            '200px',
            '200px',
            '400px',
            '400px',
        ]);

        oGridPrograma.allowSelectColumns(true);
        oGridPrograma.setHeight(350);
        oGridPrograma.showV2(document.getElementById('containerGridPrograma'));

        oGridPrograma.orderableInitialize((activeSortColumns) => {

            oGridPrograma.showLoading();

            let oParam = new Object();
            oParam.exec = 'getProgramas';
            oParam.ppaLei = $('o01_sequencial').value;
            oParam.filtroCodigo = $('filtroIniciadosEm').value;
            oParam.ordenacao = activeSortColumns.length > 0 ? activeSortColumns : oGridPrograma.getActiveSortColumns();
            
            new Ajax.Request(
            url,
            {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParam),
                onComplete: js_montaGridProgramas
            });
        });

        oGridProjAtiv.nameInstance = 'oGridProjAtiv';
        oGridProjAtiv.setCheckbox(0);
        oGridProjAtiv.inicializaTooltip();

        oGridProjAtiv.setHeaderOrderable([
            {orderable: false, slug: 'o55_projativ'},
            {orderable: true, slug: 'o55_descr', default: false},
            {orderable: true, slug: 'o22_descrprod', default: false},
            {orderable: true, slug: 'o20_descricao', default: false},
            {orderable: true, slug: 'o55_descrunidade', default: false},
            {orderable: true, slug: 'o55_valorunidade', default: false},
        ]);

        oGridProjAtiv.setHeader([
            'Código',
            'Nome',
            'Produto',
            'Unidade Responsavel',
            'Unidade de Medida',
            'Unidade de Medida(Valor)',
            'Tipo de Ação',
            'Forma de Implementação',
            'Especificação do Produto',
            'Meta Física'
        ]);

        oGridProjAtiv.setCellAlign([
            'center',
            'left',
            'left',
            'left',
            'left',
            'center',
            'left',
            'left',
            'left',
            'center',
        ]);

        oGridProjAtiv.setCellWidth([
            '100px',
            '300px',
            '300px',
            '300px',
            '200px',
            '200px',
            '200px',
            '200px',
            '500px',
            '500px',
        ]);

        oGridProjAtiv.allowSelectColumns(true);
        oGridProjAtiv.setHeight(350);
        oGridProjAtiv.showV2(document.getElementById('containerGridProjAtiv'));
        
        oGridProjAtiv.orderableInitialize((activeSortColumns) => {

            oGridProjAtiv.showLoading();

            let oParam = new Object();
            oParam.exec = 'getProjAtiv';
            oParam.ppaLei = $('o01_sequencial').value;
            oParam.filtroCodigo = $('filtroIniciadosEm').value;
            oParam.ordenacao = activeSortColumns.length > 0 ? activeSortColumns : oGridPrograma.getActiveSortColumns();
            
            new Ajax.Request(
            url,
            {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParam),
                onComplete: js_montaGridProjAtiv
            });
        });

        oGridDotacao.nameInstance = 'oGridDotacao';
        oGridDotacao.setCheckbox(0);
        oGridDotacao.inicializaTooltip();

        oGridDotacao.setHeaderOrderable([
            {orderable: true, slug: 'o08_orgao', default: false},
            {orderable: true, slug: 'o08_unidade', default: false},
            {orderable: true, slug: 'o08_funcao', default: false},
            {orderable: true, slug: 'o08_subfuncao', default: false},
            {orderable: true, slug: 'o08_projativ', default: false},
            {orderable: true, slug: 'o08_elemento', default: false},
            {orderable: true, slug: 'o08_recurso', default: false},
        ]);
        
        oGridDotacao.setHeader([
            'Orgão',
            'Unidade',
            'Função',
            'Subfunção',
            'Programa',
            'Projeto/Atividade',
            'Elemento',
            'Fonte'
        ]);

        oGridDotacao.setCellAlign([
            'center',
            'center',
            'center',
            'center',
            'center',
            'center',
            'center',
            'center',
        ]);

        oGridDotacao.setCellWidth([
            '11%',
            '11%',
            '11%',
            '11%',
            '11%',
            '11%',
            '18%',
            '13%',
        ]);

        oGridDotacao.allowSelectColumns(true);
        oGridDotacao.setHeight(350);
        oGridDotacao.showV2(document.getElementById('containerGridDotacao'));

        oGridDotacao.orderableInitialize((activeSortColumns) => {

            oGridDotacao.showLoading();

            let oParam = new Object();
            oParam.exec = 'getDotacao';
            oParam.versao = $('ppaVersao').value;
            oParam.ppalei = $('o01_sequencial').value;

            oParam.dados = {};
            const inputFiltro = document.querySelectorAll('.input-filtro');

            inputFiltro.forEach(input => {
                const valor = input.value.trim();
                if (valor !== '') oParam.dados[input.id] = valor; 
            });

            oParam.ordem = activeSortColumns.length > 0 ? activeSortColumns : oGridDotacao.getActiveSortColumns();
            
            new Ajax.Request(
            url,
            {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParam),
                onComplete: js_montaGridDotacao
            });
        });
    }

    function js_handleTipo(tipo)
    {
        const processoPrograma = tipo === '1';
        const processoProjAtiv = tipo === '2';
        const processoDotacao = tipo === '3';

        $('divFiltro').classList.toggle('d-none', !(processoPrograma || processoProjAtiv));
        $('divVersao').classList.toggle('d-none', false);
        $('divFiltrosDotacao').classList.toggle('d-none', !processoDotacao);
        $('divPrograma').classList.add('d-none');
        $('divProjAtiv').classList.add('d-none');
        $('divDotacao').classList.add('d-none');
        $('containerGridPrograma').classList.add('d-none');
        $('containerGridProjAtiv').classList.add('d-none');
        $('containerGridDotacao').classList.add('d-none');
        $('containerEdicao').classList.add('d-none');
        oGridProjAtiv.clearAll(true);
        oGridPrograma.clearAll(true);
        oGridDotacao.clearAll(true);
                
        $('btnPesquisar').disabled = !['1', '2', '3'].includes(tipo);
        $('btnLimpar').classList.toggle('d-none', !processoDotacao);
        $('btnLimparEdicao').classList.toggle('d-none', !processoDotacao);
        
    }

    function js_validaTipoEdicao(sCampo)
    {
        document.querySelectorAll('.div-edicao').forEach(div => {
            div.classList.toggle('d-none', true);
        });

        $(sCampo).classList.toggle('d-none', false);
    }


    function js_pesquisaVersao()
    {
        const oParam = new Object();
        oParam.exec = 'getVersao';
        oParam.ppaLei = $('o01_sequencial').value;
        const oAjax = new Ajax.Request(
                    url, 
                    {
                        method    : 'post', 
                        parameters: 'json='+js_objectToJson(oParam), 
                        onComplete: function (oAjax) {
                            var oRetorno = eval("("+oAjax.responseText+")");
                            const select = document.getElementById("ppaVersao");
                            select.innerHTML = "";
                            oRetorno.data.forEach(function (opcao, index) {
                                const sDataInicio = opcao.o119_datainicio !== null ? js_formatar(opcao.o119_datainicio,"d") : '';
                                const sDataFim = opcao.o119_datatermino !== null ? js_formatar(opcao.o119_datatermino,"d") : '';
                                const option = new Option("P"+opcao.o119_versao+" - "+ sDataInicio+" - "+sDataFim, opcao.o119_sequencial);
                                select.appendChild(option);
                            })
                            select.disabled = false;
                            select.selectedIndex = select.options.length - 1;
                        }
                    }
                );
    }

    function js_pesquisarDados() 
    {
        document.getElementById('btnEditar').disabled = true;

        if ($('o01_descricao').value === '') {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                html: 'Selecione uma Lei de PPA',
            });
            return false;
        }
        
        const tipoAlteracao = $('tipoAlteracao').value;
        const processoPrograma = tipoAlteracao === '1';
        const processoProjAtiv = tipoAlteracao === '2';
        const processoDotacao = tipoAlteracao === '3';

        $('divPrograma').classList.toggle('d-none', !processoPrograma);
        $('divProjAtiv').classList.toggle('d-none', !processoProjAtiv);
        $('divDotacao').classList.toggle('d-none', !processoDotacao);
        $('containerGridPrograma').classList.toggle('d-none', !processoPrograma);
        $('containerGridProjAtiv').classList.toggle('d-none', !processoProjAtiv);
        $('containerGridDotacao').classList.toggle('d-none', !processoDotacao);
        $('containerEdicao').classList.remove('d-none');
        
        const oGrids = {
            1 : {grid : oGridPrograma, exec : 'getProgramas', onComplete : js_montaGridProgramas},
            2 : {grid : oGridProjAtiv, exec : 'getProjAtiv', onComplete : js_montaGridProjAtiv},
            3 : {grid : oGridDotacao, exec : 'getDotacao', onComplete : js_montaGridDotacao}
        };

        const oGridProcesso = oGrids[tipoAlteracao];

        if (oGridProcesso) {

            oGridProcesso.grid.clearAll(true);
            oGridProcesso.grid.showLoading();

            const oParam = {
                exec   : oGridProcesso.exec,
                ppaLei : $('o01_sequencial').value,
            }

            if (processoPrograma || processoProjAtiv) {
    
                oParam.versao = $('ppaVersao').value;
                oParam.filtroCodigo = $('filtroIniciadosEm').value;
                
            } else if (processoDotacao) {

                oParam.versao = $('ppaVersao').value;
                oParam.dados = {};

                document.querySelectorAll('.input-filtro').forEach(input => {
                    const valor = input.value.trim();
                    if (valor !== '') oParam.dados[input.id] = valor;                     
                });
            }
    
            new Ajax.Request(
            url,
            {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParam),
                onComplete: oGridProcesso.onComplete
            });
        }
    }

    function js_montaGridProgramas(oAjax)
    {
        let oRetorno = JSON.parse(oAjax.responseText);
        oGridPrograma.clearAll(true);
        oRetorno.data.forEach(function(oPrograma, iSeq){
            datInicio = oPrograma.data_inicio ? js_formatar(oPrograma.data_inicio, 'd') : '';
            dataFim   = oPrograma.data_fim ? js_formatar(oPrograma.data_fim, 'd') : '';

            let aLinha = new Array();
            aLinha[0] = `${oPrograma.codigo}`.toString().padStart(4, '0');
            aLinha[1] = oPrograma.nome;
            aLinha[2] = tiposPrograma[oPrograma.tipo_programa];
            aLinha[3] = `${datInicio} - ${dataFim}`;
            aLinha[4] = oPrograma.publico_alvo;
            aLinha[5] = oPrograma.justificativa;
            aLinha[6] = oPrograma.finalidade;

            oGridPrograma.addRow(aLinha);
        });
        oGridPrograma.renderRows();
        oGridPrograma.hideLoading();
    }

    function js_montaGridProjAtiv(oAjax)
    {
        let oRetorno = JSON.parse(oAjax.responseText);
        oGridProjAtiv.clearAll(true);
        oRetorno.data.forEach(function(oPrograma, iSeq){
            let aLinha = new Array();
            aLinha[0] = `${oPrograma.codigo}`.toString().padStart(4, '0');
            aLinha[1] = oPrograma.nome;
            aLinha[2] = oPrograma.produto;
            aLinha[3] = oPrograma.unidade;
            aLinha[4] = oPrograma.unidade_medida;
            aLinha[5] = js_formatar(oPrograma.preco_unitario, 'f');
            aLinha[6] = aTipoAcao[oPrograma.tipoacao];
            aLinha[7] = aImplementacao[oPrograma.implementacao];
            aLinha[8] = oPrograma.especproduto;
            aLinha[9] = oPrograma.metafisica;

            oGridProjAtiv.addRow(aLinha);
        });
        oGridProjAtiv.renderRows();
        oGridProjAtiv.fixedColumns(1, 0);
        oGridProjAtiv.hideLoading();
    }

    function js_montaGridDotacao(oAjax)
    {
        let oRetorno = JSON.parse(oAjax.responseText);
        oGridDotacao.clearAll(true);
        oRetorno.data.forEach(function(oDotacao, iSeq){
            let aLinha = new Array();
            aLinha[0] = oDotacao.orgao === 0 ?  '0' : oDotacao.orgao;
            aLinha[1] = oDotacao.unidade === 0 ?  '0' : oDotacao.unidade;
            aLinha[2] = oDotacao.funcao === 0 ?  '0' : oDotacao.funcao;
            aLinha[3] = oDotacao.subfuncao === 0 ?  '0' : oDotacao.subfuncao;
            aLinha[4] = oDotacao.programa === 0 ?  '0' : oDotacao.programa;
            aLinha[5] = oDotacao.projativ === 0 ?  '0' : oDotacao.projativ;
            aLinha[6] = oDotacao.elemento;
            aLinha[7] = oDotacao.recurso;

            oGridDotacao.addRow(aLinha);
        });
        oGridDotacao.hideLoading();
        oGridDotacao.fixedColumns(1, 0);
        oGridDotacao.renderRows();
    }

    async function js_editarDados() 
    {
        const resultado = await Swal.fire({
            icon: 'question',
            title: 'Confirmação',
            html: 'Deseja editar todos os itens selecionados?',
            showCancelButton: true,
            confirmButtonText: 'Sim',
            cancelButtonText: 'Não'
        });

        if (!resultado.isConfirmed) {
            return false;
        }

        const mostraLoading = () => Swal.fire({
            title: 'Processando...',
            html: 'Aguarde, editando itens...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        const erroNenhumItemSelecionado = () => Swal.fire({
            icon: 'warning',
            title: 'Atenção!',
            text: 'Nenhum item foi selecionado.',
        });
        
        let oParam = new Object();
        oParam.ppaLei = $('o01_sequencial').value;
        oParam.versao = $('ppaVersao').value;
        if ($('tipoAlteracao').value === '1') {
            const aEventos = oGridPrograma.getSelection();
            if (aEventos.length === 0) {
                erroNenhumItemSelecionado();
                return false;
            }

            mostraLoading();

            oParam.exec   = 'editarProgramas';

            oParam.programas = aEventos
            .map(linha =>linha[1].replace(/^0{0,3}/, ''))
            .join(',');

            oParam.dados  = {
                tipoPrograma : $('o54_tipoprograma').value,
                dataInicio : $('o17_dataini').value,
                dataFim : $('o17_datafin').value,
                publicoAlvo : $('o54_publicoalvo').value,
                justificativa : $('o54_justificativa').value,
                finalidade : $('o54_finali').value,
            }

        } else if ($('tipoAlteracao').value === '2') {

            const aEventos = oGridProjAtiv.getSelection();

            if (aEventos.length == 0) {
                erroNenhumItemSelecionado();
                return false;
            }

            mostraLoading();

            oParam.exec = 'editarProjAtiv';

            oParam.projativ = aEventos
                .map(linha => linha[1].replace(/^0{0,3}/, ''))
                .join(',');

            oParam.dados  = {
                produto              : $('o22_codproduto').value,
                unidade              : $('o20_sequencial').value,
                unidadeMedida        : $('o55_descrunidade').value,
                unidadeMedidaValor   : $('o55_valorunidade').value,
                tipoAcao             : $('o55_tipoacao').value,
                implementacao        : $('o55_formaimplementacao').value,
                especProduto         : $('o55_especproduto').value,
                [`ano${anoLei}`]     : $('ano1').value,
                [`ano${anoLei + 1}`] : $('ano2').value,
                [`ano${anoLei + 2}`] : $('ano3').value,
                [`ano${anoLei + 3}`] : $('ano4').value,
            }

        } else if ($('tipoAlteracao').value === '3'){
            const aEventos = oGridDotacao.getSelection();
            
            if (aEventos.length == 0) {
                erroNenhumItemSelecionado();
                return false;
            }
            
            mostraLoading();

            const sTipoEdicao = $('tipoEdição').value;
            const inputEdicao = document.querySelector(`#${sTipoEdicao} input`).value;
            const sNome = sTipoEdicao.slice(9).toLowerCase();

            oParam.exec = 'editarDotacao';
            oParam.dotacoes = aEventos.map(function(linha){
                return {
                    orgao     : linha[1],
                    unidade   : linha[2],
                    funcao    : linha[3],
                    subfuncao : linha[4],
                    programa  : linha[5],
                    projativ  : linha[6],
                    elemento  : linha[7],
                    fonte     : linha[8],
                };
            });

            oParam.dados = {
                [sNome] : inputEdicao
            };

            if (sNome === 'unidade') oParam.dados['orgao'] = $('edicao_o41_orgao').value;
        }

        new Ajax.Request(
            url, {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParam),
                onComplete: function(oAjax) {
                    const oRetorno = JSON.parse(oAjax.responseText);
                    Swal.fire({
                        icon: oRetorno.status == 200 ? 'success' : 'warning',
                        title: oRetorno.status == 200 ? 'Sucesso!' : 'Atenção!',
                        text: oRetorno.message,
                    });

                    if (oRetorno.status == 200) {
                        js_pesquisarDados();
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

       return false;
    }

    const oAncoras = {
        ppalei : {
            seq  : 'o01_sequencial',
            desc : 'o01_descricao',
        },
        orcproduto : {
            seq  : 'o22_codproduto',
            desc : 'o22_descrprod',
        },
        unidaderesp : {
            seq  : 'o20_sequencial',
            desc : 'o20_descricao',
        },
        orcorgao : {
            seq    : 'o40_orgao',
            desc   : 'o40_descr',
            funcao : 'orgao'
        },
        orcunidade : {
            seq    : 'o41_unidade',
            desc   : 'o41_descr',
            funcao : 'filtro'
        },
        orcfuncao : {
            seq    : 'o52_funcao',
            desc   : 'o52_descr',
            funcao : 'filtro'
        },
        orcsubfuncao : {
            seq    : 'o53_subfuncao',
            desc   : 'o53_descr',
            funcao : 'filtro'
        },
        orcprograma : {
            seq    : 'o54_programa',
            desc   : 'o54_descr',
            funcao : 'filtro'
        },
        orcprojativ : {
            seq    : 'o55_projativ',
            desc   : 'o55_descr',
            funcao : 'filtro'
        },
        orcelemento : {
            seq    : 'o56_elemento',
            desc   : 'o56_descr',
            funcao : 'filtro'
        },
        orctiporec : {
            seq    : 'o15_codigo',
            desc   : 'o15_descr',
            funcao : 'filtro'
        },
        edicao_orcunidade : {
            seq    : 'edicao_o41_unidade',
            desc   : 'edicao_o41_descr',
            funcao : 'edicao',
        },
        edicao_orcfuncao : {
            seq    : 'edicao_o52_funcao',
            desc   : 'edicao_o52_descr',
            funcao : 'edicao',
        },
        edicao_orcsubfuncao : {
            seq    : 'edicao_o53_subfuncao',
            desc   : 'edicao_o53_descr',
            funcao : 'edicao',
        },
        edicao_orcprograma : {
            seq    : 'edicao_o54_programa',
            desc   : 'edicao_o54_descr',
            funcao : 'edicao',
        },
        edicao_orcprojativ : {
            seq    : 'edicao_o55_projativ',
            desc   : 'edicao_o55_descr',
            funcao : 'edicao',
        },
        edicao_orcelemento : {
            seq    : 'edicao_o56_elemento',
            desc   : 'edicao_o56_descr',
            funcao : 'edicao',
        },
        edicao_orctiporec : {
            seq    : 'edicao_o15_codigo',
            desc   : 'edicao_o15_descr',
            funcao : 'edicao',
        },
    };

    function js_pesquisaAncora(mostra, campo) 
    {
        ANCORA_EM_PROCESSO.name = campo;
        let sUrl, sParam;

        const oAncora = oAncoras[campo];
        const isEdicao = oAncora.funcao === 'edicao';
        const isFiltro = oAncora.funcao === 'filtro';
        
        const sCampoSeq = isEdicao ? oAncora.seq.replace(/^edicao_/, '') : oAncora.seq;
        const sCampoDesc = isEdicao ? oAncora.desc.replace(/^edicao_/, '') : oAncora.desc;
        const sCampoNome = isEdicao ? campo.replace(/^edicao_/, '') : (isFiltro ? FRAME_FILTROS : campo);

        if (isFiltro) {
            const inputFiltro = document.querySelectorAll('.input-filtro');
            const oParam = {};

            inputFiltro.forEach(input => {
                const valor = input.value.trim();
                if (valor !== '') oParam[input.id] = valor;
                if (input.id === sCampoSeq ) oParam[input.id] = true;
            });

            if (campo === 'orcelemento') {
                oParam['o56_elemento'] = true;
                delete(oParam['o08_elemento']);
            }

            oParam['anoppa'] = anoLei;

            sParam = encodeURIComponent(JSON.stringify(oParam));

        }

        if (mostra == true) {
            window.scrollTo(0, 0);
            if (isFiltro) {

                const sParamExtraAncora = campo === 'orcelemento' ? '|o08_elemento' : '';

                sUrl = `func_${sCampoNome}.php?filtros=${sParam}&funcao_js=parent.carregaDadosAncora|${sCampoSeq}|${sCampoDesc}${sParamExtraAncora}`;

            } else {

                const sParamExtraAncora = 
                    campo === 'edicao_orcunidade' ? '|o41_orgao' :
                    campo === 'edicao_orcelemento' ? '|o56_codele' :
                    campo === 'ppalei' ? '|o01_anoinicio' : 
                    campo === 'orcelemento' ? '|o08_elemento' : '';
                
                sUrl = `func_${sCampoNome}.php?funcao_js=parent.carregaDadosAncora|${sCampoSeq}|${sCampoDesc}${sParamExtraAncora}`;            
            }                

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
            const sCodItem = document.getElementById(oAncora.seq).value;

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

                if (isFiltro) {
                    sUrl = `func_${sCampoNome}.php?filtros=${sParam}&pesquisa_chave=${sCodItem}&funcao_js=parent.carregaDescAncora`;
                } else {
                    
                    const sParamExtra = campo === 'ppalei' ? '&anoInicial=1' : ''; 
                    sUrl = `func_${sCampoNome}.php?pesquisa_chave=${sCodItem}&funcao_js=parent.carregaDescAncora${sParamExtra}`;          
                }

                js_OpenJanelaIframe(
                    'top.corpo',
                    `db_iframe_${sCampoNome}`,
                    sUrl,
                    'Pesquisa', false
                );

            } else {
                document.getElementById(oAncora.seq).value = "";
                document.getElementById(oAncora.desc).value = "";
                if (campo === 'orcelemento' ) $('o08_elemento').value = "";
            }
        }
    }

    function carregaDadosAncora(iCodigo, sDescricao, iParamExtra = null) 
    {  
        const sAncoraProcesso = ANCORA_EM_PROCESSO.name;
        const oAncora = oAncoras[sAncoraProcesso];
        const sFrameNome = oAncora.funcao === 'filtro' ? FRAME_FILTROS : sAncoraProcesso;        

        $(oAncora.seq).value = iCodigo;
        $(oAncora.desc).value = sDescricao;

        if (sAncoraProcesso === 'edicao_orcunidade' && iParamExtra !== null) $('edicao_o41_orgao').value = iParamExtra;

        if (sAncoraProcesso === 'edicao_orcelemento' && iParamExtra !== null) $('edicao_o08_elemento').value = iParamExtra;
        
        if (sAncoraProcesso === 'orcelemento' && iParamExtra !== null) $('o08_elemento').value = iParamExtra;

        if (sAncoraProcesso === 'ppalei'){        
            anoLei = Number(iParamExtra);
            for (let i = 1; i <= 4; i++) {
                $('labelAno' + i).innerText = `Meta Física ${anoLei + (i - 1)}`;
            }
            $('tipoAlteracao').disabled = false;

            js_pesquisaVersao();
        }

        const sFrame = `db_iframe_${sFrameNome.replace(/^edicao_/, '')}`;
        if (window[sFrame]) window[sFrame].hide();
    }

    function carregaDescAncora(sDescricao, sErro, iParamExtra = null) 
    {
        const sAncoraProcesso = ANCORA_EM_PROCESSO.name;
        const oAncora = oAncoras[sAncoraProcesso];

        $(oAncora.desc).value = sDescricao;

        if (sAncoraProcesso === 'orcelemento' && iParamExtra !== null) {
            $('o08_elemento').value = iParamExtra[0];
            $('o56_elemento').value = iParamExtra[1];
        } 

        if (sAncoraProcesso === 'ppalei'){  
            anoLei = Number(iParamExtra);       
            for (let i = 1; i <= 4; i++) {
                $('labelAno' + i).innerText = `Meta Física ${anoLei + (i - 1)}`;
            }
            $('tipoAlteracao').disabled = false;

            js_pesquisaVersao();
        }
        Swal.close();
        if (sErro == true) {
            $(oAncora.seq).value = "";
            $(oAncora.desc).value = "";

            if (sAncoraProcesso === 'ppalei') $('tipoAlteracao').disabled = true;

            if (sAncoraProcesso === 'orcelemento') $('o08_elemento').value = '';

            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Item não encontrado!',
            });
        }
    }

    function js_limparCamposFiltro(isEdicao) {
        const nomesCampos = [
            'o40_orgao', 'o40_descr',
            'o41_unidade', 'o41_descr',
            'o52_funcao', 'o52_descr',
            'o53_subfuncao', 'o53_descr',
            'o54_programa', 'o54_descr',
            'o55_projativ', 'o55_descr',
            'o56_elemento', 'o08_elemento', 'o56_descr', 'o56_codele',
            'o15_codigo', 'o15_descr'
        ];

        nomesCampos.forEach(nome => {
            const sNomeCampo = isEdicao ? `edicao_${nome}` : nome;
            const campo = document.querySelector(`[name="${sNomeCampo}"]`);
            if (campo) {
                campo.value = '';
            }
        });
    }

    document.getElementById('containerGridPrograma').addEventListener('click', function(event) {
        
        if (event.target.type === 'checkbox' || oGridPrograma.getSelection().length >= 0) {
            document.getElementById('btnEditar').disabled = oGridPrograma.getSelection().length === 0;
        }
    });

    document.getElementById('containerGridProjAtiv').addEventListener('click', function(event) {
    
        if (event.target.type === 'checkbox' || oGridProjAtiv.getSelection().length >= 0) {
            document.getElementById('btnEditar').disabled = oGridProjAtiv.getSelection().length === 0;
        }
    });

    document.getElementById('containerGridDotacao').addEventListener('click', function(event) {
    
        if (event.target.type === 'checkbox' || oGridDotacao.getSelection().length >= 0) {
            document.getElementById('btnEditar').disabled = oGridDotacao.getSelection().length === 0;
        }
    });

    init();

</script>