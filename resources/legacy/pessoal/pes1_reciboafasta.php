<?php

require("libs/db_utils.php");
require_once("libs/db_stdlib.php");
require_once("libs/db_conecta.php");
require_once("dbforms/db_funcoes.php");
use \Mpdf\Mpdf;
use \Mpdf\MpdfException;

try {
    $mPDF = new Mpdf([
        'mode' => '',
        'format' => 'A4',
        'orientation' => 'L',
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 10,
        'margin_bottom' => 10,
        'margin_header' => 5,
        'margin_footer' => 5,
    ]);

    $oGet = db_utils::postMemory($_GET);
    $sql = "SELECT 
                z01_nome, rh01_regist, rh37_descr, r70_descr, rh172_descricao, r45_dtafas, r45_dtreto, r45_situac, r45_obs, r45_dtlanc, 
                db_config.nomeinst, CONCAT(trim(db_config.ender), ', ', db_config.numero, ', ', trim(db_config.bairro), ' - ', trim(db_config.munic), '/', trim(db_config.uf)) as endereco, 
                db_config.cgc, db_config.logo 
            FROM afasta 
            INNER JOIN rhpessoal ON rhpessoal.rh01_regist = afasta.r45_regist 
            INNER JOIN cgm ON cgm.z01_numcgm = rhpessoal.rh01_numcgm 
            INNER JOIN rhestcivil ON rhestcivil.rh08_estciv = rhpessoal.rh01_estciv 
            INNER JOIN rhraca ON rhraca.rh18_raca = rhpessoal.rh01_raca 
            LEFT JOIN rhfuncao ON rhfuncao.rh37_funcao = rhpessoal.rh01_funcao AND rhfuncao.rh37_instit = rhpessoal.rh01_instit 
            INNER JOIN rhinstrucao ON rhinstrucao.rh21_instru = rhpessoal.rh01_instru 
            INNER JOIN rhnacionalidade ON rhnacionalidade.rh06_nacionalidade = rhpessoal.rh01_nacion 
            LEFT JOIN rhsindicato ON rhsindicato.rh116_sequencial = rhpessoal.rh01_rhsindicato 
            LEFT JOIN rhmotivoafasta ON rhmotivoafasta.rh172_codigo = afasta.r45_codigoafasta 
            LEFT JOIN db_config ON db_config.codigo = rhfuncao.rh37_instit
            LEFT JOIN rhpessoalmov ON rhpessoalmov.rh02_regist = rhpessoal.rh01_regist AND rhpessoalmov.rh02_instit = rhpessoal.rh01_instit AND rhpessoalmov.rh02_mesusu = afasta.r45_mesusu AND rhpessoalmov.rh02_anousu = afasta.r45_anousu
            LEFT JOIN rhlota ON rhlota.r70_codigo = rhpessoalmov.rh02_lota
            where r45_codigo = $oGet->id_afastamento";
    $result = db_query($sql);
    $dados = db_utils::fieldsMemory($result,0);

    $dtafast = implode('/', array_reverse(explode('-', $dados->r45_dtafas)));
    $dtretor = implode('/', array_reverse(explode('-', $dados->r45_dtreto)));
    $dtlanc  = implode('/', array_reverse(explode('-', $dados->r45_dtlanc)));
    $cntDias = (strtotime($dados->r45_dtreto) - strtotime($dados->r45_dtafas)) / (60 * 60 * 24) + 1;

    $situacao = [
        "0" => "0 - Não informado",
        "2" => "2 - Afastado sem remuneração",
        "3" => "3 - Afastado acidente de trabalho +15 dias",
        "4" => "4 - Afastado serviço militar",
        "5" => "5 - Afastado licença gestante",
        "6" => "6 - Afastado doença +15 dias",
        "7" => "7 - Licença sem vencimento, cessão sem ônus",
        "22" => "9 - Licença por Motivo de Afastamento do Cônjuge",
        "10" => "10 - Afastado doença -15 dias",
        "11" => "11 - Licença para concorrer a mandato eletivo",
        "13" => "13 - Outras licenças remuneradas"
    ];

ob_start();

?>

<!--html recibo-->
<html>
    <head>
        <style>
            p {
                margin: 3px 0;
            }

            .receipt {
                width: 480px;
                height: 180mm;
            }

            .box {
                border: 1px solid #000;
            }

            .head {
                border-bottom: 1px solid #000;
                padding: 5px;
            }

            .section {
                border-bottom: 1px solid #000;
                padding: 5px;
            }

            h5 {
                margin: 5px 0;
            }

            .footer {
                padding: 5px;
            }
                

            .description {
                text-align: center;
                font-size: 14px;
            }

            table {
                width: 100%;
            }

            .observation {
                border: 1px solid #000;
                padding: 2px;
                margin-top: 10px;
                height: 80px;
                margin-bottom: 20px;
                font-size: 12px;
            }

            .signature {
                text-align: center;
                font-size: 13px;
            }

            .itens {
                width: 100%;
            }

            .left, .right {
                width: 48%;
                float: left;
                vertical-align: top;
            }
            .left {
                margin-right: 2%;
            }
        </style>
    </head>
    <body>
        <div class="itens">
            <div class="left">
                <div class="receipt">
                    <div class="box">
                        <div class="head">
                            <table>
                                <tr>
                                    <td>
                                        <div class="logo">
                                            <img src="imagens/files.proper/<?=$dados->logo?>" alt="" width="90">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="description">
                                            <p style="text-align: center;"><?=$dados->nomeinst?></p>
                                            <p><?=$dados->endereco?></p>
                                            <p>CNPJ: <?=$dados->cgc?></p>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="section">
                            <h5 style="text-align: center;">AVISO AO SERVIDOR: AFASTAMENTO</h5>
                            <table style="font-size: 13px;">
                                <tr>
                                    <td style="width: 60%;" colspan='2'><b>Nome:</b> <?=$dados->z01_nome?></td>
                                </tr>
                                <tr>
                                    <td><b>Matrícula:</b> <?=$dados->rh01_regist?></td>
                                    <td><b>Cargo:</b> <?=$dados->rh37_descr?></td>
                                </tr>
                                <tr>
                                    <td colspan="2"><b>Lotação:</b> <?=$dados->r70_descr?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="section">
                            <table style="font-size: 13px;">
                                <tr>
                                    <td style="padding-bottom: 15px; width: 45%" colspan='2'><b>Motivo do Afastamento:</b> <?=$dados->rh172_descricao?></td>
                                </tr>
                                <tr>
                                    <td><b>Dias Afastados:</b> <?=$cntDias?> dia(s)</td>
                                </tr>
                                <tr>
                                    <td><b>Início do Afastamento:</b></td>
                                    <td><b>Previsão do fim do afastamento:</b></td>
                                </tr>
                                <tr>
                                    <td><?=$dtafast?></td>
                                    <td><?=$dtretor?></td>
                                </tr>
                            </table>

                            <div class="observation">
                                <b>Observação: </b> <?=$dados->r45_obs?>
                            </div>

                            <p style="font-size: 13px;"><b>Data do aviso: </b> <?=$dtlanc?></p>

                            <p style="font-size: 13px;">Ciente:</p>
                            <div class="signature">
                                <p>__________________________________________</p>
                                <p><?=strtoupper($dados->z01_nome)?></p>
                            </div>
                        </div>
                        <div class="footer">
                            <table style="margin-top: 30px;">
                                <tr>
                                    <td style="text-align: center; width: 50%;">
                                        <div class="signature">
                                            <p style="margin: 3px 0">__________________________________________</p>
                                            <p style="margin: 3px 0">ASSINATURA EMISSOR</p>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <p style="margin-top: 15px; text-align: center;"><i>1ª via</i></p>
                </div>
            </div>
            <div class="right">
                <div class="receipt">
                    <div class="box">
                        <div class="head">
                            <table>
                                <tr>
                                    <td>
                                        <div class="logo">
                                            <img src="imagens/files.proper/<?=$dados->logo?>" alt="" width="90">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="description">
                                            <p style="text-align: center;"><?=$dados->nomeinst?></p>
                                            <p><?=$dados->endereco?></p>
                                            <p>CNPJ: <?=$dados->cgc?></p>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="section">
                            <h5 style="text-align: center;">AVISO AO SERVIDOR: AFASTAMENTO</h5>
                            <table style="font-size: 13px;">
                                <tr>
                                    <td style="width: 60%;" colspan='2'><b>Nome:</b> <?=$dados->z01_nome?></td>
                                </tr>
                                <tr>
                                    <td><b>Matrícula:</b> <?=$dados->rh01_regist?></td>
                                    <td><b>Cargo:</b> <?=$dados->rh37_descr?></td>
                                </tr>
                                <tr>
                                    <td colspan="2"><b>Lotação:</b> <?=$dados->r70_descr?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="section">
                            <table style="font-size: 13px;">
                                <tr>
                                    <td style="padding-bottom: 15px; width: 45%" colspan='2'><b>Motivo do Afastamento:</b> <?=$dados->rh172_descricao?></td>
                                </tr>
                                <tr>
                                    <td><b>Dias Afastados:</b> <?=$cntDias?> dia(s)</td>
                                </tr>
                                <tr>
                                    <td><b>Início do Afastamento:</b></td>
                                    <td><b>Previsão do fim do afastamento:</b></td>
                                </tr>
                                <tr>
                                    <td><?=$dtafast?></td>
                                    <td><?=$dtretor?></td>
                                </tr>
                            </table>

                            <div class="observation">
                                <b>Observação: </b> <?=$dados->r45_obs?>
                            </div>

                            <p style="font-size: 13px;"><b>Data do aviso: </b> <?=$dtlanc?></p>

                            <p style="font-size: 13px;">Ciente:</p>
                            <div class="signature">
                                <p>__________________________________________</p>
                                <p><?=strtoupper($dados->z01_nome)?></p>
                            </div>
                        </div>
                        <div class="footer">
                            <table style="margin-top: 30px;">
                                <tr>
                                    <td style="text-align: center; width: 50%;">
                                        <div class="signature">
                                            <p style="margin: 3px 0">__________________________________________</p>
                                            <p style="margin: 3px 0">ASSINATURA EMISSOR</p>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <p style="margin-top: 15px; text-align: center;"><i>2ª via</i></p>
                </div>
            </div>
        </div>
    </body>
</html>


<?php

$html = ob_get_contents();
echo $html;
$mPDF->WriteHTML(utf8_encode($html));
ob_end_clean();
$mPDF->Output();

} catch (MpdfException $e) {
    db_redireciona('db_erros.php?fechar=true&db_erro='.$e->getMessage());
}