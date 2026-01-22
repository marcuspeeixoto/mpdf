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

        .anexo-acoes {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 6px;
        }

        .btn-ver-anexo {
            padding: 5px 12px;
            font-size: 13px;
            border-radius: 6px;
            border: none;
            background-color: #316648;
            color: #fff;
            cursor: pointer;
        }

        .btn-ver-anexo:hover {
            background-color: #25523a;
        }

        .btn-remover-anexo {
            background: transparent;
            border: none;
            font-size: 18px;
            font-weight: bold;
            color: #c62828;
            cursor: pointer;
        }

        .btn-remover-anexo:hover {
            color: #8e0000;
        }
    </style>
    <link href="libs/renderComponents/src/components/icons/asterisk/asterisk.css" rel='stylesheet' type='text/css'>
    <link href="libs/renderComponents/src/components/icons/exclamation-triangle/exclamation-triangle.css" rel='stylesheet' type='text/css'>
    <link href="libs/renderComponents/src/components/icons/exclamation-circle/exclamation-circle.css" rel='stylesheet' type='text/css'>
</head>

<body class="container">
    <form action="" method="post" name="form1" id="frmEmendasParlamentares" enctype="multipart/form-data">
        <input type="hidden" name="exec" value="<?= !empty($c04_codigo) ? 'updateEmendas' : 'inserirEmendas' ?>">
        <fieldset>
            <legend>Emendas Parlamentares</legend>
            <div class="row">
                <div class="col-12 col-sm-1 form-group">
                    <label for="c04_codigo">Código:
                        <span class="requerid-tooltip">&nbsp;</span>
                    </label>
                    <?php
                    db_input(
                        'c04_codigo',
                        4,
                        '',
                        true,
                        'text',
                        3,
                        'readonly tabindex="-1"',
                        '',
                        '',
                        '',
                        '',
                        'form-control',

                    );
                    ?>
                </div>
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
                <div class="col-12 col-sm-5 form-group">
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
                <div class="col-12 col-sm-4 form-group">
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
                        data-validate-required="true"
                        data-validate-required-message="O campo Função não foi informado">
                        <option value="">Selecione</option>
                    </select>
                </div>
                <div id="containSubFuncaoObjeto" class="col-12 col-sm-4 form-group mb-2" style="">
                    <label for="c04_subfuncao">Sub Função:</label>
                    <select
                        name="c04_subfuncao"
                        id="c04_subfuncao"
                        class="custom-select"
                        data-validate-required="true"
                        data-validate-required-message="O campo Sub Função não foi informado">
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
                        Valor Previsto:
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
                <div class="col-12 col-sm-9 form-group" id="box-contabancaria">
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
                                50,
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
                        <legend>
                            Recebimentos/Repasses
                        </legend>
                        <div id="lista-recebimentos"></div>
                    <button
                        type="button"
                        class="btn btn-sm btn-primary mt-2"
                        id="btnAdicionarRecebimento">
                        + Adicionar recebimento
                    </button>
                    </fieldset>
                </div>

                <!-- TEMPLATE -->
                <template id="tpl-recebimento">
                    <div class="row recebimento-item mt-2">
                        <div class="col-12 col-sm-5">
                            <label class="required-field">Valor Recebido/Repassado:
                                <span class="requerid-tooltip">&nbsp;</span>
                            </label>
                            <input
                                type="text"
                                name="recebimentos[valor][]"
                                class="form-control valor-recebido"
                                placeholder="0,00"
                                required
                            >
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="required-field">Data de Disponibilização do Recurso:
                                <span class="requerid-tooltip">&nbsp;</span>
                            </label>
                            <input
                                type="date"
                                name="recebimentos[data][]"
                                class="form-control data-recebimento"
                                required
                            >
                        </div>
                        <div class="col-12 col-sm-1 d-flex align-items-center">
                            <label >Remover
                                <span class="requerid-tooltip">&nbsp;</span>
                            </label>
                            <button
                                type="button"
                                class="btn btn-danger btn-sm btn-remover-recebimento">
                                X
                            </button>
                        </div>
                    </div>
                </template>


  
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
                                    placeholder="0 meses" />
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
                        <?php db_ancora('Gestor Responsável:', "pesquisaGestor(true, 'c04_gestorresponsavel', 'c04_nomegestor');", 1) ?>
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
                                " onchange=\"pesquisaGestor(false, 'c04_gestorresponsavel', 'c04_nomegestor');\" ",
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
                <div class="col-12 col-sm-10 form-group">
                    <label><b>Plano de Trabalho:</b></label>

                    <input
                        type="file"
                        name="c04_planotrabalho"
                        id="c04_planotrabalho"
                        class="form-control"
                        accept=".pdf,.doc,.docx,.xls,.xlsx" />

                    <div class="anexo-acoes">
                        <small id="info-plano" class="text-muted" style="display:none;"></small>

                        <button
                            type="button"
                            class="btn-ver-anexo"
                            data-tipo="plano"
                            style="display:none;">
                            Ver anexo
                        </button>

                        <button
                            type="button"
                            class="btn-remover-anexo"
                            data-tipo="plano"
                            style="display:none;"
                            title="Remover anexo">
                            ×
                        </button>
                    </div>

                    <input type="hidden" name="remover_plano" id="remover_plano" value="0">
                </div>
                <div class="col-12 col-sm-10 form-group">
                    <label><b>Relatório de Gestão dos Recursos:</b></label>

                    <input
                        type="file"
                        name="c04_relatoriogestaorecursos"
                        id="c04_relatoriogestaorecursos"
                        class="form-control"
                        accept=".pdf,.doc,.docx,.xls,.xlsx" />

                    <div class="anexo-acoes">
                        <small id="info-relatorio" class="text-muted" style="display:none;"></small>

                        <button
                            type="button"
                            class="btn-ver-anexo"
                            data-tipo="relatorio"
                            style="display:none;">
                            Ver anexo
                        </button>

                        <button
                            type="button"
                            class="btn-remover-anexo"
                            data-tipo="relatorio"
                            style="display:none;"
                            title="Remover anexo">
                            ×
                        </button>
                    </div>

                    <input type="hidden" name="remover_relatorio" id="remover_relatorio" value="0">
                </div>

        </fieldset>
        </div>
        <div class="row">
            <div class="col-12 text-center mt-4 mb-2">
                <button type="button" class="btn btn-primary" id="btnNovoEmenda" style="display:none;">
                    Novo
                </button>

                <button type="submit" class="btn btn-success" id="btnSalvarEmendasParlamentares">
                    Incluir
                </button>

                <button type="submit" class="btn btn-success" id="btnAtualizarEmendasParlamentares" style="display:none;">
                    Alterar
                </button>

                <button class="btn btn-danger" type="button" id="btnCancelarEmendasParlamentares">
                    Cancelar
                </button>

            </div>
        </div>
    </form>
</body>

</html>
<script>
    const ordemTab = [
            'c04_anoemenda',
            'c04_parlamentarproponente',
            'c04_identificacaoemenda',
            'c04_esfera',
            'c04_tipoemenda',
            'c04_formarepasse',
            'c04_funcao',
            'c04_subfuncao',
            'c04_gruponatdespesa',
            'c04_objetodespesa',
            'c04_valoralocado',
            'c04_contabancaria',
            'c04_cronograma_inicio',
            'c04_cronograma_fim',
            'c04_orgaoentidadeexecutora',
            'c04_localidadebeneficiada',
            'c04_recebedor',
            'c04_gestorresponsavel',
            'c04_anuenciaprevsus',
            'c04_calamidadepublica',
            'c04_convenio',
            'c04_planotrabalho',
            'c04_relatoriogestaorecursos'
    ];

    document.addEventListener('keydown', function (e) {

        if (e.key !== 'Tab') return;

        const atual = document.activeElement.id;
        const index = ordemTab.indexOf(atual);

        if (index === -1) return;

        e.preventDefault();

        const proximo = ordemTab[index + (e.shiftKey ? -1 : 1)];
        if (proximo) {
            document.getElementById(proximo)?.focus();
        }
    });
    
    document.getElementById('c04_anoemenda')?.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '').substring(0, 4);
    });

    //Validadando o c04_formarepasse baseado no c04_tipoemenda
    document.addEventListener('DOMContentLoaded', function() {
        const tipoEmenda = document.getElementById('c04_tipoemenda');
        const transfEsp = document.getElementById('c04_formarepasse');

        if (!tipoEmenda || !transfEsp) return;

        function atualizarformarepasse() {
            const valorTipo = tipoEmenda.value;

            if (valorTipo === 'individual') {
                transfEsp.value = '';
            } else if (valorTipo !== '') {
                transfEsp.value = 'nao';
            } else {
                transfEsp.value = '';
            }
        }
        tipoEmenda.addEventListener('change', atualizarformarepasse);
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
    document.addEventListener('DOMContentLoaded', function() {
        initCronogramaEventos();
    });

    //mascara no valor alocado
    document.addEventListener('DOMContentLoaded', function() {

        const campoValor = document.getElementById('c04_valoralocado');
        if (!campoValor) return;

        campoValor.addEventListener('input', function() {

            let valor = this.value;
            valor = valor.replace(/\D/g, '');
            if (valor === '') {
                this.value = '';
                return;
            }
            const numero = parseInt(valor, 10);
            const formatado = (numero / 100)
                .toLocaleString('pt-BR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            this.value = formatado;
        });

    });

    //visualizar o anexo
    document.querySelectorAll('.btn-ver-anexo').forEach(btn => {

        btn.addEventListener('click', function() {
            const tipo = this.dataset.tipo;
            abrirAnexo(tipo);
        });

    });
    //remove o anexo                 
    document.querySelectorAll('.btn-remover-anexo').forEach(btn => {

        btn.addEventListener('click', function() {

            const tipo = this.dataset.tipo;
            const hiddenInput = document.getElementById('remover_' + tipo);
            const info = document.getElementById('info-' + tipo);

            Swal.fire({
                title: 'Remover anexo?',
                text: 'O anexo será removido permanentemente após clicar em alterar.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sim, remover',
                cancelButtonText: 'Cancelar',
            }).then(result => {

                if (!result.isConfirmed) return;

                hiddenInput.value = '1';

                if (info) info.style.display = 'none';
                this.style.display = 'none';

                atualizarUIAnexo(tipo,'');

                Swal.fire({
                    icon: 'success',
                    title: 'Anexo marcado para remoção',
                    timer: 1500,
                    showConfirmButton: false
                });
            });
        });

    });
    //botão novo
    btnNovoEmenda.addEventListener('click', () => {

        Swal.fire({
            title: 'Nova Emenda?',
            text: 'Os dados atuais serão descartados.',
            icon: 'question',
            showCancelButton: true
        }).then(r => {

            if (!r.isConfirmed) return;

            frmEmendasParlamentares.reset();
            document.getElementById('c04_codigo').value = '';
            esconderAnexos();
            ativarModoInclusao();
        });
    });

    // validar caso a esfera for MUNICIPAL 
    document.addEventListener('DOMContentLoaded', function() 
    {
        const esfera = document.getElementById('c04_esfera');
        if (!esfera) return;
        aplicarRegraEsfera(); 
        esfera.addEventListener('change', aplicarRegraEsfera);
    });

    const btnSalvar = document.getElementById('btnSalvarEmendasParlamentares');
    const btnAtualizar = document.getElementById('btnAtualizarEmendasParlamentares');
    const btnCancelar = document.getElementById('btnCancelarEmendasParlamentares');
    const url = 'con1_emendasparlamentares.RPC.php';
    const validator = initializeValidation('#frmEmendasParlamentares');

    function getCodigo() 
    {
        return document.getElementById('c04_codigo')?.value || '';
    }

    function atualizarUIAnexo(tipo, nomeArquivo) 
    {
        const info = document.getElementById('info-' + tipo);
        const btnVer = document.querySelector(`[data-tipo="${tipo}"].btn-ver-anexo`);
        const btnRemover = document.querySelector(`[data-tipo="${tipo}"].btn-remover-anexo`);

        if (!info || !btnVer || !btnRemover) return;

        if (nomeArquivo) {
            info.textContent = 'Arquivo atual: ' + nomeArquivo;
            info.style.display = 'block';
            btnVer.style.display = 'inline-flex';
            btnRemover.style.display = 'inline';
        } else {
            info.style.display = 'none';
            btnVer.style.display = 'none';
            btnRemover.style.display = 'none';
        }
        document.getElementById('c04_planotrabalho').value = '';
        document.getElementById('c04_relatoriogestaorecursos').value = '';

    }

    function ativarModoInclusao() 
    {

        document.getElementById('c04_codigo').value = '';
        btnSalvar.style.display = 'inline-block';
        btnSalvar.disabled = false;
        btnAtualizar.style.display = 'none';
        btnNovoEmenda.style.display = 'none';

    }

    function ativarModoEdicao() 
    {

        btnSalvar.style.display = 'none';
        btnSalvar.disabled = true;
        btnAtualizar.style.display = 'inline-block';
        btnNovoEmenda.style.display = 'inline-block';

    }

    function esconderAnexos() 
    {
        document.querySelectorAll('.btn-ver-anexo, .btn-remover-anexo').forEach(b => b.style.display = 'none');
        document.getElementById('info-plano').style.display = 'none';
        document.getElementById('info-relatorio').style.display = 'none';
    }

    // validar caso a esfera for MUNICIPAL 
    function aplicarRegraEsfera() 
    {

        const esfera = document.getElementById('c04_esfera');
        const conta = document.getElementById('c04_contabancaria');
        const nome = document.getElementById('c04_nomeconta');

        if (!esfera || !conta || !nome) return;

        const isMunicipal = esfera.value === 'municipal';


        conta.required = !isMunicipal;
        nome.required = !isMunicipal;

        conta.setAttribute('data-validate-required', isMunicipal ? 'false' : 'true');
        conta.setAttribute('data-validate-minlength', isMunicipal ? '0' : '1');
        conta.setAttribute('data-validate-no-special-chars', isMunicipal ? 'false' : 'true');
        conta.setAttribute('data-validate-integer', isMunicipal ? 'false' : 'true');

        nome.setAttribute('data-validate-required', isMunicipal ? 'false' : 'true');
        nome.setAttribute('data-validate-minlength', isMunicipal ? '0' : '1');

        if (isMunicipal) {
            conta.classList.remove('is-invalid');
            nome.classList.remove('is-invalid');
        }
    }

    function pesquisaCgm(mostra, num, nome) 
    {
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

    function carregaCgmAncora(cod, desc) 
    {

        document.getElementById(numCampo).value = cod;
        document.getElementById(nomeCampo).value = desc;
        validateChangeInteger(numCampo)
        db_iframe_cgm.hide();
    }

    function carregaCgm(erro, chave) 
    {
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

    function pesquisaGestor(mostra) 
    {
        if (mostra == true) {
            let sUrl = 'func_cgm_view.php?funcao_js=parent.carregaGestorAncora|z01_numcgm|z01_nome';
            if (typeof db_iframe_gestor != 'undefined') {
                db_iframe_gestor.jan.location.href = sUrl;
                db_iframe_gestor.setAltura("100%");
                db_iframe_gestor.setLargura("100%");
                db_iframe_gestor.setPosX("0");
                db_iframe_gestor.setPosY("0");
                db_iframe_gestor.setCorFundoTitulo('#316648');
                db_iframe_gestor.show();
                return false;
            }

            let frame = js_OpenJanelaIframe(
                '',
                'db_iframe_gestor',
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
                db_iframe_gestor.show();
            }
        } else {

            numcgm = document.getElementById('c04_gestorresponsavel').value;
            if (numcgm != '') {

                js_OpenJanelaIframe(
                    '',
                    'db_iframe_gestor',
                    'func_cgm_view.php?pesquisa_chave=' + numcgm + '&funcao_js=parent.carregaGestor',
                    'Pesquisa', false
                );

            } else {
                document.getElementById('c04_gestorresponsavel').value = "";
                document.getElementById('c04_nomegestor').value = "";
            }
        }
    }

    function carregaGestorAncora(cod, desc) 
    {

        document.getElementById('c04_gestorresponsavel').value = cod;
        document.getElementById('c04_nomegestor').value = desc;
        validateChangeInteger('c04_gestorresponsavel')
        db_iframe_gestor.hide();
    }

    function carregaGestor(erro, chave) 
    {
        document.getElementById('c04_nomegestor').value = chave;

        if (erro == true) {
            document.getElementById('c04_gestorresponsavel').value = "";
            document.getElementById('c04_nomegestor').value = "";
            Swal.fire({
                icon: 'warning',
                title: 'Atenção!',
                text: 'Gestor Responsáve não encontrado!',
            });
        }
    }

    function pesquisaConta(lMostra) 
    {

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

    function carregaContaAncora(iReduzConta, sDescricao, iCodigoRecurso, idb_conta, idb83_codigoopcredito, db83_tipoconta) 
    {
        $('c04_contabancaria').value = iReduzConta;
        $('c04_nomeconta').value = sDescricao;
        db_iframe_saltes.hide();
    }

    function carregaConta(iCodigoConta, sDescricao, iCodigoRecurso, idb83_codigoopcredito, db83_tipoconta, lErro) 
    {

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

    function pesquisaConvenio(lMostra) 
    {

        var sFuncao = 'funcao_js=parent.carregaConvenioAncora|c206_sequencial|c206_objetoconvenio';
        var sPesquisa = 'func_conveniosemendas.php?' + sFuncao + '&data_limite=<?= date("Y-m-d", db_getsession("DB_datausu")) ?>';

        if (!lMostra) {
            if ($F('c04_convenio') == '') {
                $('c04_nomeconvenio').value = '';
            } else {
                sFuncao = 'funcao_js=parent.carregaConvenio';
                sPesquisa = 'func_conveniosemendas.php?pesquisa_chave=' + $('c04_convenio').value + '&' + sFuncao + '&data_limite=<?= date("Y-m-d", db_getsession("DB_datausu")) ?>'
            }
        }

        js_OpenJanelaIframe('', 'db_iframe_convenio', sPesquisa, 'Pesquisa', lMostra);
    }

    function carregaConvenioAncora(iCodigoConvenio, sDescricao) 
    {
        $('c04_convenio').value = iCodigoConvenio;
        $('c04_nomeconvenio').value = sDescricao;
        db_iframe_convenio.hide();
    }

    function carregaConvenio(sDescricao, lErro) 
    {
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

    function getFuncaoObjeto(c04_funcao = null, triggerChange = false) 
    {

        const selectFuncaoObjeto = document.getElementById('c04_funcao');
        if (!selectFuncaoObjeto) {
            console.error('Select c04_funcao não encontrado');
            return;
        }

        let oParam = {
            exec: 'listagemFuncaoObjeto'
        };

        new Ajax.Request(url, {
            method: 'post',
            asynchronous: true,
            parameters: 'json=' + encodeURIComponent(JSON.stringify(oParam)),
            onComplete: function(oAjax) {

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
                    option.text = item.o52_funcao + ' - ' + item.o52_descr;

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

    function getSubFuncaoObjeto(c04_subfuncao = null, triggerChange = false) 
    {

        const selectSubFuncaoObjeto = document.getElementById('c04_subfuncao');
        if (!selectSubFuncaoObjeto) {
            console.error('Select c04_subfuncao não encontrado');
            return;
        }

        let oParam = {
            exec: 'listagemSubFuncaoObjeto'
        };

        new Ajax.Request(url, {
            method: 'post',
            asynchronous: true,
            parameters: 'json=' + encodeURIComponent(JSON.stringify(oParam)),
            onComplete: function(oAjax) {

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
                    option.text = item.o53_subfuncao + ' - ' + item.o53_descr;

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

    if (btnSalvar) {
        btnSalvar.addEventListener('click', function (e) {
            e.preventDefault();

            if (!validator.validate()) {
                Swal.fire('Atenção!', 'Preencha todos os campos corretamente.', 'warning');
                return;
            }

            if (!validarRecebimentos()) return;

            Swal.fire({
                title: 'Salvando...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            const formData = new FormData(frmEmendasParlamentares);
            formData.append('exec', 'salvarEmenda');
            formData.append('codigo', '');

            fetch(url, {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(ret => {

                    if (ret.status !== 200) throw ret;

                    const item = ret?.data?.data?.original?.[0];

                    if (!item) {
                        throw { message: 'Dados da emenda não retornados.' };
                    }

                    document.getElementById('c04_codigo').value = item.c04_codigo;

                    ativarModoEdicao();
                    atualizarUIAnexo('plano', item.c04_planotrabalho_nome);
                    atualizarUIAnexo('relatorio', item.c04_relatoriogestaorecursos_nome);

                    Swal.fire('Sucesso!', 'Emenda salva com sucesso!', 'success');

            })
            .catch(err => {
                Swal.fire('Erro!', err.message || 'Erro ao salvar.', 'error');
            });
        });
    }


    if (btnAtualizar) {
        btnAtualizar.addEventListener('click', function(e) {
            e.preventDefault();

            if (!validator.validate()) {
                Swal.fire('Atenção!', 'Preencha todos os campos corretamente.', 'warning');
                return;
            }

            if (!validarRecebimentos()) return;

            Swal.fire({
                title: 'Atualizando...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            const formData = new FormData(frmEmendasParlamentares);
            formData.append('exec', 'salvarEmenda');
            formData.append('codigo', getCodigo());

            fetch(url, {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(ret => {

                    if (ret.status !== 200) throw ret;
                    getParam();
                    Swal.fire('Sucesso!', 'Emenda alterada com sucesso!', 'success');
                   
                })
                .catch(err => {
                    Swal.fire('Erro!', err.message || 'Erro ao atualizar.', 'error');
                });
        });
    }

    if (btnCancelar != null) {
        btnCancelar.addEventListener('click', function(e) {
            e.preventDefault();
            cancelarEmenda();
            return false;
        });
    }

    function cancelarEmenda() 
    {

        Swal.fire({
            title: 'Cancelar edição?',
            text: 'As alterações não salvas serão perdidas.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sim, cancelar',
            cancelButtonText: 'Continuar editando'
        }).then((result) => {

            if (!result.isConfirmed) {
                return;
            }
            parent.db_iframe_emendas_edit.hide();
            parent.EmendasParlamentares();
            
        });
    }

    function init() 
    {
        getFuncaoObjeto();
        getSubFuncaoObjeto();
        Swal.close();
    }

    function initCronogramaEventos() 
    {

        const inicio = document.getElementById('c04_cronograma_inicio');
        const fim = document.getElementById('c04_cronograma_fim');

        if (!inicio || !fim) return;

        inicio.addEventListener('change', calcularMesesCronograma);
        fim.addEventListener('change', calcularMesesCronograma);
    }

    function calcularMesesCronograma() 
    {

        const inicio = document.getElementById('c04_cronograma_inicio');
        const fim = document.getElementById('c04_cronograma_fim');
        const meses = document.getElementById('c04_cronograma_meses');

        if (!inicio || !fim || !meses) return;

        function parseDateLocal(value) {
            const [ano, mes, dia] = value.split('-').map(Number);
            return new Date(ano, mes - 1, dia);
        }

        if (!inicio.value || !fim.value) {
            meses.value = '';
            return;
        }

        const dataInicio = parseDateLocal(inicio.value);
        const dataFim = parseDateLocal(fim.value);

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

    function loadEdit() 
    {
        let oParam = {};
        oParam.exec = 'buscarEmendaParlamentar';
        oParam.c04_codigo = getCodigo();
        new Ajax.Request(
            url, {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParam),
                onComplete: async function(oAjax) {
                    let oRetorno = JSON.parse(oAjax.responseText);
                    Swal.close();
                    let emendas = oRetorno.data; // array
                    let emenda = emendas[0];

                    document.getElementById('c04_anoemenda').value = emenda.c04_anoemenda;
                    document.getElementById('c04_parlamentarproponente').value = emenda.c04_parlamentarproponente;
                    document.getElementById('c04_identificacaoemenda').value = emenda.c04_identificacaoemenda;
                    document.getElementById('c04_esfera').value = emenda.c04_esfera;
                    document.getElementById('c04_tipoemenda').value = emenda.c04_tipoemenda;
                    document.getElementById('c04_formarepasse').value = emenda.c04_formarepasse;
                    document.getElementById('c04_funcao').value = emenda.c04_funcao;
                    document.getElementById('c04_subfuncao').value = emenda.c04_subfuncao;
                    document.getElementById('c04_gruponatdespesa').value = emenda.c04_gruponatdespesa;
                    document.getElementById('c04_objetodespesa').value = emenda.c04_objetodespesa;
                    document.getElementById('c04_valoralocado').value = emenda.c04_valoralocado;
                    document.getElementById('c04_contabancaria').value = emenda.c04_contabancaria;
                    document.getElementById('c04_cronograma_inicio').value = emenda.c04_cronograma_inicio;
                    document.getElementById('c04_cronograma_fim').value = emenda.c04_cronograma_fim;
                    document.getElementById('c04_orgaoentidadeexecutora').value = emenda.c04_orgaoentidadeexecutora;
                    document.getElementById('c04_localidadebeneficiada').value = emenda.c04_localidadebeneficiada;
                    document.getElementById('c04_recebedor').value = emenda.c04_recebedor;
                    document.getElementById('c04_gestorresponsavel').value = emenda.c04_gestorresponsavel;
                    document.getElementById('c04_anuenciaprevsus').value = emenda.c04_anuenciaprevsus;
                    document.getElementById('c04_convenio').value = emenda.c04_convenio;
                    document.getElementById('c04_calamidadepublica').value = emenda.c04_calamidadepublica;

                    aplicarRegraEsfera();
                    getFuncaoObjeto(emenda.c04_funcao);
                    getSubFuncaoObjeto(emenda.c04_subfuncao);

                    if (emenda.c04_contabancaria) pesquisaConta(false);
                    if (emenda.c04_convenio) pesquisaConvenio(false)
                    if (emenda.c04_recebedor) pesquisaCgm(false, 'c04_recebedor', 'c04_nome');
                    if (emenda.c04_gestorresponsavel) pesquisaGestor(false, 'c04_gestorresponsavel', 'c04_nomegestor');

                    calcularMesesCronograma();

                    if (emenda.c04_planotrabalho_nome) {

                        document.getElementById('info-plano').textContent = 'Arquivo atual: ' + emenda.c04_planotrabalho_nome;
                        document.getElementById('info-plano').style.display = 'block';
                        document.querySelector('[data-tipo="plano"].btn-ver-anexo').style.display = 'inline-flex';
                        document.querySelector('[data-tipo="plano"].btn-remover-anexo').style.display = 'inline';
                    }

                    if (emenda.c04_relatoriogestaorecursos_nome) {

                        document.getElementById('info-relatorio').textContent = 'Arquivo atual: ' + emenda.c04_relatoriogestaorecursos_nome;
                        document.getElementById('info-relatorio').style.display = 'block';
                        document.querySelector('[data-tipo="relatorio"].btn-ver-anexo').style.display = 'inline-flex';
                        document.querySelector('[data-tipo="relatorio"].btn-remover-anexo').style.display = 'inline';

                    }
                
                    const recebimentos = oRetorno.recebimentos?.recebimentos ?? [];
                    carregarRecebimentos(recebimentos);
                }
            }
        )
    }

    function abrirAnexo(tipo) 
    {
        const formData = new FormData();
        formData.append('exec', 'abrirAnexoEmenda');
        formData.append('c04_codigo', getCodigo());
        formData.append('tipo', tipo);

        fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(res => {
                if (!res.ok) throw new Error();
                return res.blob();
            })
            .then(blob => {
                const fileURL = URL.createObjectURL(blob);
                window.open(fileURL, '_blank');
                setTimeout(() => URL.revokeObjectURL(fileURL), 10000);
            })
            .catch(() => {
                Swal.fire({
                    icon: 'warning',
                    title: 'Atenção!',
                    text: 'Arquivo não encontrado.'
                });
            });
    }

    async function getParam() 
    {

        Swal.fire({
            title: 'Aguarde...',
            text: 'Estamos processando sua solicitação.',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        const codigo = getCodigo();

        if (codigo) {
            ativarModoEdicao();
            loadEdit();
        } else {
            ativarModoInclusao();
            init();
            Swal.close();
        }
    }
    getParam();
    window.pesquisaCgm = pesquisaCgm;
    window.pesquisaGestor = pesquisaGestor;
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

    //Recebimentos
    document.addEventListener('DOMContentLoaded', function () {

        lista  = document.getElementById('lista-recebimentos');
        tpl    = document.getElementById('tpl-recebimento');
        btnAdd = document.getElementById('btnAdicionarRecebimento');

        btnAdd.addEventListener('click', adicionarRecebimento);

        initRecebimentos();
    });

    let lista;
    let tpl;
    let btnAdd;

    function adicionarRecebimento() {

        const clone = tpl.content.cloneNode(true);
        const item  = clone.querySelector('.recebimento-item');

        clone.querySelector('.btn-remover-recebimento')
            .addEventListener('click', function () {

                if (lista.children.length === 1) {
                    Swal.fire(
                        'Atenção',
                        'É obrigatório informar ao menos um recebimento.',
                        'warning'
                    );
                    return;
                }

                item.remove();
            });

        clone.querySelector('.valor-recebido')
            .addEventListener('input', function () {

                let valor = this.value.replace(/\D/g, '');

                if (valor === '') {
                    this.value = '';
                    return;
                }

                this.value = (parseInt(valor, 10) / 100)
                    .toLocaleString('pt-BR', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
            });

        lista.appendChild(clone);
    }


    function initRecebimentos() {
        lista.innerHTML = '';
        adicionarRecebimento();
    }

    function carregarRecebimentos(recebimentos) {

        if (!Array.isArray(recebimentos)) {
            recebimentos = [];
        }

        lista.innerHTML = '';

        if (recebimentos.length === 0) {
            adicionarRecebimento();
            return;
        }

        recebimentos.forEach(item => {

            adicionarRecebimento();

            const ultimo = lista.lastElementChild;

            ultimo.querySelector('.data-recebimento').value =
                item.c05_datadisponibilizacao ?? '';

            ultimo.querySelector('.valor-recebido').value =
                Number(item.c05_valorrecebido).toLocaleString('pt-BR', {
                    minimumFractionDigits: 2
                });
        });
    }




    function validarRecebimentos() 
    {

        const datas  = document.querySelectorAll('.data-recebimento');
        const valores = document.querySelectorAll('.valor-recebido');
        const esfera = document.getElementById('c04_esfera');
        const isMunicipal = esfera.value === 'municipal';

        for (let i = 0; i < datas.length; i++) {

            if (!datas[i].value && !isMunicipal) {
                Swal.fire('Atenção', 'Informe a Data de Disponibilização do Recurso  .', 'warning');
                datas[i].focus();
                return false;
            }

            if ((!valores[i].value || valores[i].value === '0,00') && !isMunicipal) {
                Swal.fire('Atenção', 'Informe o v Valor Recebido .', 'warning');
                valores[i].focus();
                return false;
            }
        }

        return true;
    }
</script>