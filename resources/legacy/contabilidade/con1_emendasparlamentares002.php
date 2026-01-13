<?php
require("libs/db_stdlib.php");
require("libs/db_conecta.php");
include("libs/db_sessoes.php");
include("libs/db_usuariosonline.php");
include("dbforms/db_funcoes.php");
include("dbforms/db_classesgenericas.php");
include("classes/db_pcparam_classe.php");
include("classes/db_db_depart_classe.php");
$cldb_depart = new cl_db_depart;

db_postmemory($HTTP_GET_VARS);
db_postmemory($HTTP_POST_VARS);
?>
<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <title>DBSeller Informática Ltda - Página Inicial</title>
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
    db_app::load("classes/dbViewAvaliacoes.classe.js");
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
            width: 1024px;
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
        }

        .contain-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        fieldset {
            padding: 10px;
        }

        .help-tooltip {
            display: inline-block;
            margin-left: 6px;
            width: 16px;
            height: 16px;
            line-height: 16px;
            text-align: center;
            border-radius: 50%;
            background-color: #6cc48a;
            color: #ffffff;
            font-weight: bold;
            font-size: 12px;
            cursor: pointer;
        }

        .tooltip-legenda {
            position: absolute;
            background-color: #e6f4ea;
            color: #1e4620;
            border: 1px solid #b7dfc1;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            max-width: 480px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
            z-index: 9999;
            display: none;
        }

        .requerid-tooltip {
            display: inline-block;
            line-height: 16px;
        }

        .cronograma-box {
            border: 1px solid #cfd8dc;
            border-radius: 6px;
            padding: 12px 16px 16px 16px;
            background-color: #fafafa;
        }

        .cronograma-box legend {
            width: auto;
            padding: 0 8px;
            font-weight: bold;
            font-size: 14px;
        }
    </style>
    </style>
    <link href="libs/renderComponents/src/components/icons/asterisk/asterisk.css" rel='stylesheet' type='text/css'>
    <link href="libs/renderComponents/src/components/icons/exclamation-triangle/exclamation-triangle.css" rel='stylesheet' type='text/css'>
    <link href="libs/renderComponents/src/components/icons/exclamation-circle/exclamation-circle.css" rel='stylesheet' type='text/css'>
</head>

<body class="container">
    <form action="" method="post" name="form1" id="frmEmendasParlamentares">
        <fieldset>
            <legend>Emendas Parlementares</legend>
            <div class="row">
                <div class="col-12 col-sm-2 form-group">
                    <label for="c04_anoemenda">Ano Emenda: 
                        <span class="requerid-tooltip">&nbsp;</span>
                    </label>  
                    <?php
                        db_input(
                            'c04_anoemenda',
                            4, 
                            '',
                            true,
                            'text',
                            1,
                            '',
                            '',
                            '',
                            '',
                            '',
                            'form-control',
                            [
                                'validate-required'          => 'true',
                                'validate-integer'           => 'true',
                                'validate-maxlength'         => '4',
                                'validate-minlength'         => '4',
                                'validate-required-message'  => 'O campo Ano Emenda não foi informado',
                                'validate-integer-message'   => 'O Ano Emenda deve conter apenas números',
                                'validate-maxlength-message' => 'O Ano Emenda deve ter 4 dígitos',
                                'validate-minlength-message' => 'O Ano Emenda deve ter 4 dígitos',
                            ]
                        );
                    ?>
                </div>
                 <div class="col-12 col-sm-7 form-group">
                    <label for="c04_parlamentarproponente">Parlamentar Proponente:
                        <span class="help-tooltip" data-help="c04_parlamentarproponente">?</span>
                    </label>
                    <?php
                    db_textarea(
                        'c04_parlamentarproponente',
                        0,
                        80,
                        '',
                        true,
                        'text',
                        1,
                        '',
                        '',
                        '',
                        '',
                        'form-control',
                        [
                            'validate-required'          => "true",
                            'validate-minlength'         => "1",
                            'validate-required-message'  => "O campo Parlamentar Proponente não foi informado",
                            'validate-minlength-message' => "O campo Parlamentar Proponente deve ter pelo menos 1 caracteres",
                        ]
                    );
                    ?>
                </div>
                <div class="col-12 col-sm-3 form-group">
                    <label for="c04_identificacaoemenda">Identificação da Emenda:
                        <span class="help-tooltip" data-help="c04_identificacaoemenda">?</span>
                    </label>
                    <?php
                    db_textarea(
                        'c04_identificacaoemenda',
                        0,
                        50,
                        '',
                        true,
                        'text',
                        1,
                        '',
                        '',
                        '',
                        '',
                        'form-control',
                        [
                            'validate-required'          => "true",
                            'validate-minlength'         => "1",
                            'validate-required-message'  => "O campo Identificação da Emenda não foi informado",
                            'validate-minlength-message' => "O campo Identificação da Emenda deve ter pelo menos 1 caracteres",
                        ]
                    );
                    ?>
                </div>
                <div class="col-12 col-sm-4 form-group">
                    <label for="c04_esfera">Esfera:
                        <span class="requerid-tooltip">&nbsp;</span>
                    </label>
                    <select
                        name="c04_esfera"
                        id="c04_esfera"
                        class="custom-select"
                        data-validate-required="true"
                        data-validate-required-message="O campo Esfera não foi informado">
                        <option value="">Selecione</option>
                        <option value="federal">Federal</option>
                        <option value="estadual">Estadual</option>
                        <option value="municipal">Municipal</option>
                    </select>
                </div>
                <div class="col-12 col-sm-4 form-group">
                    <label for="c04_tipoemenda">Tipo Emenda:
                        <span class="requerid-tooltip">&nbsp;</span>
                    </label>
                    <select
                        name="c04_tipoemenda"
                        id="c04_tipoemenda"
                        class="custom-select"
                        data-validate-required="true"
                        data-validate-required-message="O campo Tipo Emenda não foi informado">
                        <option value="">Selecione</option>
                        <option value="individual">Individual</option>
                        <option value="bancada">Bancada</option>
                        <option value="comissao">Comissão</option>
                        <option value="relatoria">Relatoria</option>
                    </select>
                </div>
                <div class="col-12 col-sm-4 form-group">
                    <label for="c04_formarepasse">Forma de Repasse:
                        <span class="requerid-tooltip">&nbsp;</span>
                    </label>
                    <select
                        name="c04_formarepasse"
                        id="c04_formarepasse"
                        class="custom-select"
                        data-validate-required="true"
                        data-validate-required-message="O campo Forma de Repasse não foi informado">
                        <option value="transferenciaespeciais">Transferências Especiais</option>
                        <option value="execucaodireta">Execução Direta</option>
                        <option value="convenioparceria">Convenio/Parceria</option>
                        <option value="caixaescolar">Caixa Escolar</option>
                        <option value="resolucao">Resolução (execução Fundo a Fundo)</option>
                        <option value="doacaobens">Doação de Bens</option>
                    </select>
                </div>
                <div id="containFuncaoObjeto" class="col-12 col-sm-4 form-group mb-2" style="">
                    <label for="c04_funcao">Função:</label>
                    <select
                        name="c04_funcao"
                        id="c04_funcao"
                        class="custom-select"
                        data-validate-required="false"
                        data-validate-required-message="O campo Função não foi informado"
                    >
                        <option value="">Selecione</option>
                    </select>
                </div>
                <div id="containSubFuncaoObjeto" class="col-12 col-sm-4 form-group mb-2" style="">
                    <label for="c04_subfuncao">Sub Função:</label>
                    <select
                        name="c04_subfuncao"
                        id="c04_subfuncao"
                        class="custom-select"
                        data-validate-required="false"
                        data-validate-required-message="O campo Sub Função não foi informado"
                    >
                        <option value="">Selecione</option>
                    </select>
                </div>
                <div class="col-12 col-sm-4 form-group">
                    <label for="c04_gruponatdespesa">Grupo de Natureza de Despesa:</label>
                    <select
                        name="c04_gruponatdespesa"
                        id="c04_gruponatdespesa"
                        class="custom-select"
                        data-validate-required="true"
                        data-validate-required-message="O campo Grupo de Natureza de Despesa não foi informado">
                        <option value="">Selecione</option>
                        <option value="1">1 - Pessoal e Encargos Sociais</option>
                        <option value="2">2 - Juros e Encargos da Dívida</option>
                        <option value="3">3 - Outras Despesas Correntes</option>
                        <option value="4">4 - Investimentos</option>
                        <option value="5">5 - Inversões Financeiras</option>
                        <option value="6">6 - Amortização da Dívida</option>
                    </select>
                </div>
                <div class="col-12 col-sm-12 form-group">
                    <label for="c04_objetodespesa">
                        Objeto da Despesa:
                        <span class="help-tooltip" data-help="c04_objetodespesa">?</span>
                    </label>
                    <?php
                    db_textarea(
                        'c04_objetodespesa',
                        0,
                        50,
                        '',
                        true,
                        'text',
                        1,
                        'style="width: 956px; height: 50px;"',
                        '',
                        '',
                        '',
                        'form-control',
                        [
                            'validate-required'          => "true",
                            'validate-minlength'         => "1",
                            'validate-required-message'  => "O campo Objeto da Despesa não foi informado",
                            'validate-minlength-message' => "O campo Objeto da Despesa deve ter pelo menos 1 caracteres",
                        ]
                    );
                    ?>
                </div>
                <div class="col-12 col-sm-3 form-group">
                    <label for="c04_valoralocado">
                        Valor Alocado:
                        <span class="help-tooltip" data-help="c04_valoralocado">?</span>
                    </label>
                    <?php
                    db_input(
                        'c04_valoralocado',
                        20,
                        '20',
                        true,
                        'text',
                        1,
                        '',
                        '',
                        '',
                        '',
                        '',
                        'form-control',
                        [
                            'validate-required'          => "true",
                            'validate-minlength'         => "1",
                            'validate-required-message'  => "O campo Valor Alocado não foi informado",
                            'validate-minlength-message' => "O campo Valor Alocado deve ter pelo menos 1 caracteres",
                        ]
                    );
                    ?>
                </div>
                <div class="col-12 col-sm-3 form-group">
                    <label for="c04_datadisrecurso" class="required-field">Data de Disponibilização do Recurso:
                        <span class="requerid-tooltip">&nbsp;</span>
                    </label>
                    <?= db_input(
                        'c04_datadisrecurso',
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
                        'form-control',
                        [
                            'validate-required'          => "true",
                            'validate-date'              => "true",
                            'validate-required-message'  => "O campo Data de Disponibilização do Recurso não foi informado",
                            'validate-date-message'      => "O campo Data de Disponibilização do Recurso deve conter uma data válida",
                        ]
                    ) ?>
                </div>
                <div class="col-12 col-sm-6 form-group">
                    <label for="c04_contabancaria">
                        <?php db_ancora('Conta Bancária:', "pesquisaConta(true);", 1) ?>
                         <span class="requerid-tooltip">&nbsp;</span>
                    </label>
                    <div class="row">
                        <div class="col-12 col-sm-4 mb-2 pl-0">
                            <?php
                            db_input(
                                'c04_contabancaria',
                                10,
                                '',
                                true,
                                'text',
                                1,
                                " onchange=\"pesquisaConta(false);\" ",
                                '',
                                '',
                                '',
                                '',
                                'form-control',
                                [
                                    'validate-maxlength'                => '10',
                                    'validate-no-special-chars'         => 'true',
                                    'validate-integer'                  => 'true',
                                    'validate-required'                 => "true",
                                    'validate-minlength'                => "1",
                                    'validate-required-message'         => "O campo Conta Bancária não foi informado",
                                    'validate-minlength-message'        => "O código deve ter pelo menos 1 caracteres",
                                    'validate-maxlength-message'        => 'A Conta Bancária deve ter no máximo 10 caracteres',
                                    'validate-no-special-chars-message' => 'A Conta Bancária não deve conter aspas simples, ponto e vírgula ou porcentagem',
                                    'validate-integer-message'          => 'O campo Conta Bancária deve conter apenas numeros',
                                ]
                            );
                            ?>
                        </div>
                        <div class="col-12 col-sm-8 mb-2 pl-0">
                            <?php
                            db_input(
                                'c04_nomeconta',
                                45,
                                '',
                                true,
                                'text',
                                3,
                                '',
                                '',
                                '',
                                '',
                                '',
                                'form-control',
                                [
                                    'validate-required'          => "true",
                                    'validate-minlength'         => "1",
                                    'validate-required-message'  => "O campo Conta Bancária não foi informado",
                                    'validate-minlength-message' => "O nome da Conta Bancária deve ter pelo menos 1 caracteres",
                                ]
                            );
                            ?>
                        </div>
                    </div>
                </div> 
                <div class="col-12 col-sm-12 form-group">
                    <fieldset class="cronograma-box">
                        <legend for="c04_cronograma_inicio">
                            Cronograma de Execução
                            <span class="help-tooltip" data-help="c04_cronograma_inicio">?</span>
                        </legend>

                        <div class="row">
                            <div class="col-12 col-sm-4">
                                <label for="c04_cronograma_inicio">Data Início</label>
                               <?= db_input(
                                    'c04_cronograma_inicio',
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
                                    'form-control',
                                    [
                                        'validate-required'          => "true",
                                        'validate-date'              => "true",
                                        'validate-required-message'  => "O campo Data Início do Cronograma de Execução não foi informado",
                                        'validate-date-message'      => "O campo Data Início do Cronograma de Execução deve conter uma data válida",
                                    ]
                                ) ?>
                            </div>

                            <div class="col-12 col-sm-4">
                                <label for="c04_cronograma_fim">Data Término</label>
                                <?= db_input(
                                    'c04_cronograma_fim',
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
                                    'form-control',
                                    [
                                        'validate-required'          => "true",
                                        'validate-date'              => "true",
                                        'validate-required-message'  => "O campo Data Data Término do Cronograma de Execução não foi informado",
                                        'validate-date-message'      => "O campo Data Data Término do Cronograma de Execução deve conter uma data válida",
                                    ]
                                ) ?>
                            </div>

                            <div class="col-12 col-sm-4">
                                <label for="c04_cronograma_meses">Período (meses)</label>
                                <input
                                    type="text"
                                    id="c04_cronograma_meses"
                                    name="c04_cronograma_meses"
                                    class="form-control"
                                    readonly
                                    placeholder="0 meses"
                                />
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-12 col-sm-6 form-group">
                    <label for="c04_orgaoentidadeexecutora">
                        Órgão/Entidade Executora:
                        <span class="help-tooltip" data-help="c04_orgaoentidadeexecutora">?</span>
                    </label>
                    <?php
                    db_textarea(
                        'c04_orgaoentidadeexecutora',
                        0,
                        50,
                        '',
                        true,
                        'text',
                        1,
                        '',
                        '',
                        '',
                        '',
                        'form-control',
                        [
                            'validate-required'          => "true",
                            'validate-minlength'         => "1",
                            'validate-required-message'  => "O campo Órgão/Entidade Executora não foi informado",
                            'validate-minlength-message' => "O campo Órgão/Entidade Executora deve ter pelo menos 1 caracteres",
                        ]
                    );
                    ?>
                </div>
                <div class="col-12 col-sm-6 form-group">
                    <label for="c04_localidadebeneficiada">
                        Localidade Beneficiada:
                        <span class="help-tooltip" data-help="c04_localidadebeneficiada">?</span>
                    </label>
                    <?php
                    db_textarea(
                        'c04_localidadebeneficiada',
                        0,
                        50,
                        '',
                        true,
                        'text',
                        1,
                        '',
                        '',
                        '',
                        '',
                        'form-control',
                        [
                            'validate-required'          => "true",
                            'validate-minlength'         => "1",
                            'validate-required-message'  => "O campo Localidade Beneficiada não foi informado",
                            'validate-minlength-message' => "O campo Localidade Beneficiada deve ter pelo menos 1 caracteres",
                        ]
                    );
                    ?>
                </div>
                <div class="col-12 col-sm-12 form-group">
                    <label for="c04_recebedor">
                        <?php db_ancora('Recebedor:', "pesquisaCgm(true, 'c04_recebedor', 'c04_nome');", 1) ?>
                        <span class="help-tooltip" data-help="c04_recebedor">?</span>
                    </label>
                    <div class="row">
                        <div class="col-12 col-sm-3 mb-2 pl-0">
                            <?php
                            db_input(
                                'c04_recebedor',
                                10,
                                '',
                                true,
                                'text',
                                1,
                                " onchange=\"pesquisaCgm(false, 'c04_recebedor', 'c04_nome');\" ",
                                '',
                                '',
                                '',
                                '',
                                'form-control',
                                [
                                    'validate-maxlength'                => '10',
                                    'validate-no-special-chars'         => 'true',
                                    'validate-integer'                  => 'true',
                                    'validate-required'                 => "true",
                                    'validate-minlength'                => "1",
                                    'validate-required-message'         => "O campo Recebedor não foi informado",
                                    'validate-minlength-message'        => "O código deve ter pelo menos 1 caracteres",
                                    'validate-maxlength-message'        => 'O Recebedor deve ter no máximo 10 caracteres',
                                    'validate-no-special-chars-message' => 'O Recebedor não deve conter aspas simples, ponto e vírgula ou porcentagem',
                                    'validate-integer-message'          => 'O campo Recebedor deve conter apenas numeros',
                                ]
                            );
                            ?>
                        </div>
                        <div class="col-12 col-sm-9 mb-2 pr-0">
                            <?php
                            db_input(
                                'c04_nome',
                                45,
                                '',
                                true,
                                'text',
                                3,
                                '',
                                '',
                                '',
                                '',
                                '',
                                'form-control',
                                [
                                    'validate-required'          => "true",
                                    'validate-minlength'         => "1",
                                    'validate-required-message'  => "O campo Responsável pela abertura do processo licitatório não foi informado",
                                    'validate-minlength-message' => "O nome do Responsável pela abertura do processo licitatório deve ter pelo menos 1 caracteres",
                                ]
                            );
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 form-group">
                    <label for="c04_gestorresponsavel">
                        <?php db_ancora('Gestor Responsável:', "pesquisaCgm(true, 'c04_gestorresponsavel', 'c04_nomegestor');", 1) ?>
                        <span class="help-tooltip" data-help="c04_gestorresponsavel">?</span>
                    </label>
                    <div class="row">
                        <div class="col-12 col-sm-3 mb-2 pl-0">
                            <?php
                            db_input(
                                'c04_gestorresponsavel',
                                10,
                                '',
                                true,
                                'text',
                                1,
                                " onchange=\"pesquisaCgm(false, 'c04_gestorresponsavel', 'c04_nomegestor');\" ",
                                '',
                                '',
                                '',
                                '',
                                'form-control',
                                [
                                    'validate-maxlength'                => '10',
                                    'validate-no-special-chars'         => 'true',
                                    'validate-integer'                  => 'true',
                                    'validate-required'                 => "true",
                                    'validate-minlength'                => "1",
                                    'validate-required-message'         => "O campo Gestor Responsável não foi informado",
                                    'validate-minlength-message'        => "O código deve ter pelo menos 1 caracteres",
                                    'validate-maxlength-message'        => 'O Gestor Responsável deve ter no máximo 10 caracteres',
                                    'validate-no-special-chars-message' => 'O Gestor Responsável não deve conter aspas simples, ponto e vírgula ou porcentagem',
                                    'validate-integer-message'          => 'O campo Gestor Responsável deve conter apenas numeros',
                                ]
                            );
                            ?>
                        </div>
                        <div class="col-12 col-sm-9 mb-2 pr-0">
                            <?php
                            db_input(
                                'c04_nomegestor',
                                45,
                                '',
                                true,
                                'text',
                                3,
                                '',
                                '',
                                '',
                                '',
                                '',
                                'form-control',
                                [
                                    'validate-required'          => "true",
                                    'validate-minlength'         => "1",
                                    'validate-required-message'  => "O campo Gestor Responsável não foi informado",
                                    'validate-minlength-message' => "O nome do Gestor Responsável deve ter pelo menos 1 caracteres",
                                ]
                            );
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-2 form-group">
                    <label for="c04_anuenciaprevsus">Anuência Prévia do SUS:
                         <span class="requerid-tooltip">&nbsp;</span>
                    </label>
                    <select
                        name="c04_anuenciaprevsus"
                        id="c04_anuenciaprevsus"
                        class="custom-select"
                        data-validate-required="true"
                        data-validate-required-message="O campo Anuência Prévia do SUS não foi informado">
                        <option value="">Selecione</option>
                        <option value="sim">Sim</option>
                        <option value="nao">Não</option>
                        <option value="naoseaplica">Não se Aplica</option>
                    </select>
                </div>
                <div class="col-12 col-sm-2 form-group">
                    <label for="c04_calamidadepublica">Calamidade Pública:
                        <span class="help-tooltip" data-help="c04_calamidadepublica">?</span>
                    </label>
                    <select
                        name="c04_calamidadepublica"
                        id="c04_calamidadepublica"
                        class="custom-select"
                        data-validate-required="true"
                        data-validate-required-message="O campo Calamidade Pública não foi informado">
                        <option value="">Selecione</option>
                        <option value="sim">Sim</option>
                        <option value="nao">Não</option>
                    </select>
                </div>
                <div class="col-12 col-sm-8 form-group">
                    <label for="c04_convenio">
                        <?php db_ancora('Convênio:', "pesquisaConvenio(true);", 1) ?>
                         <span class="requerid-tooltip">&nbsp;</span>
                    </label>
                    <div class="row">
                        <div class="col-12 col-sm-3 mb-2 pl-0">
                            <?php
                            db_input(
                                'c04_convenio',
                                10,
                                '',
                                true,
                                'text',
                                1,
                                " onchange=\"pesquisaConvenio(false);\" ",
                                '',
                                '',
                                '',
                                '',
                                'form-control'
                            );
                            ?>
                        </div>
                        <div class="col-12 col-sm-9 mb-2 pr-0">
                            <?php
                            db_input(
                                'c04_nomeconvenio',
                                45,
                                '',
                                true,
                                'text',
                                3,
                                '',
                                '',
                                '',
                                '',
                                '',
                                'form-control'
                            );
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 form-group">
                    <label for="c04_planotrabalho">
                        <b>Plano de Trabalho:</b>
                    </label>
                    <input
                        type="file"
                        name="c04_planotrabalho"
                        id="c04_planotrabalho"
                        class="form-control"
                        style="margin-top: 6px;"
                        accept=".pdf,.doc,.docx,.xls,.xlsx"
                    />
                </div>
                <div class="col-12 col-sm-12 form-group">
                    <label for="c04_relatoriogestaorecursos">
                        <b>Relatório de Gestão dos Recursos:</b>
                    </label>
                    <input
                        type="file"
                        name="c04_relatoriogestaorecursos"
                        id="c04_relatoriogestaorecursos"
                        class="form-control"
                        style="margin-top: 6px;"
                        accept=".pdf,.doc,.docx,.xls,.xlsx"
                    />
                </div>
        </fieldset>
        </div>
        <div class="row">
            <div class="col-12 text-center mt-4 mb-2">
                <?php if (!empty($c04_codigo)): ?>
                    <button type="submit" class="btn btn-success" id="btnAtualizarEmendasParlamentares">Alterar</button>
                <?php else: ?>
                    <button type="submit" class="btn btn-success" id="btnSalvarEmendasParlamentares">Incluir</button>
                <?php endif; ?>
                <button class="btn btn-danger" type="button" id="btnCancelarEmendasParlamentares">Cancelar</button>
            </div>
        </div>
    </form>
</body>

</html>
<script>
    document.getElementById('c04_anoemenda')?.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').substring(0, 4);
    });

    //Validadando o c04_formarepasse baseado no c04_tipoemenda
    document.addEventListener('DOMContentLoaded', function() {
        const tipoEsfera = document.getElementById('c04_tipoemenda');
        const transfEsp = document.getElementById('c04_formarepasse');

        if (!tipoEsfera || !transfEsp) return;

        function atualizarformarepasse() {
            const valorTipo = tipoEsfera.value;

            if (valorTipo === 'individual') {
                transfEsp.value = '';
            } else if (valorTipo !== '') {
                transfEsp.value = 'nao';
            } else {
                transfEsp.value = '';
            }
        }

        tipoEsfera.addEventListener('change', atualizarformarepasse);
        atualizarformarepasse();
    });

    //Legendas dos campos de emendas parlamentares
    document.addEventListener('DOMContentLoaded', function() {
        const legendas = {
            c04_calamidadepublica: ' Identifique se a emenda foi transferida em decorrência ' +
                'de situações de calamidade pública e de emergência.',

            c04_parlamentarproponente: 'Informe o nome completo do Deputado Estadual ou Vereador, ' +
                'comissão, bancada ou outro autor da emenda, com indicação de partido e unidade parlamentar.',

            c04_identificacaoemenda: 'Informe o número de referência ou código único da emenda no orçamento, ' +
                'vinculado ao respectivo ato normativo (Lei Orçamentária Anual ou crédito adicional) que a aprovou.',

            c04_objetodespesa: 'Informe a descrição detalhada do propósito do gasto aprovado na emenda, ' +
                'incluindo a ação governamental, projeto ou atividade a ser executado e sua finalidade específica.',

            c04_valoralocado: 'Informe o montante de recursos previsto na emenda parlamentar.',

            c04_cronograma_inicio: 'Prazo previsto para a implementação do objeto da emenda, com datas estimadas ' +
                'de início e término, incluindo fases ou etapas intermediárias quando pactuadas em instrumentos como convênios ou planos de trabalho.',
 
            c04_orgaoentidadeexecutora: 'Informe o órgão ou entidade pública responsável pela execução da despesa ou, ' +
                'se for o caso, o beneficiário final dos recursos.',

            c04_gestorresponsavel: 'Nome completo do gestor responsável pela execução dos recursos',

            c04_localidadebeneficiada: 'Informe o Município ou entidade onde os recursos da emenda serão aplicados ' +
                'ou que será beneficiado pelo projeto ou ação financiado.',

            c04_recebedor: 'Administração Pública, entidade sem fins lucrativos ou do terceiro setor, ' +
                'consórcio público, pessoa jurídica de direito privado e outros.',

            };

        const tooltip = document.createElement('div');
        tooltip.className = 'tooltip-legenda';
        document.body.appendChild(tooltip);

        function mostrarTooltip(campoId) {
            const campo = document.getElementById(campoId);
            if (!campo) return;

            const rect = campo.getBoundingClientRect();

            tooltip.innerText = legendas[campoId];
            tooltip.style.display = 'block';
            tooltip.style.top =
                (rect.top + window.scrollY - tooltip.offsetHeight - 8) + 'px';
            tooltip.style.left =
                (rect.left + window.scrollX) + 'px';
        }

        function esconderTooltip() {
            tooltip.style.display = 'none';
        }

        // Object.keys(legendas).forEach(function(campoId) {
        //     const campo = document.getElementById(campoId);
        //     if (!campo) return;

        //     campo.addEventListener('mouseenter', () => mostrarTooltip(campoId));
        //     campo.addEventListener('mouseleave', esconderTooltip);
        // })


        document.querySelectorAll('.help-tooltip').forEach(function(btn) {
            const campoId = btn.getAttribute('data-help');

            btn.addEventListener('mouseenter', () => mostrarTooltip(campoId));
            btn.addEventListener('mouseleave', esconderTooltip);
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                mostrarTooltip(campoId);
            });
        });

        document.addEventListener('click', function(e) {
            if (!e.target.classList.contains('help-tooltip')) {
                esconderTooltip();
            }
        });

    });

    //validação cronograma de execução
    document.addEventListener('DOMContentLoaded', function () {

        const inicio = document.getElementById('c04_cronograma_inicio');
        const fim    = document.getElementById('c04_cronograma_fim');
        const meses  = document.getElementById('c04_cronograma_meses');

        function parseDateLocal(value) {
            const [ano, mes, dia] = value.split('-').map(Number);
            return new Date(ano, mes - 1, dia); // ?? SEM UTC
        }

        function calcularMeses() {

            if (!inicio.value || !fim.value) {
                meses.value = '';
                return;
            }

            const dataInicio = parseDateLocal(inicio.value);
            const dataFim    = parseDateLocal(fim.value);

            if (dataFim < dataInicio) {
                meses.value = '';
                fim.value = '';
                Swal.fire({
                    icon: 'warning',
                    title: 'Atenção!',
                    text: 'Data Início deve ser menor que Data Término.',
                });
                return;
            }

            // Normaliza para o primeiro dia do mês
            const inicioMes = new Date(
                dataInicio.getFullYear(),
                dataInicio.getMonth(),
                1
            );

            const fimMes = new Date(
                dataFim.getFullYear(),
                dataFim.getMonth(),
                1
            );

            const totalMeses =
                (fimMes.getFullYear() - inicioMes.getFullYear()) * 12 +
                (fimMes.getMonth() - inicioMes.getMonth()) +
                1;

            meses.value = totalMeses + ' meses';
        }

        inicio.addEventListener('change', calcularMeses);
        fim.addEventListener('change', calcularMeses);
    });




    //mascara no valor alocado
    document.addEventListener('DOMContentLoaded', function () {

        const campoValor = document.getElementById('c04_valoralocado');
        if (!campoValor) return;

        campoValor.addEventListener('input', function () {

            let valor = this.value;

            // Remove tudo que não for número
            valor = valor.replace(/\D/g, '');

            // Se vazio, deixa vazio (permite apagar tudo)
            if (valor === '') {
                this.value = '';
                return;
            }

            // Converte para centavos
            const numero = parseInt(valor, 10);

            // Formata para real
            const formatado = (numero / 100)
                .toLocaleString('pt-BR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

            this.value = formatado;
        });

    });

    const btnSalvar = document.getElementById('btnSalvarEmendasParlamentares');
    const btnAtualizar = document.getElementById('btnAtualizarEmendasParlamentares');
    const btnCancelar = document.getElementById('btnCancelarEmendasParlamentares');
    const url = 'con1_emendasparlamentares.RPC.php';
    const validator = initializeValidation('#frmEmendasParlamentares');

        function pesquisaCgm(mostra, num, nome) {
        numCampo = num;
        nomeCampo = nome;
        if (mostra == true) {
            let sUrl = 'func_cgm_view.php?funcao_js=parent.carregaCgmAncora|z01_numcgm|z01_nome';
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

            numcgm = document.getElementById(numCampo).value;
            if (numcgm != '') {

                js_OpenJanelaIframe(
                    '',
                    'db_iframe_cgm',
                    'func_cgm_view.php?pesquisa_chave=' + numcgm + '&funcao_js=parent.carregaCgm',
                    'Pesquisa', false
                );

            } else {
                document.getElementById(numCampo).value = "";
                document.getElementById(nomeCampo).value = "";
            }
        }
    }

    function carregaCgmAncora(cod, desc) {

        document.getElementById(numCampo).value = cod;
        document.getElementById(nomeCampo).value = desc;
        validateChangeInteger(numCampo)
        db_iframe_cgm.hide();
    }

    function carregaCgm(erro, chave) {
        document.getElementById(nomeCampo).value = chave;

        if (erro == true) {
            document.getElementById(numCampo).value = "";
            document.getElementById(nomeCampo).value = "";
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Recebedor não encontrado!',
            });
        }
    }

    function pesquisaConta(lMostra) {

        var sFuncao = 'funcao_js=parent.carregaContaAncora|k13_reduz|k13_descr|c61_codigo|db83_conta|db83_codigoopcredito|db83_tipoconta';
        var sPesquisa = 'func_saltesrecurso.php?recurso=0&' + sFuncao + '&data_limite=<?= date("Y-m-d", db_getsession("DB_datausu")) ?>'

        if (!lMostra) {
            if ($F('c04_contabancaria') == '') {
                $('c04_nomeconta').value = '';
            } else {
                sFuncao = 'funcao_js=parent.carregaConta';
                sPesquisa = 'func_saltesrecurso.php?pesquisa_chave=' + $('c04_contabancaria').value + '&' + sFuncao + '&data_limite=<?= date("Y-m-d", db_getsession("DB_datausu")) ?>'
            }
        }

        js_OpenJanelaIframe('', 'db_iframe_saltes', sPesquisa + '&data_limite=<?= date("Y-m-d", db_getsession("DB_datausu")) ?>', 'Pesquisa', lMostra);
    }

    function carregaContaAncora(iReduzConta, sDescricao, iCodigoRecurso, idb_conta, idb83_codigoopcredito, db83_tipoconta) {
        $('c04_contabancaria').value = iReduzConta;
        $('c04_nomeconta').value = sDescricao;
        db_iframe_saltes.hide();
    }

    function carregaConta(iCodigoConta, sDescricao, iCodigoRecurso, idb83_codigoopcredito, db83_tipoconta, lErro) {

        $('c04_nomeconta').value = sDescricao;
        if (lErro) {
            $('c04_contabancaria').value = '';
            $('c04_nomeconta').value = '';
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Conta Bancária não encontrada!',
            });
            return false;
        }
        
    }

    function pesquisaConvenio(lMostra) {

        var sFuncao = 'funcao_js=parent.carregaConvenioAncora|c206_sequencial|c206_objetoconvenio';
        var sPesquisa = 'func_convconvenios.php?' + sFuncao;

        if (!lMostra) {
            if ($F('c04_convenio') == '') {
                $('c04_nomeconvenio').value = '';
            } else {
                sFuncao = 'funcao_js=parent.carregaConvenio';
                sPesquisa = 'func_convconvenios.php?pesquisa_chave=' + $('c04_convenio').value + '&' + sFuncao + '&data_limite=<?= date("Y-m-d", db_getsession("DB_datausu")) ?>'
            }
        }

        js_OpenJanelaIframe('', 'db_iframe_convenio', sPesquisa, 'Pesquisa', lMostra);
    }

    function carregaConvenioAncora(iCodigoConvenio, sDescricao) {
        $('c04_convenio').value = iCodigoConvenio;
        $('c04_nomeconvenio').value = sDescricao;
        db_iframe_convenio.hide();
    }

    function carregaConvenio(sDescricao,lErro) {

        $('c04_nomeconvenio').value = sDescricao;
        if (lErro) {
            $('c04_convenio').value = '';
            $('c04_nomeconvenio').value = '';
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Convênio não encontrado!',
            });
            return false;
        }
        
    }

    function getFuncaoObjeto(c04_funcao = null, triggerChange = false) {

        const selectFuncaoObjeto = document.getElementById('c04_funcao');
        if (!selectFuncaoObjeto) {
            console.error('Select c04_funcao não encontrado');
            return;
        }

        let oParam = { exec: 'listagemFuncaoObjeto' };

        new Ajax.Request(url, {
            method: 'post',
            asynchronous: true,
            parameters: 'json=' + encodeURIComponent(JSON.stringify(oParam)),
            onComplete: function (oAjax) {

                const oRetorno = JSON.parse(oAjax.responseText);

                if (oRetorno.status !== 200 || !Array.isArray(oRetorno.data)) {
                    console.error('Retorno inválido:', oRetorno);
                    return;
                }

                selectFuncaoObjeto.innerHTML = '';

                const optDefault = document.createElement('option');
                optDefault.value = '';
                optDefault.text = 'Selecione';
                selectFuncaoObjeto.appendChild(optDefault);

                oRetorno.data.forEach(item => {

                    const option = document.createElement('option');
                    option.value = item.o52_funcao;
                    option.text  = item.o52_funcao + ' - ' + item.o52_descr;

                    if (
                        c04_funcao !== null &&
                        Number(c04_funcao) === Number(item.o52_funcao)
                    ) {
                        option.selected = true;
                    }

                    selectFuncaoObjeto.appendChild(option);
                });

                if (triggerChange) {
                    selectFuncaoObjeto.dispatchEvent(new Event('change'));
                }

                estadosProxy.funcao_objeto = true;
            }
        });
    }

    function getSubFuncaoObjeto(c04_subfuncao = null, triggerChange = false) {

        const selectSubFuncaoObjeto = document.getElementById('c04_subfuncao');
        if (!selectSubFuncaoObjeto) {
            console.error('Select c04_subfuncao não encontrado');
            return;
        }

        let oParam = { exec: 'listagemSubFuncaoObjeto' };

        new Ajax.Request(url, {
            method: 'post',
            asynchronous: true,
            parameters: 'json=' + encodeURIComponent(JSON.stringify(oParam)),
            onComplete: function (oAjax) {

                const oRetorno = JSON.parse(oAjax.responseText);

                if (oRetorno.status !== 200 || !Array.isArray(oRetorno.data)) {
                    console.error('Retorno inválido:', oRetorno);
                    return;
                }

                selectSubFuncaoObjeto.innerHTML = '';

                const optDefault = document.createElement('option');
                optDefault.value = '';
                optDefault.text = 'Selecione';
                selectSubFuncaoObjeto.appendChild(optDefault);

                oRetorno.data.forEach(item => {

                    const option = document.createElement('option');
                    option.value = item.o53_subfuncao;
                    option.text  = item.o53_subfuncao + ' - ' + item.o53_descr;

                    if (
                        c04_subfuncao !== null &&
                        Number(c04_subfuncao) === Number(item.o53_subfuncao)
                    ) {
                        option.selected = true;
                    }

                    selectSubFuncaoObjeto.appendChild(option);
                });

                if (triggerChange) {
                    selectSubFuncaoObjeto.dispatchEvent(new Event('change'));
                }

                estadosProxy.subfuncao_objeto = true;
            }
        });
    }

    function validateChangeInteger(id, integer = true) {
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

    function validateChange(id, value = true) {
        const inputElement = document.getElementById(id);

        if (!inputElement) return false;

        const validator = initializeValidationInput(inputElement);

        const isValid = validator.validate();
        if (!isValid) {
            return false;
        }

        return true;
    }

    if (btnSalvar != null) {
        btnSalvar.addEventListener('click', function(e) {
            e.preventDefault();
            const formData = serializarFormulario(document.getElementById('frmEmendasParlamentares'));
            const isValid = validator.validate();
            if (!isValid) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Atenção!',
                    text: 'Preencha todos os campos corretamente.',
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

            let obj = JSON.parse(formData);
            obj.exec = 'salvarEmenda';

            let oAjax = new Ajax.Request(
                url, {
                    method: 'post',
                    parameters: 'json=' + JSON.stringify(obj),
                    onComplete: (oAjax) => {
                        let oRetorno = JSON.parse(oAjax.responseText);
                        if (oRetorno.status == 200) {

                            Swal.fire({
                                icon: 'success',
                                title: 'Sucesso!',
                                text: 'Emenda Parlamentar salva com sucesso!',
                                confirmButtonText: 'OK'
                            }).then(() => {

                                const currentUrl = new URL(window.location.href);
                                currentUrl.searchParams.set(
                                    'c04_codigo',
                                    oRetorno.data.c04_codigo // atenção ao nome correto
                                );

                                window.location.href = currentUrl.toString(); // recarrega com parâmetro
                            });

                            return false;
                        }

                        if (oRetorno.status == 400) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Atenção!',
                                html: oRetorno.message,
                            });
                            return false;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Erro!',
                            html: oRetorno.message,
                        });
                    }
                }
            );

        });
    }

    if (btnAtualizar != null) {
        btnAtualizar.addEventListener('click', function(e) {
            e.preventDefault();
            const formData = serializarFormulario(document.getElementById('frmEmendasParlamentares'));
            const isValid = validator.validate();
            if (!isValid) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Atenção!',
                    text: 'Preencha todos os campos corretamente.',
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
            new Ajax.Request(
                url, {
                    method: 'post',
                    parameters: 'json=' + formData,
                    onComplete: (oAjax) => {
                        let oRetorno = JSON.parse(oAjax.responseText);

                        if (oRetorno.status == 200) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Sucesso!',
                                text: 'Emenda Parlamentar salva com sucesso!',
                            });

                            let currentUrl = new URL(window.location.href);
                            parent.loadingLicitacoes();
                            currentUrl.searchParams.set('c04_codigo', oRetorno.data.licitacao.c04_codigo);
                            window.location.href = currentUrl.toString();
                            return false;
                        }

                        if (oRetorno.status == 400) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Atenção!',
                                html: oRetorno.message,
                            });
                            return false;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Erro!',
                            html: oRetorno.message,
                        });
                    }
                }
            );
        });
    }

    if (btnCancelar != null) {
        btnCancelar.addEventListener('click', function(e) {
            e.preventDefault();
            parent.closeLicitacao(false);
            return false;
        });
    }

    function init() {
        getFuncaoObjeto();
        getSubFuncaoObjeto();
    }

    function loadEdit() {
        let oParam = {};
        oParam.exec = 'getLicitacaoByCodigo';
        oParam.c04_codigo = c04_codigo;
        new Ajax.Request(
            url, {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParam),
                onComplete: async function(oAjax) {
                    let oRetorno = JSON.parse(oAjax.responseText);
                    let licitacao = oRetorno.data.licitacao;

                 

                    document.getElementById('c04_codigo').value = licitacao.c04_codigo;
                    document.getElementById('l20_codepartamento').value = licitacao.l20_codepartamento;
                    document.getElementById('l20_descricaodep').value = licitacao.l20_descricaodep;
                    document.getElementById('respAutocodigo').value = licitacao.respAutocodigo;
                    document.getElementById('respAutonome').value = licitacao.respAutonome;
                    document.getElementById('respEditalcodigo').value = licitacao.respEditalcodigo;
                    document.getElementById('respEditalnome').value = licitacao.respEditalnome;
                    document.getElementById('l20_leidalicitacao').value = licitacao.l20_leidalicitacao;

                    document.getElementById('l20_edital').value = licitacao.l20_edital;
                    document.getElementById('l20_numero').value = licitacao.l20_numero;
                    document.getElementById('l20_nroedital').value = licitacao.l20_nroedital;

                

                    document.getElementById('l20_execucaoentrega').value = licitacao.l20_execucaoentrega;
                    document.getElementById('l20_diames').value = licitacao.l20_diames;
                    document.getElementById('l20_numeroconvidado').value = licitacao.l20_numeroconvidado;

                    document.getElementById('respObrascodigo').value = licitacao.respObrascodigo;
                    document.getElementById('respObrasnome').value = licitacao.respObrasnome;

                    document.getElementById('l20_equipepregao').value = licitacao.l45_sequencial;
                    document.getElementById('l20_codepartamentodesc').value = licitacao.l45_tipo;

                    document.getElementById('respConducodigo').value = licitacao.respConducaocodigo;
                    document.getElementById('respConducodigonome').value = licitacao.respConducaonome;

           

                    document.getElementById('lprocsis').value = (licitacao.l34_protprocessodescr != null) ? 's' : 'n';

                    document.getElementById('l20_procadmin').value = licitacao.l20_procadmin;

                    document.getElementById('l34_protprocesso').value = licitacao.p58_numero;
                    document.getElementById('l34_protprocessodescr').value = licitacao.l34_protprocessodescr;

                    document.getElementById('l20_datacria').value = licitacao.l20_datacria;
                    document.getElementById('l20_horacria').value = licitacao.l20_horacria;
                    document.getElementById('l20_dataaberproposta').value = licitacao.l20_dataaberproposta;
                    document.getElementById('l20_horaaberturaprop').value = licitacao.l20_horaaberturaprop;
                    document.getElementById('l20_dataencproposta').value = licitacao.l20_dataencproposta;
                    document.getElementById('l20_horaencerramentoprop').value = licitacao.l20_horaencerramentoprop;
                    document.getElementById('l20_dataaber').value = licitacao.l20_dataaber;
                    document.getElementById('l20_horaaber').value = licitacao.l20_horaaber;



                   
               
                    document.getElementById('l20_mododisputa').value = licitacao.l20_mododisputa;
                    document.getElementById('l20_inversaofases').value = licitacao.l20_inversaofases;
                    document.getElementById('l20_descrcriterio').value = licitacao.l20_descrcriterio;

                    document.getElementById('l20_receita').value = licitacao.l20_receita ? 't' : 'f';



                  



                    estadosProxy.licitacao = true
                }
            }
        )
    }

    async function getParam() {
         init();
        // Swal.fire({
        //     title: 'Aguarde...',
        //     text: 'Estamos processando sua solicitaçãoss.',
        //     allowOutsideClick: false,
        //     didOpen: () => {
        //         Swal.showLoading();
        //     }
        // });

        let oParam = {};
        oParam.exec = 'listagemLiclicitaParam';
        await new Ajax.Request(
            'lic_dispensasinexigibilidades.RPC.php', {
                method: 'post',
                asynchronous: true,
                parameters: 'json=' + JSON.stringify(oParam),
                onComplete: function(oAjax) {
                    let oRetorno = JSON.parse(oAjax.responseText);
                    oParamNumManual = oRetorno.data;

                    if (oParamNumManual.l12_numeracaomanual) {
                        inputProcessoLicitatorio.readOnly = false;
                        inputProcessoLicitatorio.style.backgroundColor = '';

                        inputNumerocao.readOnly = false;
                        inputNumerocao.style.backgroundColor = '';

                        inputEdital.readOnly = false;
                        inputEdital.style.backgroundColor = '';
                    }

                    if (c04_codigo != null && c04_codigo != '') {
                        loadEdit();
                    } else {
                        init();
                    }
                }
            }
        );
    }

    getParam();

    window.pesquisaCgm = pesquisaCgm;
    window.pesquisaConta = pesquisaConta;
    window.pesquisaConvenio = pesquisaConvenio;
    window.carregaCgmAncora = carregaCgmAncora;
    window.carregaCgm = carregaCgm;
    window.carregaContaAncora = carregaContaAncora;
    window.carregaConta = carregaConta;
    window.carregaConvenioAncora = carregaConvenioAncora;
    window.carregaConvenio = carregaConvenio;
    window.validateChangeInteger = validateChangeInteger;
    window.validateChange = validateChange;
    window.getFuncaoObjeto = getFuncaoObjeto;
    window.getSubFuncaoObjeto = getSubFuncaoObjeto;
</script>