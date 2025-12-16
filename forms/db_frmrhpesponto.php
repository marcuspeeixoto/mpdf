<?
/*
 *     E-cidade Software Publico para Gestao Municipal
 *  Copyright (C) 2013  DBselller Servicos de Informatica
 *                            www.dbseller.com.br
 *                         e-cidade@dbseller.com.br
 *
 *  Este programa e software livre; voce pode redistribui-lo e/ou
 *  modifica-lo sob os termos da Licenca Publica Geral GNU, conforme
 *  publicada pela Free Software Foundation; tanto a versao 2 da
 *  Licenca como (a seu criterio) qualquer versao mais nova.
 *
 *  Este programa e distribuido na expectativa de ser util, mas SEM
 *  QUALQUER GARANTIA; sem mesmo a garantia implicita de
 *  COMERCIALIZACAO ou de ADEQUACAO A QUALQUER PROPOSITO EM
 *  PARTICULAR. Consulte a Licenca Publica Geral GNU para obter mais
 *  detalhes.
 *
 *  Voce deve ter recebido uma copia da Licenca Publica Geral GNU
 *  junto com este programa; se nao, escreva para a Free Software
 *  Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA
 *  02111-1307, USA.
 *
 *  Copia da licenca no diretorio licenca/licenca_en.txt
 *                                licenca/licenca_pt.txt
 */

//MODULO: pessoal

$clpontofx->rotulo->label();
$clrotulo = new rotulocampo;
$clrotulo->label("z01_nome");
$clrotulo->label("rh27_limdat");
$clrotulo->label("rh27_descr");
$clrotulo->label("rh27_form");
$clrotulo->label("r29_tpp");
$clrotulo->label("r70_descr");
$clrotulo->label("DBtxt23");
$clrotulo->label("DBtxt25");

if ($ponto == "fx") {
    $sDescrPonto = " Ponto Fixo";
} else if ($ponto == "fs") {
    $sDescrPonto = " Ponto de Salário";
}


?>
<form name="form1" method="post" action="">
    <center>
        <table border="0">
            <tr>
                <td>
                    <fieldset>
                        <legend>
                            <b><?= $sDescrPonto ?></b>
                        </legend>
                        <table align="center">
                            <tr>
                                <td align="right" nowrap title="Digite o Ano / Mes de competência">
                                    <strong>Ano / Mês :</strong>
                                </td>
                                <td>
                                    <?
                                    db_input('DBtxt23', 4, $IDBtxt23, true, 'text', 3, "onchange='js_submita();'", 'r90_anousu');
                                    ?>
                                    &nbsp;/&nbsp;
                                    <?
                                    db_input('DBtxt25', 2, $IDBtxt25, true, 'text', 3, "onchange='js_submita();'", 'r90_mesusu');
                                    db_input('ponto', 15, 0, true, 'hidden', 3, "");
                                    db_input('data_de_admissao', 15, 0, true, 'hidden', 3, "");
                                    db_input('rh27_form', 15, $Irh27_form, true, 'hidden', 3, "");

                                    $iPonto = 1;
                                    if ($ponto == 'fx') {
                                        echo "<input name='rubricasautomaticas' type='button' value='Rubricas Automáticas' onclick='js_rubricasAutomaticas();'>&nbsp;";
                                        $iPonto = 10;
                                    }
                                    ?>

                                    <input type='button' name='calcular' id='calcular' value='Calcular' onclick='js_calcular(r90_regist.value, <?= $iPonto ?>)'>
                                    <input type='button' id='consultar' value='Consultar' name='consultar' onclick="js_consultar(r90_regist.value)" />

                                </td>
                            </tr>
                            <tr>
                                <td align="right" nowrap title="<?= @$Tr90_regist ?>">
                                    <?= @$Lr90_regist ?>
                                </td>
                                <td>
                                    <?
                                    db_input('r90_regist', 8, $Ir90_regist, true, 'text', 3, " onchange='js_pesquisar90_regist(false);' tabIndex=1 ");
                                    db_input('z01_nome', 60, $Iz01_nome, true, 'text', 3, '');
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td align="right" nowrap title="<?= @$Tr90_lotac ?>">
                                    <?
                                    db_ancora(@$Lr90_lotac, "js_pesquisar90_lotac(true);", 3);
                                    ?>
                                </td>
                                <td>
                                    <?
                                    db_input('r90_lotac', 8, $Ir90_lotac, true, 'text', 3, " onchange='js_pesquisar90_lotac(false);'");
                                    db_input('r70_descr', 60, $Ir70_descr, true, 'text', 3, '');
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </fieldset>
                </td>
            </tr>
            <tr>
                <td align="center" colspan="2">
                    <fieldset>
                        <table border="0">
                            <tr>
                                <td id="ancoraEnable" align="left" nowrap title="<?= @$Tr90_rubric ?>">
                                    <?
                                    db_ancora(@$Lr90_rubric, "js_pesquisar90_rubric(true);", (($db_opcao == 1) ? "1" : "3"));
                                    ?>
                                </td>
                                <td id="ancoraDisable" align="left" nowrap title="<?= @$Tr90_rubric ?>" style="display:none">
                                    <?= @$Lr90_rubric ?>
                                </td>
                                <td align='left' nowrap title="<?= @$Tr90_datlim ?>">
                                    <?= $Lr90_datlim ?>
                                </td>
                                <td align="left" nowrap title="<?= @$Tr90_quant ?>">
                                    <?= @$Lr90_quant ?>
                                </td>
                                <td align="left" nowrap title="<?= @$Tr90_valor ?>">
                                    <?= @$Lr90_valor ?>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <?
                                    db_input('r90_rubric', 8, $Ir90_rubric, true, 'text', (($db_opcao == 1) ? "1" : "3"), " onchange='js_pesquisar90_rubric(false);' tabIndex=2 ");
                                    db_input('rh27_descr', 30, $Irh27_descr, true, 'text', 3, '');
                                    ?>
                                </td>
                                <td>
                                    <?
                                    db_input('r90_datlim', 15, $Ir90_datlim, true, 'text', 3, "onChange='js_calculaQuant(this.value);' onKeyUp='js_mascaradata(this.value);' tabIndex=3 ");
                                    db_input('rh27_limdat', 15, '', true, 'hidden', 3, "");
                                    db_input('rh27_tipo', 15, '', true, 'hidden', 3, "");
                                    ?>
                                </td>
                                <td>
                                    <?
                                    if (!isset($r90_quant) || (isset($r90_quant) && trim($r90_quant) == "")) {
                                        $r90_quant = '0';
                                    }
                                    db_input('r90_quant', 15, $Ir90_quant, true, 'text', $db_opcao, "onchange='js_calculaDataLimit();' tabIndex=4 ");
                                    db_input('rh27_presta', 10, '', true, 'hidden', 3);

                                    ?>
                                </td>
                                <td>
                                    <?
                                    if (!isset($r90_valor) || (isset($r90_valor) && trim($r90_valor) == "")) {
                                        $r90_valor = '0';
                                    }

                                    db_input('r90_valor', 15, $Ir90_valor, true, 'text', $db_opcao, " tabIndex=5");

                                    db_input('e991_rubricasesocial', 15, $Ie991_rubricasesocial, true, 'hidden', $db_opcao, 'onchange="js_changeTipo(this.value)"');
                                    ?>
                                </td>
                            </tr>
                            <tr id="banco" <?= $e991_rubricasesocial == '9253' ? '' : 'style="display: none;"' ?>>
                                <td colspan="5">
                                    <b>Instituição Financeira:</b>
                                    <?
                                    $db_bancos = array(
                                        '' => 'Selecione',
                                        '001' =>    '001 - Banco Do Brasil S.A.',
                                        '003' =>    '003 - Banco Da Amazônia S.A.',
                                        '004' =>    '004 - Banco Do Nordeste Do Brasil S.A.',
                                        '007' =>    '007 - Banco Nacional De Desenvolvimento Econômico E Social - Bndes',
                                        '010' =>    '010 - Credicoamo Credito Rural Cooperativa',
                                        '011' =>    '011 - Credit Suisse Hedging-Griffo Corretora De Valores S.A',
                                        '012' =>    '012 - Banco Inbursa S.A.',
                                        '014' =>    '014 - State Street Brasil S.A. - Banco Comercial',
                                        '015' =>    '015 - Ubs Brasil Corretora De Câmbio, Títulos E Valores Mobiliários S.A.',
                                        '016' =>    '016 - Cooperativa De Crédito Mútuo Dos Despachantes De Trânsito De Santa Catarina E Ri',
                                        '017' =>    '017 - Bny Mellon Banco S.A.',
                                        '018' =>    '018 - Banco Tricury S.A.',
                                        '021' =>    '021 - Banestes S.A. Banco Do Estado Do Espírito Santo',
                                        '024' =>    '024 - Banco Bandepe S.A.',
                                        '025' =>    '025 - Banco Alfa S.A.',
                                        '029' =>    '029 - Banco Itaú Consignado S.A.',
                                        '033' =>    '033 - Banco Santander (Brasil) S.A.',
                                        '036' =>    '036 - Banco Bradesco Bbi S.A.',
                                        '037' =>    '037 - Banco Do Estado Do Pará S.A.',
                                        '040' =>    '040 - Banco Cargill S.A.',
                                        '041' =>    '041 - Banco Do Estado Do Rio Grande Do Sul S.A.',
                                        '047' =>    '047 - Banco Do Estado De Sergipe S.A.',
                                        '060' =>    '060 - Confidence Corretora De Câmbio S.A.',
                                        '062' =>    '062 - Hipercard Banco Múltiplo S.A.',
                                        '063' =>    '063 - Banco Bradescard S.A.',
                                        '064' =>    '064 - Goldman Sachs Do Brasil Banco Múltiplo S.A.',
                                        '065' =>    '065 - Banco Andbank (Brasil) S.A.',
                                        '066' =>    '066 - Banco Morgan Stanley S.A.',
                                        '069' =>    '069 - Banco Crefisa S.A.',
                                        '070' =>    '070 - Brb - Banco De Brasília S.A.',
                                        '074' =>    '074 - Banco J. Safra S.A.',
                                        '075' =>    '075 - Banco Abn Amro S.A.',
                                        '076' =>    '076 - Banco Kdb S.A.',
                                        '077' =>    '077 - Banco Inter S.A.',
                                        '078' =>    '078 - Haitong Banco De Investimento Do Brasil S.A.',
                                        '079' =>    '079 - PicPay Bank',
                                        '080' =>    '080 - B&T Corretora De Cambio Ltda.',
                                        '081' =>    '081 - Bancoseguro S.A.',
                                        '082' =>    '082 - Banco Topázio S.A.',
                                        '083' =>    '083 - Banco Da China Brasil S.A.',
                                        '084' =>    '084 - Uniprime Norte Do Paraná - Coop De Economia E Crédito Mútuo Dos Médicos',
                                        '085' =>    '085 - Cooperativa Central De Crédito - Ailos',
                                        '089' =>    '089 - Credisan Cooperativa De Crédito',
                                        '091' =>    '091 - Central De Cooperativas De Economia E Crédito Mútuo Do Estado Do Rio Grande Do S',
                                        '092' =>    '092 - Brickell S.A. Crédito',
                                        '093' =>    '093 - Pólocred Sociedade De Crédito Ao Microempreendedor E À Empresa De Pequeno Port',
                                        '094' =>    '094 - Banco Finaxis S.A.',
                                        '095' =>    '095 - Travelex Banco De Câmbio S.A.',
                                        '096' =>    '096 - Banco B3 S.A.',
                                        '097' =>    '097 - Cooperativa Central De Crédito Noroeste Brasileiro Ltda.',
                                        '098' =>    '098 - Credialiança Cooperativa De Crédito Rural',
                                        '099' =>    '099 - Uniprime Central - Central Interestadual De Cooperativas De Credito Ltda.',
                                        '100' =>    '100 - Planner Corretora De Valores S.A.',
                                        '101' =>    '101 - Renascenca Distribuidora De Títulos E Valores Mobiliários Ltda',
                                        '102' =>    '102 - Xp Investimentos Corretora De Câmbio,Títulos E Valores Mobiliários S/A',
                                        '104' =>    '104 - Caixa Econômica Federal',
                                        '105' =>    '105 - Lecca Crédito, Financiamento E Investimento S/A',
                                        '107' =>    '107 - Banco Bocom Bbm S.A.',
                                        '108' =>    '108 - Portocred S.A. - Credito, Financiamento E Investimento',
                                        '111' =>    '111 - Oliveira Trust Distribuidora De Títulos E Valores Mobiliarios S.A.',
                                        '113' =>    '113 - Magliano S.A. Corretora De Cambio E Valores Mobiliarios',
                                        '114' =>    '114 - Central Cooperativa De Crédito No Estado Do Espírito Santo - Cecoop',
                                        '117' =>    '117 - Advanced Corretora De Câmbio Ltda',
                                        '119' =>    '119 - Banco Western Union Do Brasil S.A.',
                                        '120' =>    '120 - Banco Rodobens S.A.',
                                        '121' =>    '121 - Banco Agibank S.A.',
                                        '122' =>    '122 - Banco Bradesco Berj S.A.',
                                        '124' =>    '124 - Banco Woori Bank Do Brasil S.A.',
                                        '125' =>    '125 - Plural S.A. - Banco Múltiplo',
                                        '126' =>    '126 - Br Partners Banco De Investimento S.A.',
                                        '127' =>    '127 - Codepe Corretora De Valores E Câmbio S.A.',
                                        '128' =>    '128 - Ms Bank S.A. Banco De Câmbio',
                                        '129' =>    '129 - Ubs Brasil Banco De Investimento S.A.',
                                        '130' =>    '130 - Caruana S.A. - Sociedade De Crédito, Financiamento E Investimento',
                                        '131' =>    '131 - Tullett Prebon Brasil Corretora De Valores E Câmbio Ltda',
                                        '132' =>    '132 - Icbc Do Brasil Banco Múltiplo S.A.',
                                        '133' =>    '133 - Confederação Nacional Das Cooperativas Centrais De Crédito E Economia Familiar E',
                                        '134' =>    '134 - Bgc Liquidez Distribuidora De Títulos E Valores Mobiliários Ltda',
                                        '136' =>    '136 - Confederação Nacional Das Cooperativas Centrais Unicred Ltda. - Unicred Do Brasi',
                                        '138' =>    '138 - Get Money Corretora De Câmbio S.A.',
                                        '139' =>    '139 - Intesa Sanpaolo Brasil S.A. - Banco Múltiplo',
                                        '140' =>    '140 - Easynvest - Título Corretora De Valores Sa',
                                        '142' =>    '142 - Broker Brasil Corretora De Câmbio Ltda.',
                                        '143' =>    '143 - Treviso Corretora De Câmbio S.A.',
                                        '144' =>    '144 - Bexs Banco De Câmbio S.A.',
                                        '145' =>    '145 - Levycam - Corretora De Cambio E Valores Ltda.',
                                        '146' =>    '146 - Guitta Corretora De Cambio Ltda.',
                                        '149' =>    '149 - Facta Financeira S.A. - Crédito Financiamento E Investimento',
                                        '157' =>    '157 - Icap Do Brasil Corretora De Títulos E Valores Mobiliários Ltda.',
                                        '159' =>    '159 - Casa Do Crédito S.A. Sociedade De Crédito Ao Microempreendedor',
                                        '163' =>    '163 - Commerzbank Brasil S.A. - Banco Múltiplo',
                                        '169' =>    '169 - Banco Olé Bonsucesso Consignado S.A.',
                                        '173' =>    '173 - Brl Trust Distribuidora De Títulos E Valores Mobiliários S.A.',
                                        '174' =>    '174 - Pernambucanas Financiadora S.A. - Crédito, Financiamento E Investimento',
                                        '177' =>    '177 - Guide Investimentos S.A. Corretora De Valores',
                                        '180' =>    '180 - Cm Capital Markets Corretora De Câmbio, Títulos E Valores Mobiliários Ltda',
                                        '183' =>    '183 - Socred S.A. - Sociedade De Crédito Ao Microempreendedor E À Empresa De Pequeno P',
                                        '184' =>    '184 - Banco Itaú Bba S.A.',
                                        '188' =>    '188 - Ativa Investimentos S.A. Corretora De Títulos, Câmbio E Valores',
                                        '189' =>    '189 - Hs Financeira S/A Credito, Financiamento E Investimentos',
                                        '190' =>    '190 - Servicoop - Cooperativa De Crédito Dos Servidores Públicos Estaduais Do Rio Gran',
                                        '191' =>    '191 - Nova Futura Corretora De Títulos E Valores Mobiliários Ltda.',
                                        '194' =>    '194 - Parmetal Distribuidora De Títulos E Valores Mobiliários Ltda',
                                        '196' =>    '196 - Fair Corretora De Cambio S.A.',
                                        '197' =>    '197 - Stone Pagamentos S.A.',
                                        '208' =>    '208 - Banco Btg Pactual S.A.',
                                        '212' =>    '212 - Banco Original S.A.',
                                        '213' =>    '213 - Banco Arbi S.A.',
                                        '217' =>    '217 - Banco John Deere S.A.',
                                        '218' =>    '218 - Banco Bs2 S.A.',
                                        '222' =>    '222 - Banco Credit Agricole Brasil S.A.',
                                        '224' =>    '224 - Banco Fibra S.A.',
                                        '233' =>    '233 - Banco Cifra S.A.',
                                        '237' =>    '237 - Next',
                                        '237' =>    '237 - Banco Bradesco S.A.',
                                        '241' =>    '241 - Banco Clássico S.A.',
                                        '243' =>    '243 - Banco Máxima S.A.',
                                        '246' =>    '246 - Banco Abc Brasil S.A.',
                                        '249' =>    '249 - Banco Investcred Unibanco S.A.',
                                        '250' =>    '250 - Bcv - Banco De Crédito E Varejo S.A.',
                                        '253' =>    '253 - Bexs Corretora De Câmbio S/A',
                                        '254' =>    '254 - Paraná Banco S.A.',
                                        '259' =>    '259 - Moneycorp Banco De Câmbio S.A.',
                                        '260' =>    '260 - Nu Pagamentos S.A. - Nubank',
                                        '265' =>    '265 - Banco Fator S.A.',
                                        '266' =>    '266 - Banco Cédula S.A.',
                                        '268' =>    '268 - Bari Companhia Hipotecária',
                                        '269' =>    '269 - Hsbc Brasil S.A. - Banco De Investimento',
                                        '270' =>    '270 - Sagitur Corretora De Câmbio Ltda.',
                                        '271' =>    '271 - Ib Corretora De Câmbio, Títulos E Valores Mobiliários S.A.',
                                        '272' =>    '272 - Agk Corretora De Cambio S.A.',
                                        '273' =>    '273 - Cooperativa De Crédito Rural De São Miguel Do Oeste - Sulcredi/São Miguel',
                                        '274' =>    '274 - Money Plus Sociedade De Crédito Ao Microempreendedor E A Empresa De Pequeno Port',
                                        '276' =>    '276 - Senff S.A. - Crédito, Financiamento E Investimento',
                                        '278' =>    '278 - Genial Investimentos Corretora De Valores Mobiliários S.A.',
                                        '279' =>    '279 - Cooperativa De Credito Rural De Primavera Do Leste',
                                        '280' =>    '280 - Avista S.A. Crédito, Financiamento E Investimento',
                                        '281' =>    '281 - Cooperativa De Crédito Rural Coopavel',
                                        '283' =>    '283 - Rb Capital Investimentos Distribuidora De Títulos E Valores Mobiliários Limitada',
                                        '285' =>    '285 - Frente Corretora De Câmbio Ltda.',
                                        '286' =>    '286 - Cooperativa De Crédito Rural De Ouro Sulcredi/Ouro',
                                        '288' =>    '288 - Carol Distribuidora De Titulos E Valores Mobiliarios Ltda.',
                                        '289' =>    '289 - Decyseo Corretora De Cambio Ltda.',
                                        '290' =>    '290 - Pagseguro Internet S.A. - Pagbank',
                                        '292' =>    '292 - Bs2 Distribuidora De Títulos E Valores Mobiliários S.A.',
                                        '293' =>    '293 - Lastro Rdv Distribuidora De Títulos E Valores Mobiliários Ltda.',
                                        '296' =>    '296 - Vision S.A. Corretora De Cambio',
                                        '298' =>    "298 - Vip's Corretora De Câmbio Ltda.",
                                        '299' =>    '299 - Sorocred Crédito, Financiamento E Investimento S.A.',
                                        '300' =>    '300 - Banco De La Nacion Argentina',
                                        '301' =>    '301 - Bpp Instituição De Pagamento S.A.',
                                        '306' =>    '306 - Portopar Distribuidora De Titulos E Valores Mobiliarios Ltda.',
                                        '307' =>    '307 - Terra Investimentos Distribuidora De Títulos E Valores Mobiliários Ltda.',
                                        '309' =>    '309 - Cambionet Corretora De Câmbio Ltda.',
                                        '310' =>    '310 - Vortx Distribuidora De Titulos E Valores Mobiliarios Ltda.',
                                        '315' =>    '315 - Pi Distribuidora De Títulos E Valores Mobiliários S.A.',
                                        '318' =>    '318 - Banco Bmg S.A.',
                                        '319' =>    '319 - Om Distribuidora De Títulos E Valores Mobiliários Ltda',
                                        '320' =>    '320 - China Construction Bank (Brasil) Banco Múltiplo S.A.',
                                        '321' =>    '321 - Crefaz Sociedade De Crédito Ao Microempreendedor E A Empresa De Pequeno Porte Lt',
                                        '322' =>    '322 - Cooperativa De Crédito Rural De Abelardo Luz - Sulcredi/Crediluz',
                                        '323' =>    '323 - Mercado Pago',
                                        '325' =>    '325 - Órama Distribuidora De Títulos E Valores Mobiliários S.A.',
                                        '326' =>    '326 - Parati - Credito, Financiamento E Investimento S.A.',
                                        '329' =>    '329 - Qi Sociedade De Crédito Direto S.A.',
                                        '330' =>    '330 - Banco Bari De Investimentos E Financiamentos S/A',
                                        '331' =>    '331 - Fram Capital Distribuidora De Títulos E Valores Mobiliários S.A.',
                                        '332' =>    '332 - Acesso Soluções De Pagamento S.A.',
                                        '335' =>    '335 - Banco Digio S.A.',
                                        '336' =>    '336 - Banco C6 S.A - C6 Bank',
                                        '340' =>    '340 - Super Pagamentos E Administração De Meios Eletrônicos S.A.',
                                        '341' =>    '341 - Itaú Unibanco S.A.',
                                        '342' =>    '342 - Creditas Sociedade De Crédito Direto S.A.',
                                        '343' =>    '343 - Ffa Sociedade De Crédito Ao Microempreendedor E À Empresa De Pequeno Porte Ltda.',
                                        '348' =>    '348 - Banco Xp S.A.',
                                        '349' =>    '349 - Amaggi S.A. - Crédito, Financiamento E Investimento',
                                        '352' =>    '352 - Toro Corretora De Títulos E Valores Mobiliários Ltda',
                                        '354' =>    '354 - Necton Investimentos S.A. Corretora De Valores Mobiliários E Commodities',
                                        '355' =>    '355 - Ótimo Sociedade De Crédito Direto S.A.',
                                        '364' =>    '364 - Gerencianet Pagamentos Do Brasil Ltda',
                                        '365' =>    '365 - Solidus S.A. Corretora De Cambio E Valores Mobiliarios',
                                        '366' =>    '366 - Banco Société Générale Brasil S.A.',
                                        '367' =>    '367 - Vitreo Distribuidora De Títulos E Valores Mobiliários S.A.',
                                        '368' =>    '368 - Banco Carrefour',
                                        '370' =>    '370 - Banco Mizuho Do Brasil S.A.',
                                        '373' =>    '373 - Up.P Sociedade De Empréstimo Entre Pessoas S.A.',
                                        '376' =>    '376 - Banco J. P. Morgan S.A.',
                                        '380' =>    '380 - Picpay',
                                        '386' =>    '386 - Nu Financeira S.A. - Nubank',
                                        '389' =>    '389 - Banco Mercantil Do Brasil S.A.',
                                        '394' =>    '394 - Banco Bradesco Financiamentos S.A.',
                                        '399' =>    '399 - Kirton Bank S.A. - Banco Múltiplo',
                                        '412' =>    '412 - Banco Capital S.A.',
                                        '422' =>    '422 - Banco Safra S.A.',
                                        '426' =>    '426 - Banco Neon',
                                        '456' =>    '456 - Banco Mufg Brasil S.A.',
                                        '457' =>    '457 - UY3',
                                        '464' =>    '464 - Banco Sumitomo Mitsui Brasileiro S.A.',
                                        '473' =>    '473 - Banco Caixa Geral - Brasil S.A.',
                                        '477' =>    '477 - Citibank N.A.',
                                        '479' =>    '479 - Banco Itaubank S.A',
                                        '487' =>    '487 - Deutsche Bank S.A. - Banco Alemão',
                                        '488' =>    '488 - Jpmorgan Chase Bank',
                                        '492' =>    '492 - Ing Bank N.V.',
                                        '495' =>    '495 - Banco De La Provincia De Buenos Aires',
                                        '505' =>    '505 - Banco Credit Suisse (Brasil) S.A.',
                                        '531' =>    '531 - BMP MONEY PLUS',
                                        '545' =>    '545 - Senso Corretora De Cambio E Valores Mobiliarios S.A',
                                        '600' =>    '600 - Banco Luso Brasileiro S.A.',
                                        '604' =>    '604 - Banco Industrial Do Brasil S.A.',
                                        '610' =>    '610 - Banco Vr S.A.',
                                        '611' =>    '611 - Banco Paulista S.A.',
                                        '612' =>    '612 - Banco Guanabara S.A.',
                                        '613' =>    '613 - Omni Banco S.A.',
                                        '623' =>    '623 - Banco Pan S.A.',
                                        '626' =>    '626 - Banco Ficsa S.A.',
                                        '630' =>    '630 - Banco Smartbank S.A.',
                                        '633' =>    '633 - Banco Rendimento S.A.',
                                        '634' =>    '634 - Banco Triângulo S.A.',
                                        '637' =>    '637 - Banco Sofisa S.A.',
                                        '643' =>    '643 - Banco Pine S.A.',
                                        '644' =>    '644 - 321bank',
                                        '652' =>    '652 - Itaú Unibanco Holding S.A.',
                                        '653' =>    '653 - Banco Indusval S.A.',
                                        '654' =>    '654 - Banco A.J.Renner S.A.',
                                        '655' =>    '655 - Banco Votorantim S.A.',
                                        '707' =>    '707 - Banco Daycoval S.A.',
                                        '712' =>    '712 - Banco Ourinvest S.A.',
                                        '739' =>    '739 - Banco Cetelem S.A.',
                                        '741' =>    '741 - Banco Ribeirão Preto S.A.',
                                        '743' =>    '743 - Banco Semear S.A.',
                                        '745' =>    '745 - Banco Citibank S.A.',
                                        '746' =>    '746 - Banco Modal S.A.',
                                        '747' =>    '747 - Banco Rabobank International Brasil S.A.',
                                        '748' =>    '748 - Banco Cooperativo Sicredi S.A.',
                                        '751' =>    '751 - Scotiabank Brasil S.A. Banco Múltiplo',
                                        '752' =>    '752 - Banco Bnp Paribas Brasil S.A.',
                                        '753' =>    '753 - Novo Banco Continental S.A. - Banco Múltiplo',
                                        '754' =>    '754 - Banco Sistema S.A.',
                                        '755' =>    '755 - Bank Of America Merrill Lynch Banco Múltiplo S.A.',
                                        '756' =>    '756 - Banco Cooperativo Do Brasil S.A. - Bancoob',
                                        '757' =>    '757 - Banco Keb Hana Do Brasil S.A.',
                                        '935' =>    '935 - Facta Financeira S.A.'
                                    );

                                    /*
                                     * alterando db_select para <datalist>
                                     * criar funcao db_input_datalist() futuramente
                                     */
                                    $codBanco = isset($r90_banco) ? $r90_banco : '';
                                    $descBanco = isset($db_bancos[$codBanco]) ? $db_bancos[$codBanco] : '';

                                    /*funcao para bloquear o campo quando optar por excluir o registro*/
                                    $readonly = ($db_opcao == 3) ? 'readonly' : '';
                                    $disableDatalist = ($db_opcao == 3);
                                    ?>

                                    <!-- Input que vai exibir o nome e codigo do banco na tela, apenas para efeito visual-->
                                    <input list="<?= $disableDatalist ? '' : 'lista_bancos' ?>"
                                        id="banco_display"
                                        value="<?= $descBanco ?>"
                                        size="40"
                                        <?= $readonly ?>>

                                    <!-- Input oculto que vai salvar o codigo do banco no banco de dados-->
                                    <input type="hidden" name="r90_banco" id="r90_banco" value="<?= $codBanco ?>">

                                    <? if (!$disableDatalist) { ?>
                                        <datalist id="lista_bancos">
                                            <? foreach ($db_bancos as $codigo => $descricao) { ?>
                                                <option value="<?= $descricao ?>" data-codigo="<?= $codigo ?>"></option>
                                            <? } ?>
                                        </datalist>
                                    <? } ?>

                                    <? if ($db_opcao == 1 || $db_opcao == 2) { ?>
                                        <script>
                                            document.getElementById('banco_display').addEventListener('input', function() {
                                                let texto = this.value;
                                                let codigo = '';

                                                document.querySelectorAll('#lista_bancos option').forEach(function(opt) {
                                                    if (opt.value === texto) {
                                                        codigo = opt.getAttribute('data-codigo');
                                                    }
                                                });

                                                document.getElementById('r90_banco').value = codigo;
                                            });
                                        </script>
                                    <? } ?>
                                </td>
                            </tr>
                            <tr id="numcontrat" <?= $e991_rubricasesocial == '9253' ? '' : 'style="display: none;"' ?>>
                                <td colspan="5">
                                    <b>Numero do Contrato:</b>
                                    <?
                                    db_input('r90_numcontrat', 15, $Ir90_numcontrat, true, 'text', ($db_opcao == 1 ? 1 : 3), '');
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </fieldset>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center" height="5%">
                    <br>
                    <input name="acao" type="button" id="acao" value="Incluir" onClick="js_verificaAcao(this.value);">
                    <input name="novo" type="button" id="novo" value="Novo" onclick="js_novo();" disabled>
                    <br>
                </td>
            </tr>
            <tr>
                <td>
                    <fieldset>
                        <legend align="center">
                            <b>Lista Rubricas:</b>
                        </legend>
                        <table cellspacing="0" style="border:2px inset white;">
                            <thead id='cabListaRubricas'>
                                <th class="table_header" width="100px;">Rubrica</th>
                                <th class="table_header" width="170px;">Descrição</th>
                                <th class="table_header" width="80px;">Ano/Mês</th>
                                <th class="table_header" width="80px;">Quantidade</th>
                                <th class="table_header" width="80px;">Valor</th>
                                <th class="table_header" width="100px;">Instituição Bancária</th>
                                <th class="table_header" width="100px;">Número do Contrato</th>
                                <th class="table_header" width="50px;">&nbsp;</th>
                                <th class="table_header" width="50px;">&nbsp;</th>
                            </thead>
                            <tbody id="listaRubricas" style=" overflow:scroll; overflow-x:hidden; background-color:white">
                            </tbody>
                        </table>
                    </fieldset>
                </td>
            <tr>
                <td colspan="2" width="100%" valign="top" align="center" id="caixa_de_texto" height="15%" valign="top">
                </td>
            </tr>
        </table>
    </center>
</form>
<script>
    var sUrl = 'pes1_rhpessoalpontoRPC.php';
    var sTipoPonto = $F('ponto');

    /**
     * Variavel global para armazenar o status da rubrica
     * - true: pode ser inserida no ponto.
     * - false: não pode ser inserida no ponto.
     *
     * @var boolean lTestarRegraPonto
     * @access public
     */
    var lTestarRegraPonto;

    /**
     * Realiza uma consulta no RPC para cada vez que uma Rubrica é adicionada,
     * para verificar se a mesma possui alguma regra de lançamento.
     * - lTestarRegraPonto recebe true quando a rubrica pode ser adicionada e false quando não pode ser adicionada
     *
     * @access public
     * @return boolean lTestarRegraPonto.
     */
    function js_testarRegraPonto() {

        var aRubricas = [$F('r90_rubric')];
        var sTabela = "<?= $ponto ?>";
        var iMatricula = $F('r90_regist');

        var sUrlRPC = 'pes1_rhrubricas.RPC.php';

        var oParametros = Object();
        oParametros.sExecucao = 'testarRegistroPonto';
        oParametros.aRubricas = aRubricas;
        oParametros.sTipoPonto = sTabela;
        oParametros.iMatricula = iMatricula;

        var oAjax = new Ajax.Request(sUrlRPC, {
            method: 'post',
            asynchronous: false,
            parameters: 'json=' + Object.toJSON(oParametros),
            onComplete: js_retornoTestarRegraPonto
        });

        return lTestarRegraPonto;
    }

    /**
     * Trata o retorno da função js_testarRegraPonto
     * - se for somente aviso, exibe um alert com a mensagem solicitando se deseja adicionar a rubrica ou não
     * - se for bloqueio não permite adicionar a rubrica
     * - lTestarRegraPonto recebe true quando a rubrica pode ser adicionada e false quando não pode ser adicionada ao ponto
     *
     * @param object oRetorno.
     * @access public
     */
    function js_retornoTestarRegraPonto(oRetorno) {

        lTestarRegraPonto = true;

        var oRetorno = eval("(" + oRetorno.responseText + ")");
        var sMensagem = oRetorno.sMensagem.urlDecode().replace(/\\n/g, "\n");

        /**
         * Erro no RPC
         */
        if (oRetorno.iStatus > 1) {

            alert(sMensagem);
            return false;
        }

        /**
         * Se haver uma mensagem de bloqueio, exibe a mensagem para o usuario a mensgem e lTestarRegraPonto
         * recebe o valor false, para a rubrica não ser adicionada ao ponto
         */
        if (oRetorno.sMensagensBloqueio != '') {

            lTestarRegraPonto = false;
            alert(oRetorno.sMensagensBloqueio.urlDecode().replace(/\n/g, "\n"));
            return false;
        }

        /**
         * Se haver uma mensagem de aviso, exibe a mensagem para o usuario perguntando
         * se a rubrica deve ser adicionada ao ponto ou não.
         * - lTestarRegraPonto recebe false se o usuario clicar em cancelar
         */
        if (oRetorno.sMensagensAviso != '') {

            lConfirmarAviso = confirm(oRetorno.sMensagensAviso.urlDecode().replace(/\n/g, "\n"));

            /**
             * Clicou em cancelar
             * - Nao permite adicionar ao ponto
             */
            if (!lConfirmarAviso) {
                lTestarRegraPonto = false;
            }
        }
    }

    function js_novo() {
        js_limpaCampos();
        $('acao').value = 'Incluir';
    }

    function js_verificaAcao(sAcao) {

        if (sAcao == 'Incluir' || sAcao == 'Alterar') {
            if (!js_testarRegraPonto()) {
                return false;
            }
        }

        if (sAcao == 'Incluir') {
            js_validaRubrica();
        } else if (sAcao == 'Alterar') {
            js_alterarRubrica(false);
        } else if (sAcao == 'Excluir') {
            js_excluirRubrica();
        }

    }

    function js_getDadosTela() {

        var oDadosRubrica = new Object();

        oDadosRubrica.r90_anousu = $F('r90_anousu');
        oDadosRubrica.r90_mesusu = $F('r90_mesusu');
        oDadosRubrica.r90_regist = $F('r90_regist');
        oDadosRubrica.r90_rubric = $F('r90_rubric');
        oDadosRubrica.r90_banco = $F('r90_banco');
        oDadosRubrica.r90_numcontrat = $F('r90_numcontrat');
        oDadosRubrica.r90_valor = $F('r90_valor');
        oDadosRubrica.r90_quant = $F('r90_quant');
        oDadosRubrica.r90_lotac = $F('r90_lotac');
        oDadosRubrica.r90_datlim = $F('r90_datlim');

        return oDadosRubrica;

    }

    function js_consultaRubricas() {

        js_divCarregando('Consultando Rubricas...', 'msgBox');

        var sQuery = 'sMethod=consultaRubricas';
        sQuery += '&sTipoPonto=' + sTipoPonto;
        sQuery += '&iMatric=' + $F('r90_regist');
        sQuery += '&iAnoUsu=' + $F('r90_anousu');
        sQuery += '&iMesUsu=' + $F('r90_mesusu');
        var oAjax = new Ajax.Request(sUrl, {
            method: 'post',
            parameters: sQuery,
            onComplete: js_retornoConsultaRubricas
        });

    }


    function js_retornoConsultaRubricas(oAjax) {

        js_removeObj("msgBox");

        var aRetorno = eval("(" + oAjax.responseText + ")");
        var sExpReg = new RegExp('\\\\n', 'g');


        if (aRetorno.lErro) {
            alert(aRetorno.sMsg.urlDecode().replace(sExpReg, '\n'));
            return false;
        }

        js_carregaGridRubricas(aRetorno.aRubricas)

    }


    function js_carregaGridRubricas(aRubricas) {

        var iLinhasRubricas = aRubricas.length;

        if (iLinhasRubricas == 0) {
            var sLinhaGrid = '<tr>';
            sLinhaGrid += '  <td colspan="8" class="linhagrid" width="700px;" >Nenhum registro encontrado!</td>';
            sLinhaGrid += '<tr>';
            sLinhaGrid += '<tr>';
            sLinhaGrid += '  <td style="height:100%">&nbsp;</td>';
            sLinhaGrid += '<tr>';
            $('listaRubricas').innerHTML = sLinhaGrid;
            return false;
        }

        var sLinhasRubricas = '';

        for (var iInd = 0; iInd < iLinhasRubricas; iInd++) {

            sLinhasRubricas += '<tr id="linha' + aRubricas[iInd].r90_rubric.urlDecode() + '">';
            sLinhasRubricas += '  <td style="text-align:center" class="linhagrid" nowrap>' + aRubricas[iInd].r90_rubric.urlDecode() + '</td>';
            sLinhasRubricas += '  <td style="text-align:left"   class="linhagrid" nowrap>' + aRubricas[iInd].rh27_descr.urlDecode() + '&nbsp;</td>';
            sLinhasRubricas += '  <td style="text-align:center" class="linhagrid" nowrap>' + aRubricas[iInd].r90_datlim.urlDecode() + '&nbsp;</td>';
            sLinhasRubricas += '  <td style="text-align:center" class="linhagrid" nowrap>' + aRubricas[iInd].r90_quant.urlDecode() + '&nbsp;</td>';
            sLinhasRubricas += '  <td style="text-align:right"  class="linhagrid" nowrap>' + js_formatar(aRubricas[iInd].r90_valor.urlDecode(), 'f') + '&nbsp;</td>';
            sLinhasRubricas += '  <td style="text-align:center" class="linhagrid" nowrap>' + aRubricas[iInd].r90_banco.urlDecode() + '</td>';
            sLinhasRubricas += '  <td style="text-align:center" class="linhagrid" nowrap>' + aRubricas[iInd].r90_numcontrat.urlDecode() + '</td>';
            sLinhasRubricas += '  <td class="linhagrid">';
            sLinhasRubricas += '    <input type="button" name="alterar" value="Alterar" onClick="js_telaAlterarExcluir(\'linha' + aRubricas[iInd].r90_rubric.urlDecode() + '\',\'Alterar\')">';
            sLinhasRubricas += '  </td>';
            sLinhasRubricas += '  <td class="linhagrid">';
            sLinhasRubricas += '    <input type="button" name="excluir" value="Excluir" onClick="js_telaAlterarExcluir(\'linha' + aRubricas[iInd].r90_rubric.urlDecode() + '\',\'Excluir\')">';
            sLinhasRubricas += "    <input type='hidden' id='obj" + aRubricas[iInd].r90_rubric.urlDecode() + "'  value='" + JSON.stringify(aRubricas[iInd]) + "'";
            sLinhasRubricas += '  </td>';
            sLinhasRubricas += '</tr>';

        }

        // sLinhasRubricas += '<tr>';
        // sLinhasRubricas += '  <td style="height:100%">&nbsp;</td>';
        // sLinhasRubricas += '<tr>';

        $('listaRubricas').innerHTML = sLinhasRubricas;

    }

    function js_telaAlterarExcluir(sId, sAcao) {

        var doc = document.form1;
        var sIdObj = sId.replace('linha', 'obj');
        var oDadosRubric = JSON.parse($(sIdObj).value);

        doc.r90_rubric.value = oDadosRubric.r90_rubric;
        doc.r90_banco.value = oDadosRubric.r90_banco;
        doc.r90_numcontrat.value = oDadosRubric.r90_numcontrat;
        doc.rh27_descr.value = oDadosRubric.rh27_descr;
        doc.rh27_limdat.value = oDadosRubric.rh27_limdat;
        doc.rh27_tipo.value = oDadosRubric.rh27_tipo;
        doc.r90_datlim.value = oDadosRubric.r90_datlim;
        doc.r90_quant.value = oDadosRubric.r90_quant;
        doc.r90_valor.value = oDadosRubric.r90_valor;

        if ((oDadosRubric.r90_banco != '' || oDadosRubric.r90_banco != '000') && oDadosRubric.r90_numcontrat != '') {
            js_changeTipo('9253');
        }

        doc.r90_rubric.disabled = true;
        doc.novo.disabled = false;

        $('ancoraDisable').style.display = '';
        $('ancoraEnable').style.display = 'none';


        if (sAcao == 'Excluir') {
            doc.r90_quant.disabled = true;
            doc.r90_valor.disabled = true;
            doc.r90_datlim.disabled = true;
            doc.r90_banco.disabled = true;
            doc.r90_numcontrat.disabled = true;
        }

        $(sId).style.display = 'none';
        doc.acao.value = sAcao;

        $$("input[name='alterar'],input[name='excluir']").each(function(elem) {
            elem.disabled = true
        });

        if ($F('rh27_limdat') == 't') {
            js_desabilita(false);
        } else {
            js_desabilita(true);
        }

    }

    function js_validaRubrica() {

        if (js_verificaCampos()) {

            var oDadosRubrica = js_getDadosTela();

            js_divCarregando('Validando Rubricas...', 'msgBox');

            var sQuery = 'sMethod=validarRubricas';
            sQuery += '&sTipoPonto=' + sTipoPonto;
            sQuery += '&oDadosRubrica=' + JSON.stringify(oDadosRubrica);
            var oAjax = new Ajax.Request(sUrl, {
                method: 'post',
                parameters: sQuery,
                onComplete: js_retornoValidaInclusao
            });

        }

    }

    function js_retornoValidaInclusao(oAjax) {

        js_removeObj("msgBox");

        var aRetorno = eval("(" + oAjax.responseText + ")");
        var sExpReg = new RegExp('\\\\n', 'g');


        if (aRetorno.lErro) {
            alert(aRetorno.sMsg.urlDecode().replace(sExpReg, '\n'));
            return false;
        } else {

            if (aRetorno.lExiste) {

                var sMsgConfirm = "Rubrica " + $F('r90_rubric') + " " + $F('rh27_descr') + " já cadastrada para a matrícula ";
                sMsgConfirm += $F('r90_regist') + " " + $F('z01_nome') + ".\n\nSomar com valor e quantidade informados?";
                sMsgConfirm += "\n\nOK para somar e CANCELAR para substituir valores.";

                if (confirm(sMsgConfirm)) {
                    js_alterarRubrica(true);
                } else {
                    js_alterarRubrica(false);
                }
            } else {
                js_incluirRubricas(false);
            }

        }

    }


    function js_incluirRubricas() {

        if (js_verificaCampos()) {

            var oDadosRubrica = js_getDadosTela();

            js_divCarregando('Incluindo Rubricas...', 'msgBox');

            var sQuery = 'sMethod=incluirRubricas';
            sQuery += '&sTipoPonto=' + sTipoPonto;
            sQuery += '&oDadosRubrica=' + JSON.stringify(oDadosRubrica);
            var oAjax = new Ajax.Request(sUrl, {
                method: 'post',
                parameters: sQuery,
                onComplete: js_retornoInclusaoRubricas
            });

            js_changeTipo(0);
        }

    }



    function js_retornoInclusaoRubricas(oAjax) {

        js_removeObj("msgBox");

        var aRetorno = eval("(" + oAjax.responseText + ")");
        var sExpReg = new RegExp('\\\\n', 'g');


        if (aRetorno.lErro) {
            alert(aRetorno.sMsg.urlDecode().replace(sExpReg, '\n'));
            return false;
        } else {

            alert('Inclusão feita com sucesso!');
            js_validaRepasse(true, false);

        }
    }


    function js_repassarValores() {

        if (js_verificaCampos()) {

            var oDadosPonto = js_getDadosTela();

            js_divCarregando('Repassando Valores...', 'msgBox');

            var sQuery = 'sMethod=repassarValores';
            sQuery += '&sTipoPonto=' + sTipoPonto;
            sQuery += '&oDadosRubrica=' + JSON.stringify(oDadosPonto);
            sQuery += '&dtDataAdm=' + document.form1.data_de_admissao.value;
            var oAjax = new Ajax.Request(sUrl, {
                method: 'post',
                parameters: sQuery,
                onComplete: js_retornoRepasseValores
            });
        }

    }

    function js_retornoRepasseValores(oAjax) {

        js_removeObj("msgBox");

        var aRetorno = eval("(" + oAjax.responseText + ")");
        var sExpReg = new RegExp('\\\\n', 'g');


        if (aRetorno.lErro) {
            alert(aRetorno.sMsg.urlDecode().replace(sExpReg, '\n'));
            return false;
        } else {

            alert('Repasse concluído com sucesso!');

            if (sTipoPonto == 'fx') {
                CurrentWindow.corpo.iframe_rhpontosalario.js_consultaRubricas();
            } else if (sTipoPonto == 'fs') {
                CurrentWindow.corpo.iframe_rhpontofixo.js_consultaRubricas();
            }

            js_limpaCampos();
        }

    }


    function js_limpaCampos() {

        var doc = document.form1;

        doc.r90_rubric.value = '';
        doc.r90_banco.value = '';
        doc.r90_numcontrat.value = '';
        doc.r90_valor.value = '';
        doc.rh27_descr.value = '';
        doc.r90_quant.value = '';
        doc.r90_datlim.value = '';
        doc.rh27_limdat.value = '';
        doc.rh27_tipo.value = '';

        doc.r90_rubric.disabled = false;
        doc.r90_quant.disabled = false;
        doc.r90_valor.disabled = false;
        doc.r90_datlim.disabled = false;

        doc.novo.disabled = true;

        $('ancoraDisable').style.display = 'none';
        $('ancoraEnable').style.display = '';

        $$("input[name='alterar'],input[name='excluir']").each(function(elem) {
            elem.disabled = false
        });
        doc.acao.value = 'Incluir';

        js_consultaRubricas();
        js_desabilita(true);
        js_changeTipo(0);
    }


    function js_alterarRubrica(lSoma) {

        if (js_verificaCampos()) {

            var oDadosRubrica = js_getDadosTela();

            js_divCarregando('Alterando Rubrica...', 'msgBox');

            var sQuery = 'sMethod=alterarRubricas';
            sQuery += '&sTipoPonto=' + sTipoPonto;
            sQuery += '&oDadosRubrica=' + JSON.stringify(oDadosRubrica);
            sQuery += '&lSoma=' + lSoma;
            var oAjax = new Ajax.Request(sUrl, {
                method: 'post',
                parameters: sQuery,
                onComplete: js_retornoAlteracaoRubricas
            });
        }

    }

    function js_retornoAlteracaoRubricas(oAjax) {

        js_removeObj("msgBox");

        var aRetorno = eval("(" + oAjax.responseText + ")");
        var sExpReg = new RegExp('\\\\n', 'g');


        if (aRetorno.lErro) {
            alert(aRetorno.sMsg.urlDecode().replace(sExpReg, '\n'));
            return false;
        } else {

            alert('Alteração feita com sucesso!');
            js_validaRepasse(aRetorno.lExisteValRepasse, false);

        }
    }

    function js_validaRepasse(lRepasse, lExclusao) {


        if ((sTipoPonto == 'fx' || sTipoPonto == 'fs') && lRepasse) {

            if (sTipoPonto == 'fx') {
                var sDescrTipoPonto = 'Ponto de Salário';
            } else {
                var sDescrTipoPonto = 'Ponto Fixo';
            }

            if (lExclusao) {
                var sMsgConfirm = 'Deseja repassar exclusão para ' + sDescrTipoPonto + ' ?';
            } else {
                var sMsgConfirm = 'Deseja repassar para ' + sDescrTipoPonto + ' ?';
            }

            if (sTipoPonto == 'fx') {

                if (confirm(sMsgConfirm)) {
                    if (lExclusao) {
                        js_repassarExclusao();
                    } else {
                        js_repassarValores();
                    }
                } else {
                    js_limpaCampos();
                }

            } else {

                if ($F('rh27_limdat') == 't' || $F('rh27_tipo') == 1) {

                    if (confirm(sMsgConfirm)) {
                        if (lExclusao) {
                            js_repassarExclusao();
                        } else {
                            js_repassarValores();
                        }
                    } else {
                        js_limpaCampos();
                    }
                } else {
                    js_limpaCampos();
                }
            }
        } else {
            js_limpaCampos();
        }

    }

    function js_excluirRubrica(sRubric) {

        var oDadosRubrica = js_getDadosTela();

        js_divCarregando('Excluindo Rubrica...', 'msgBox');

        var sQuery = 'sMethod=excluirRubricas';
        sQuery += '&sTipoPonto=' + sTipoPonto;
        sQuery += '&oDadosRubrica=' + JSON.stringify(oDadosRubrica);
        var oAjax = new Ajax.Request(sUrl, {
            method: 'post',
            parameters: sQuery,
            onComplete: js_retornoExclusaoRubricas
        });
    }

    function js_retornoExclusaoRubricas(oAjax) {

        js_removeObj("msgBox");

        var aRetorno = eval("(" + oAjax.responseText + ")");
        var sExpReg = new RegExp('\\\\n', 'g');


        if (aRetorno.lErro) {
            alert(aRetorno.sMsg.urlDecode().replace(sExpReg, '\n'));
            return false;
        } else {
            alert('Exclusão feita com sucesso!');
            js_validaRepasse(aRetorno.lExisteValRepasse, true);
        }

    }


    function js_repassarExclusao() {

        var oDadosRubrica = js_getDadosTela();

        if (sTipoPonto == 'fx') {
            var sValorTipoPonto = 'fs';
        } else if (sTipoPonto == 'fs') {
            var sValorTipoPonto = 'fx';
        } else {
            alert('Tipo de Ponto Inválido!')
            return false;
        }

        js_divCarregando('Excluindo Rubrica...', 'msgBox');

        var sQuery = 'sMethod=excluirRubricas';
        sQuery += '&sTipoPonto=' + sValorTipoPonto;
        sQuery += '&oDadosRubrica=' + JSON.stringify(oDadosRubrica);
        var oAjax = new Ajax.Request(sUrl, {
            method: 'post',
            parameters: sQuery,
            onComplete: js_retornoRepasseExclusao
        });
    }


    function js_retornoRepasseExclusao(oAjax) {

        js_removeObj("msgBox");

        var aRetorno = eval("(" + oAjax.responseText + ")");
        var sExpReg = new RegExp('\\\\n', 'g');

        if (aRetorno.lErro) {
            alert(aRetorno.sMsg.urlDecode().replace(sExpReg, '\n'));
            return false;
        } else {

            alert('Repasse feito com sucesso!');

            if (sTipoPonto == 'fx') {
                CurrentWindow.corpo.iframe_rhpontosalario.js_consultaRubricas();
            } else if (sTipoPonto == 'fs') {
                CurrentWindow.corpo.iframe_rhpontofixo.js_consultaRubricas();
            }

            js_limpaCampos();
        }

    }


    function js_rubricasAutomaticas() {

        js_divCarregando('Gerando Rubricas Automáticas...', 'msgBox');

        var sQuery = 'sMethod=rubricasAutomaticas';
        sQuery += '&sTipoPonto=' + sTipoPonto;
        sQuery += '&iMatric=' + $F('r90_regist');
        sQuery += '&iAnoUsu=' + $F('r90_anousu');
        sQuery += '&iMesUsu=' + $F('r90_mesusu');
        var oAjax = new Ajax.Request(sUrl, {
            method: 'post',
            parameters: sQuery,
            onComplete: js_retornoRubricasAutomaticas
        });

    }

    function js_retornoRubricasAutomaticas(oAjax) {

        js_removeObj("msgBox");

        var aRetorno = eval("(" + oAjax.responseText + ")");
        var sExpReg = new RegExp('\\\\n', 'g');

        if (aRetorno.lErro) {

            alert(aRetorno.sMsg.urlDecode().replace(sExpReg, '\n'));
            return false;

        } else {

            var iLinhasAutomaticas = aRetorno.aRubricas.length;
            var iLinhasCadastradas = aRetorno.aRubricasCadastradas.length;

            var aListaRubricas = new Array();

            for (var iIndX = 0; iIndX < iLinhasAutomaticas; iIndX++) {

                aListaRubricas.push(aRetorno.aRubricas[iIndX]);

                for (var iIndY = 0; iIndY < iLinhasCadastradas; iIndY++) {
                    if (aRetorno.aRubricas[iIndX].r73_rubric == aRetorno.aRubricasCadastradas[iIndY].r90_rubric) {
                        if (!confirm("Rubrica " + aRetorno.aRubricas[iIndX].r73_rubric + " já cadastrada,'Cancelar' para manter ou 'OK' para substituir.")) {
                            aListaRubricas.reverse().shift();
                        }
                    }
                }

            }

            if (sTipoPonto == 'fx') {
                var sDescrTipoPonto = 'Ponto de Salário';
            } else {
                var sDescrTipoPonto = 'Ponto Fixo';
            }

            if (aListaRubricas.length > 0) {
                if (confirm('Deseja repassar para ' + sDescrTipoPonto + ' ?')) {
                    js_incluirRubricasAutomaticas(aListaRubricas, true);
                } else {
                    js_incluirRubricasAutomaticas(aListaRubricas, false);
                }
            }

        }
    }

    function js_incluirRubricasAutomaticas(aListaRubricas, lRepasse) {
        console.log(aListaRubricas);

        js_divCarregando('Incluindo Rubricas Automáticas...', 'msgBox');

        var sQuery = 'sMethod=incluirRubricasAutomaticas';
        sQuery += '&sTipoPonto=' + sTipoPonto;
        sQuery += '&iMatric=' + $F('r90_regist');
        sQuery += '&iAnoUsu=' + $F('r90_anousu');
        sQuery += '&iMesUsu=' + $F('r90_mesusu');
        sQuery += '&iLotac=' + $F('r90_lotac');
        sQuery += '&lRepasse=' + lRepasse;
        sQuery += '&dtDataAdm=' + document.form1.data_de_admissao.value;
        sQuery += '&aObjListaRubricas=' + JSON.stringify(aListaRubricas);

        var oAjax = new Ajax.Request(sUrl, {
            method: 'post',
            parameters: sQuery,
            onComplete: js_retornoInclusaoRubricasAutomaticas
        });

    }

    function js_retornoInclusaoRubricasAutomaticas(oAjax) {

        js_removeObj("msgBox");

        var aRetorno = eval("(" + oAjax.responseText + ")");
        var sExpReg = new RegExp('\\\\n', 'g');

        if (aRetorno.lErro) {
            alert(aRetorno.sMsg.urlDecode().replace(sExpReg, '\n'));
            return false;
        } else {

            alert('Rubricas automáticas incluídas com sucesso!');

            if (sTipoPonto == 'fx') {
                CurrentWindow.corpo.iframe_rhpontosalario.js_consultaRubricas();
            } else if (sTipoPonto == 'fs') {
                CurrentWindow.corpo.iframe_rhpontofixo.js_consultaRubricas();
            }

            js_limpaCampos();
        }

    }

    function js_calculaDataLimit() {

        var doc = document.form1;
        var iQuant = new Number(doc.r90_quant.value);

        if (doc.rh27_presta.value == 't' && doc.rh27_limdat.value == 't') {

            var iMesAtu = new Number(doc.r90_mesusu.value);
            var iAnoLimit = new Number(doc.r90_anousu.value);
            var iMesLimit = iMesAtu + (iQuant - 1);

            while (iMesLimit > 12) {
                iMesLimit -= 12;
                iAnoLimit++;
            }

            if (iMesLimit.toString().length < 2) {
                iMesLimit = '0' + iMesLimit;
            }

            doc.r90_datlim.value = iAnoLimit + '/' + iMesLimit;

        }


        doc.r90_valor.select();
        doc.r90_valor.focus();

    }


    function js_calculaQuant(sDataLimit) {

        var doc = document.form1;
        var aDataLimit = sDataLimit.split('/');
        var iAnoLimit = new Number(aDataLimit[0]);
        var iMesLimit = new Number(aDataLimit[1]);
        var iAnoAtu = new Number(doc.r90_anousu.value);
        var iMesAtu = new Number(doc.r90_mesusu.value);

        if (doc.rh27_presta.value == 't' && doc.rh27_limdat.value == 't') {

            var iQuant = new Number(0);

            if (iAnoLimit > iAnoAtu) {

                while (iAnoLimit > (iAnoAtu + 1)) {
                    iQuant += 12;
                    --iAnoLimit;
                }

                var iMesRest = new Number(12 - iMesAtu);

                iQuant += iMesRest + iMesLimit;

            } else {
                iQuant += iMesLimit - iMesAtu;
            }

            doc.r90_quant.value = iQuant + 1;

        }
    }


    function js_verificaCampos() {

        var doc = document.form1;
        if (doc.r90_regist.value == "") {
            alert("Código do funcionário não informado");
            doc.r90_regist.focus();
            return false;
        } else if (doc.r90_lotac.value == "") {
            alert("Lotação do funcionário não informada");
            doc.r90_lotac.focus();
            return false;
        } else if (doc.r90_rubric.value == "") {
            alert("Rubrica não informada");
            doc.r90_rubric.focus();
            return false;
        } else if ((doc.r90_quant.value == "" || doc.r90_quant.value == "0") && (doc.rh27_form.value == "T" || doc.rh27_form.value == "t")) {
            alert("Quantidade não informada");
            doc.r90_quant.select();
            doc.r90_quant.focus();
            return false;
        } else if (doc.r29_tpp && doc.r29_tpp.value == "") {
            alert("Tipo não informado");
            doc.r29_tpp.focus();
            return false
        } else if ((doc.r90_valor.value == "" || doc.r90_valor.value == "0") && (doc.rh27_form.value == "F" || doc.rh27_form.value == "f")) {
            alert("Valor não informado");
            doc.r90_valor.select();
            doc.r90_valor.focus();
            return false;
        } else if (doc.e991_rubricasesocial.value == "9253" && (doc.r90_banco.value == '' || doc.r90_banco.value == '000')) {
            alert("Instituição Bancária não informada");
            doc.r90_rubric.focus();
            return false;
        } else if (doc.e991_rubricasesocial.value == "9253" && doc.r90_numcontrat.value == '') {
            alert("Numero do contrato não informado");
            doc.r90_rubric.focus();
            return false;
        }


        return js_verificaposicoes(doc.r90_datlim.value, "true");

        if (doc.r90_quant.value == "") {
            doc.r90_quant.value = 0;
        }

        if (doc.r90_valor.value == "") {
            doc.r90_valor.value = 0;
        }

        return true;

    }


    function js_submita() {
        location.href = "pes1_pontofx001.php?r90_anousu=" + document.form1.r90_anousu.value + "&r90_mesusu=" + document.form1.r90_mesusu.value + "&r90_regist=" + document.form1.r90_regist.value + "&ponto=" + document.form1.ponto.value;
    }

    // Função para tornar ou não o campo datlim READONLY.
    function js_desabilita(TrueORFalse) {

        var sAcao = $F('acao');
        var doc = document.form1;

        if (doc.r90_regist.value != "") {
            if (TrueORFalse == true || sAcao == 'Excluir') {
                if (sAcao != "Excluir") {
                    doc.r90_datlim.value = "";
                }
                doc.r90_datlim.readOnly = true;
                doc.r90_datlim.style.backgroundColor = "#DEB887";
                if (doc.r90_rubric.value != "") {
                    doc.r90_quant.select();
                    doc.r90_quant.focus();
                } else {
                    doc.r90_rubric.select();
                    doc.r90_rubric.focus();
                }
            } else {
                if (doc.r90_rubric.value != "") {
                    doc.r90_datlim.readOnly = false;
                    doc.r90_datlim.style.backgroundColor = "";
                    doc.r90_datlim.select();
                    doc.r90_datlim.focus();
                }
            }
        } else {
            doc.r90_regist.select();
            doc.r90_regist.focus();
        }

    }

    function js_verificaposicoes(valor, TorF) {

        var expr = new RegExp("[^0-9]+");
        localbarra = valor.search("/");
        erro = 0;
        errm = "";
        if (localbarra == -1) {
            if (valor.match(expr)) {
                erro++;
            } else if (TorF == "true" && document.form1.r90_datlim.readOnly == false) {
                erro++;
            }
        } else {
            ano = valor.substr(0, 4);
            mes = valor.substr(5, 2);
            anoi = new Number(ano);
            mesi = new Number(mes);
            anot = new Number(document.form1.r90_anousu.value);
            mest = new Number(document.form1.r90_mesusu.value);

            if (ano.match(expr)) {
                erro++;
            } else if (mes.match(expr)) {
                erro++;
            } else if (anoi < anot || (anoi <= anot && mesi < mest)) {
                if (mesi > 1 || anoi < anot || TorF == 'true') {
                    errm = "\nAno e mês devem ser maior ou igual ao corrente da folha.";
                    erro++;
                }
            } else if (mesi > 12) {
                errm = "\nMês inexistente.";
                erro++;
            } else if (TorF == 'true' && mes == 0) {
                errm = "\nMês não informado.";
                erro++;
            }
        }

        if (erro > 0 || (document.form1.rh27_limdat.value == 't' && document.form1.r90_datlim.value == "")) {
            alert("Campo Ano/mês deve ser preenchido com números e uma '/' no seguinte formato (aaaa/mm)! " + errm);
            document.form1.r90_datlim.select();
            document.form1.r90_datlim.focus();
            return false;
        }

        //   return false;
        return true;

    }

    function js_mascaradata(valor) {

        total = valor.length;
        if (total > 0) {
            digit = valor.substr(total - 1, 1);
            if (digit != "/") {
                if (total == 4) {
                    valor += "/";
                }
            }
        }

        document.form1.r90_datlim.value = valor;
        return js_verificaposicoes(valor, 'false');

    }

    function js_pesquisar90_regist(mostra) {
        if (mostra == true) {
            js_OpenJanelaIframe('', 'db_iframe_rhpessoal', 'func_rhpessoal.php?testarescisao=<?= ($ponto == "fs" ? "raf" : ($ponto == "fr" ? "fa" : "ra")) ?>&funcao_js=parent.js_mostrapessoal1|rh01_regist|z01_nome&instit=<?= (db_getsession("DB_instit")) ?>&chave_r01_mesusu=' + document.form1.r90_mesusu.value + '&chave_r01_anousu' + document.form1.r90_anousu.value, 'Pesquisa', true);
        } else {
            if (document.form1.r90_regist.value != '') {
                js_OpenJanelaIframe('', 'db_iframe_rhpessoal', 'func_rhpessoal.php?testarescisao=<?= ($ponto == "fs" ? "raf" : ($ponto == "fr" ? "fa" : "ra")) ?>&pesquisa_chave=' + document.form1.r90_regist.value + '&funcao_js=parent.js_mostrapessoal&instit=<?= (db_getsession("DB_instit")) ?>', 'Pesquisa', false);
            } else {
                document.form1.z01_nome.value = '';
                location.href = "pes1_pontofx001.php?ponto=" + document.form1.ponto.value;
            }
        }
    }

    function js_mostrapessoal(chave, erro) {
        document.form1.z01_nome.value = chave;
        if (erro == true) {
            document.form1.r90_regist.focus();
            document.form1.r90_regist.value = '';
        } else {
            js_submita();
        }
    }

    function js_mostrapessoal1(chave1, chave2) {
        document.form1.r90_regist.value = chave1;
        document.form1.z01_nome.value = chave2;
        db_iframe_rhpessoal.hide();
        js_submita();
    }

    function js_getDadosPadroes() {

        var sUrl = 'pes1_rhrubricas.RPC.php';
        var oParametros = new Object();
        var msgDiv = "Pesquisando dados padrão da rubrica. Aguarde...";

        oParametros.sExecucao = 'BuscaPadroesRubrica';
        oParametros.sCodigoRubrica = $F('r90_rubric');

        js_divCarregando(msgDiv, 'msgBox');

        var oAjax = new Ajax.Request(
            sUrl, {
                method: 'post',
                parameters: 'json=' + Object.toJSON(oParametros),
                onComplete: js_retornoDadosPadroes
            }
        );

    }

    function js_retornoDadosPadroes(oAjax) {

        js_removeObj('msgBox');

        var oRetorno = eval("(" + oAjax.responseText + ")");

        if (oRetorno.iStatus == 1) {

            $('r90_quant').value = oRetorno.nQuantidadePadrao;
            $('r90_valor').value = oRetorno.nValorPadrao;

        } else {
            alert(oRetorno.sMensagem.urlDecode());
            $('r90_rubric').value = '';
        }

    }

    function js_pesquisar90_rubric(mostra) {
        if (mostra == true) {
            js_OpenJanelaIframe('', 'db_iframe_rhrubricas', 'func_rhrubricascadserv.php?funcao_js=parent.js_mostrarubricas1|rh27_rubric|rh27_descr|rh27_limdat|formula|rh27_obs|rh27_presta|rh27_tipo|e991_rubricasesocial&instit=<?= (db_getsession("DB_instit")) ?>', 'Pesquisa', true);
        } else {
            if (document.form1.r90_rubric.value != '') {
                quantcaracteres = document.form1.r90_rubric.value.length;
                for (i = quantcaracteres; i < 4; i++) {
                    document.form1.r90_rubric.value = "0" + document.form1.r90_rubric.value;
                }
                js_OpenJanelaIframe('', 'db_iframe_rhrubricas', 'func_rhrubricascadserv.php?pesquisa_chave=' + document.form1.r90_rubric.value + '&funcao_js=parent.js_mostrarubricas&instit=<?= (db_getsession("DB_instit")) ?>', 'Pesquisa', false);
            } else {
                document.form1.rh27_descr.value = '';
                document.form1.rh27_form.value = '';
                document.form1.r90_rubric.value = '';
                document.form1.r90_valor.value = '0';
                document.form1.r90_quant.value = '0';
                document.getElementById('caixa_de_texto').innerHTML = "";
                js_desabilita(true);
            }
        }
    }

    function js_mostrarubricas(chave, chave2, chave3, chave4, chave5, chave6, chave7, erro) {

        document.form1.rh27_descr.value = chave;
        document.form1.rh27_limdat.value = chave2;
        document.form1.rh27_tipo.value = chave6;
        document.form1.e991_rubricasesocial.value = chave7;

        js_changeTipo(chave7);

        if (erro == true) {
            document.getElementById('caixa_de_texto').innerHTML = "";
            document.form1.rh27_form.value = '';
            document.form1.r90_rubric.value = '';
            document.form1.r90_rubric.focus();
        } else {
            document.form1.rh27_presta.value = chave5;
            document.getElementById('caixa_de_texto').innerHTML = "<font color='red'><b>" + chave4 + "</b></font>";
            document.form1.rh27_form.value = chave3;
        }
        if (chave2 == 'f' || chave2 == '') {
            js_desabilita(true);
        } else {
            js_desabilita(false);
        }

        js_getDadosPadroes();
    }

    function js_mostrarubricas1(chave1, chave2, chave3, chave4, chave5, chave6, chave7, chave8) {
        document.form1.r90_rubric.value = chave1;
        document.form1.rh27_descr.value = chave2;
        document.form1.rh27_form.value = chave4;
        document.form1.rh27_presta.value = chave6;
        document.form1.rh27_tipo.value = chave7;
        document.getElementById('caixa_de_texto').innerHTML = "<font color='red'><b>" + chave5 + "</b></font>";
        document.form1.rh27_limdat.value = chave3;
        document.form1.e991_rubricasesocial.value = chave8;

        js_changeTipo(chave8);

        if (chave3 == 'f' || chave3 == "") {
            js_desabilita(true);
        } else {
            js_desabilita(false);
        }
        db_iframe_rhrubricas.hide();

        js_getDadosPadroes();
    }

    function js_changeTipo(e991_rubricasesocial) {
        var banco = document.getElementById('banco');
        var numcontrat = document.getElementById('numcontrat');
        if (e991_rubricasesocial == '9253') {
            banco.style.display = "table-row";
            numcontrat.style.display = "table-row";
        } else {
            banco.style.display = "none";
            numcontrat.style.display = "none";
        }
        document.getElementById('r90_banco').removeAttribute('disabled');
        document.getElementById('r90_numcontrat').removeAttribute('disabled');
    }

    function js_pesquisar90_lotac(mostra) {
        if (mostra == true) {
            js_OpenJanelaIframe('', 'db_iframelotacao', 'func_lotacao.php?funcao_js=parent.js_mostralotacao1|r70_codigo|r70_descr&instit=<?= (db_getsession("DB_instit")) ?>&chave_r70_mesusu=' + document.form1.r90_mesusu.value + '&chave_r70_anousu' + document.form1.r90_anousu.value, 'Pesquisa', true);
        } else {
            if (document.form1.r90_lotac.value != '') {
                js_OpenJanelaIframe('', 'db_iframelotacao', 'func_lotacao.php?pesquisa_chave=' + document.form1.r90_lotac.value + '&funcao_js=parent.js_mostralotacao&instit=<?= (db_getsession("DB_instit")) ?>&chave_r70_mesusu=' + document.form1.r90_mesusu.value + '&chave_r70_anousu' + document.form1.r90_anousu.value, 'Pesquisa', false);
            } else {
                document.form1.r70_descr.value = '';
            }
        }
    }

    function js_mostralotacao(chave, erro) {
        document.form1.r70_descr.value = chave;
        if (erro == true) {
            document.form1.r90_lotac.focus();
            document.form1.r90_lotac.value = '';
        }
    }

    function js_mostralotacao1(chave1, chave2) {
        document.form1.r90_lotac.value = chave1;
        document.form1.r70_descr.value = chave2;
        db_iframelotacao.hide();
    }


    function js_calcular(iMatricula, iPonto) {

        /*
		REQUISITOS PARA CALCULO de FOLHA:
		- tipo de folha  = iPonto
    - tipo de resumo = m (matricula)
		- tipo de filtro = s (selecionados)
		- db_debug       = 'false'
	*/

        if (document.getElementById('r90_regist').value == null || document.getElementById('r90_regist').value == '') {

            alert('Selecione uma Matricula');
            return false;

        } else {

            js_OpenJanelaIframe('', 'db_iframe_ponto', 'pes4_gerafolha002.php?lAutomatico=2&iMatricula=' + iMatricula + '&iPonto=' + iPonto + '', 'Cálculo Financeiro', true);


        }

    }

    <?

    $lDesabilitaData = "true";

    if (isset($rh27_limdat)) {
        if ($rh27_limdat == "t") {
            $lDesabilitaData = "false";
        }
    }

    echo "js_desabilita($lDesabilitaData);";

    if (isset($r90_regist)) {
        echo "js_consultaRubricas();";
    }



    ?>

    function js_consultar(iMatricula) {

        //alert(iMatricula);
        //pes3_gerfinanc001.php
        if (document.getElementById('r90_regist').value == null || document.getElementById('r90_regist').value == '') {
            alert('Selecione uma Matricula');
            return false;
        } else {
            parent.window.location = 'pes3_gerfinanc001.php?lConsulta=1&iMatricula=' + iMatricula;
        }
    }
</script>