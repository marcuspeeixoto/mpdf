<?php
require_once("model/iPadArquivoBaseCSV.interface.php");
require_once("model/contabilidade/arquivos/sicom/SicomArquivoBase.model.php");
require_once("classes/db_afast102025_classe.php");
require_once("classes/db_afast202025_classe.php");
require_once("classes/db_afast302025_classe.php");
require_once("model/contabilidade/arquivos/sicom/mensal/geradores/2025/flpg/GerarAFAST.model.php");


/**
 * gerar arquivo de identificacao da Remessa Sicom Acompanhamento Mensal
 * @author marcelo
 * @package Contabilidade
 */

class SicomArquivoAfast extends SicomArquivoBase implements iPadArquivoBaseCSV
{

    /**
     *
     * Codigo do layout. (db_layouttxt.db50_codigo)
     * @var Integer
     */
    protected $iCodigoLayout = 147;

    /**
     *
     * NOme do arquivo a ser criado
     * @var String
     */
    protected $sNomeArquivo = 'AFAST';

    /**
     *
     * Contrutor da classe
     */
    public function __construct() {}

    /**
     * Retorna o codigo do layout
     *
     * @return Integer
     */
    public function getCodigoLayout()
    {
        return $this->iCodigoLayout;
    }

    /**
     *esse metodo sera implementado criando um array com os campos que serao necessarios para o escritor gerar o arquivo CSV
     */
    public function getCampos()
    {

        $aElementos  = array();
        return $aElementos;
    }

    /**
     * selecionar os dados de indentificacao da remessa pra gerar o arquivo
     * @see iPadArquivoBase::gerarDados()
     */
    public function gerarDados()
    {

        $iMes = $this->sDataFinal['5'] . $this->sDataFinal['6'];
        $aRegistros20 = array();

        /**
         * classe para inclusao dos dados na tabela do sicom correspondente ao arquivo
         */
        $clafast10 = new cl_afast102025();
        $clafast20 = new cl_afast202025();
        $clafast30 = new cl_afast302025();

        /**
         * inserir informacoes no banco de dados
         */
        db_inicio_transacao();
        $result = $clafast10->sql_record($clafast10->sql_query(NULL, "*", NULL, "si199_mes = {$iMes} and si199_inst = " . db_getsession("DB_instit")));

        if (pg_num_rows($result) > 0) {
            $clafast10->excluir(NULL, "si199_mes = {$iMes} and si199_inst = " . db_getsession("DB_instit"));
            if ($clafast10->erro_status == 0) {
                throw new Exception($clafast10->erro_msg);
            }
        }

        $result = $clafast20->sql_record($clafast20->sql_query(NULL, "*", NULL, "si200_mes = {$iMes} and si200_inst = " . db_getsession("DB_instit")));

        if (pg_num_rows($result) > 0) {
            $clafast20->excluir(NULL, "si200_mes = {$iMes} and si200_inst = " . db_getsession("DB_instit"));
            if ($clafast20->erro_status == 0) {
                throw new Exception($clafast20->erro_msg);
            }
        }

        $result = $clafast30->sql_record($clafast30->sql_query(NULL, "*", NULL, "si201_mes = {$iMes} and si201_inst = " . db_getsession("DB_instit")));

        if (pg_num_rows($result) > 0) {
            $clafast30->excluir(NULL, "si201_mes = {$iMes} and si201_inst = " . db_getsession("DB_instit"));
            if ($clafast30->erro_status == 0) {
                throw new Exception($clafast30->erro_msg);
            }
        }

        /**
         * INICIO DO REGISTRO 10
         *
         */

        $sSql = "SELECT r45_regist,
                 CASE
                    WHEN r45_situac = 9 THEN 1
                    WHEN r45_situac = 4 THEN 2
                    WHEN r45_situac = 2 OR r45_situac = 7 THEN 3
                    WHEN r45_situac in (6,3) AND (SELECT DISTINCT r33_tiporegime FROM inssirf WHERE r33_codtab = rh02_tbprev+2 AND r33_mesusu = {$iMes} AND r33_anousu = " . db_getsession("DB_anousu") . " AND r33_instit = " . db_getsession("DB_instit") . " LIMIT 1) = '1' THEN 8
                    WHEN r45_situac in (6,3) AND (SELECT DISTINCT r33_tiporegime FROM inssirf WHERE r33_codtab = rh02_tbprev+2 AND r33_mesusu = {$iMes} AND r33_anousu = " . db_getsession("DB_anousu") . " AND r33_instit = " . db_getsession("DB_instit") . " LIMIT 1) = '2' THEN 7
                END AS si199_tipoafastamento,
                r45_situac
            FROM afasta
            join rhpessoal on r45_regist = rh01_regist
            join rhpessoalmov on rh02_regist = rh01_regist and rh02_anousu = " . db_getsession("DB_anousu") . "
            WHERE DATE_PART('YEAR',r45_dtafas) = " . db_getsession("DB_anousu") . "
            AND ((DATE_PART('YEAR',r45_dtreto) = " . db_getsession("DB_anousu") . " AND DATE_PART('MONTH',r45_dtreto) >= {$iMes})
            OR (DATE_PART('YEAR',r45_dtreto) > " . db_getsession("DB_anousu") . "))
            AND (r45_mesusu = {$iMes} OR (r45_mesusu > {$iMes} AND DATE_PART('MONTH',r45_dtafas) = {$iMes}))
            AND r45_dtafas >= '" . db_getsession("DB_anousu") . "-01-01'
            AND rh02_instit = " . db_getsession("DB_instit") . "
            and r45_situac NOT IN (5,10,11,13)
            GROUP BY r45_regist,si199_tipoafastamento,r45_situac
            ";

        $rsResult = db_query($sSql);

        for ($iCont = 0; $iCont < pg_num_rows($rsResult); $iCont++) {

            $oDados = db_utils::fieldsMemory($rsResult, $iCont);
            //if ($oDados->si199_tipoafastamento == 7) {
            //    continue;
            //}

            /*
             * REGISTRO 10
             */
            $campos10 = "r45_regist AS si199_codvinculopessoa,
              r45_dtlanc AS datalancamento,
              r45_dtafas AS si199_dtinicioafastamento,
              r45_dtreto AS si199_dtretornoafastamento,
              CASE
                WHEN r45_situac = 9 THEN 1
                WHEN r45_situac = 4 THEN 2
                WHEN r45_situac = 2 OR r45_situac = 7 THEN 3
                WHEN r45_situac in (6,3) AND (SELECT DISTINCT r33_tiporegime FROM inssirf WHERE r33_codtab = rh02_tbprev+2 AND r33_mesusu = {$iMes} AND r33_anousu = " . db_getsession("DB_anousu") . " AND r33_instit = " . db_getsession("DB_instit") . " LIMIT 1) = '1' then 8
                WHEN r45_situac in (6,3) AND (SELECT DISTINCT r33_tiporegime FROM inssirf WHERE r33_codtab = rh02_tbprev+2 AND r33_mesusu = {$iMes} AND r33_anousu = " . db_getsession("DB_anousu") . " AND r33_instit = " . db_getsession("DB_instit") . " LIMIT 1) = '2' then 7
              END AS si199_tipoafastamento,
              r45_situac";

            $where10 = " r45_regist = {$oDados->r45_regist}";
            $where10 .= " AND r45_situac = {$oDados->r45_situac}";
            $where10 .= " AND (
                             r45_dtafas NOT IN (SELECT si199_dtinicioafastamento FROM afast102025 WHERE si199_codvinculopessoa = $oDados->r45_regist AND si199_mes = {$iMes})
                                 AND
                             r45_dtreto NOT IN (SELECT si199_dtretornoafastamento FROM afast102025 WHERE si199_codvinculopessoa = $oDados->r45_regist AND si199_mes = {$iMes})
                         )";
            $where10 .= " AND ((DATE_PART('YEAR',r45_dtafas) = " . db_getsession('DB_anousu') . " and DATE_PART('MONTH',r45_dtafas) = {$iMes}))";
            $where10 .= " AND r45_situac NOT IN (5,10,11,13)";
            $where10 .= " AND rh01_instit =  " . db_getsession("DB_instit") . "";
            $where10 .= " AND rh01_sicom = 1 ";

            if ($iMes == 01) {
                $where10 .= " AND (
                     (DATE_PART('YEAR',r45_dtafas) = " . db_getsession("DB_anousu") . " and DATE_PART('MONTH',r45_dtafas) = 01)
                     or
                     (DATE_PART('YEAR',r45_dtafas) = 2024 and DATE_PART('MONTH',r45_dtafas) <= 12)
                     or
                     (DATE_PART('YEAR',r45_dtafas) = 2023 and DATE_PART('MONTH',r45_dtafas) <= 12)                                        
                     or
                     (DATE_PART('YEAR',r45_dtafas) = 2022 and DATE_PART('MONTH',r45_dtafas) <= 12)
                     or
                     (DATE_PART('YEAR',r45_dtafas) = 2021 and DATE_PART('MONTH',r45_dtafas) <= 12)
                     or
                     (DATE_PART('YEAR',r45_dtafas) = 2020 and DATE_PART('MONTH',r45_dtafas) <= 12)
                     or
                     (DATE_PART('YEAR',r45_dtafas) = 2019 and DATE_PART('MONTH',r45_dtafas) <= 12)
                     or
                     (DATE_PART('YEAR',r45_dtafas) = 2018 and DATE_PART('MONTH',r45_dtafas) <= 12)
                     or
                     (DATE_PART('YEAR',r45_dtafas) = 2017 and DATE_PART('MONTH',r45_dtafas) <= 12)
                     or
                     (DATE_PART('YEAR',r45_dtafas) = 2016 and DATE_PART('MONTH',r45_dtafas) <= 12)
                     or
                     (DATE_PART('YEAR',r45_dtafas) = 2015 and DATE_PART('MONTH',r45_dtafas) <= 12)
                     or
                     (DATE_PART('YEAR',r45_dtafas) = 2014 and DATE_PART('MONTH',r45_dtafas) <= 12)
                     or
                     (DATE_PART('YEAR',r45_dtafas) = 2013 and DATE_PART('MONTH',r45_dtafas) <= 12)
                     )";
            } else {
                $where10 .= " AND r45_mesusu = {$iMes}";
            }

            $order10 = " r45_dtreto";

            $sSql10 = "SELECT DISTINCT $campos10
                 FROM afasta
                 JOIN rhpessoal ON r45_regist = rh01_regist
                 JOIN rhpessoalmov ON rh02_regist = rh01_regist and rh02_anousu = " . db_getsession("DB_anousu") . "
                 WHERE $where10
                 ORDER BY $order10";

            $rsResult10 = db_query($sSql10); //echo $sSql10 . "<br>"; db_criatabela($rsResult10);

            $aDadosAfast = array();
            for ($iCont2 = 0; $iCont2 < pg_num_rows($rsResult10); $iCont2++) {

                $oAfast = db_utils::fieldsMemory($rsResult10, $iCont2);
                $sHash10 = $oAfast->si199_codvinculopessoa . $oAfast->r45_situac . $oAfast->si199_dtinicioafastamento;
                $aDadosAfast[$sHash10] = $oAfast;
            }

            foreach ($aDadosAfast as $oDadosAfast) {

                $clafast10 = new cl_afast102025();

                $clafast10->si199_tiporegistro = 10;
                $clafast10->si199_codvinculopessoa = $oDadosAfast->si199_codvinculopessoa;
                $clafast10->si199_codafastamento = $oDadosAfast->si199_codvinculopessoa . str_replace('-', '', $oDadosAfast->datalancamento);
                $clafast10->si199_dtinicioafastamento = $oDadosAfast->si199_dtinicioafastamento;
                $clafast10->si199_dtretornoafastamento = $oDadosAfast->si199_dtretornoafastamento;
                $clafast10->si199_tipoafastamento = $oDadosAfast->si199_tipoafastamento;
                $clafast10->si199_dscoutrosafastamentos = '';
                $clafast10->si199_mes = $iMes;
                $clafast10->si199_inst = db_getsession("DB_instit");

                $clafast10->incluir(null);
                if ($clafast10->erro_status == 0) {
                    throw new Exception($clafast10->erro_msg);
                }
            }

            /*
             * REGISTRO 20
             */
            $sSql20 = "SELECT DISTINCT
                      r45_regist AS si199_codvinculopessoa,
                      r45_dtlanc AS datalancamento,
                      (SELECT DISTINCT si199_codafastamento
                        FROM afast102020
                        WHERE si199_codvinculopessoa = $oDados->r45_regist LIMIT 1) AS codafastamento,
                      r45_dtafas AS dtinicioafastamento,
                      r45_dtreto AS dtretornoafastamento
                         FROM afasta
                         JOIN rhpessoal ON r45_regist = rh01_regist
                         JOIN rhpessoalmov ON rh02_regist = rh01_regist and rh02_anousu = " . db_getsession("DB_anousu") . "
                            WHERE r45_regist = $oDados->r45_regist
                                AND
                                (
                                              r45_regist IN
                                                    (SELECT si199_codvinculopessoa
                                                     FROM afast102020
                                                     WHERE si199_codvinculopessoa = $oDados->r45_regist
                                                         and si199_codafastamento IN (SELECT DISTINCT si199_codafastamento
                                                                                      FROM afast102020
                                                                                      WHERE si199_codvinculopessoa = $oDados->r45_regist)
                                                         and si199_mes < {$iMes}
                                                         order by si199_codafastamento desc limit 1)

                                                     AND

                                                     r45_dtreto < (SELECT si199_dtretornoafastamento
                                                     FROM afast102020
                                                     WHERE si199_codvinculopessoa = $oDados->r45_regist
                                                         and si199_codafastamento = (SELECT DISTINCT si199_codafastamento
                                                                                      FROM afast102020
                                                                                      WHERE si199_codvinculopessoa = $oDados->r45_regist
                                                                                      order by si199_codafastamento desc limit 1)
                                                         and si199_mes < {$iMes} limit 1 )
                                )

                                AND r45_regist::varchar||r45_dtreto NOT IN (select si200_codvinculopessoa::varchar||si200_dtterminoafastamento FROM afast202020 )

                                AND DATE_PART('DAY',r45_dtreto) >= 2
                                AND DATE_PART('MONTH',r45_dtreto) = {$iMes}
                                AND DATE_PART('YEAR',r45_dtreto) = " . db_getsession("DB_anousu") . "
                                AND r45_mesusu = {$iMes}
                                AND r45_situac <> 5";

            $rsResult20 = db_query($sSql20); //echo $sSql20 . "<br>"; db_criatabela($rsResult20);exit;

            for ($iCont3 = 0; $iCont3 < pg_num_rows($rsResult20); $iCont3++) {

                $oDadosAfast20 = db_utils::fieldsMemory($rsResult20, $iCont3);

                if (pg_num_rows($rsResult20) > 0) {

                    $clafast20 = new cl_afast202025();

                    $clafast20->si200_tiporegistro = 20;
                    $clafast20->si200_codvinculopessoa = $oDadosAfast20->si199_codvinculopessoa;
                    $clafast20->si200_codafastamento = $oDadosAfast20->si199_codvinculopessoa . str_replace('-', '', $oDadosAfast20->datalancamento);
                    $clafast20->si200_dtterminoafastamento = $oDadosAfast20->dtretornoafastamento;
                    $clafast20->si200_mes = $iMes;
                    $clafast20->si200_inst = db_getsession("DB_instit");

                    $clafast20->incluir(null);
                    if ($clafast20->erro_status == 0) {
                        throw new Exception($clafast20->erro_msg);
                    }

                    $aRegistros20[] = $oDadosAfast20->si199_codvinculopessoa;
                }
            }
        }

        /*
         * REGISTRO 30
         */

        $sSql30 = "SELECT r45_regist AS si201_codvinculopessoa,
                 CASE
                      WHEN r45_situac = 9 THEN 1
                      WHEN r45_situac = 4 THEN 2
                      WHEN r45_situac = 2 OR r45_situac = 7 THEN 3
                WHEN r45_situac in (6,3) AND (SELECT DISTINCT r33_tiporegime FROM inssirf WHERE r33_codtab = rh02_tbprev+2 AND r33_mesusu = {$iMes} AND r33_anousu = " . db_getsession("DB_anousu") . " AND r33_instit = " . db_getsession("DB_instit") . " LIMIT 1) = '1' THEN 8
                WHEN r45_situac in (6,3) AND (SELECT DISTINCT r33_tiporegime FROM inssirf WHERE r33_codtab = rh02_tbprev+2 AND r33_mesusu = {$iMes} AND r33_anousu = " . db_getsession("DB_anousu") . " AND r33_instit = " . db_getsession("DB_instit") . " LIMIT 1) = '2' THEN 7
              END AS si199_tipoafastamento,
                       r45_dtlanc AS datalancamento,
                       r45_dtafas AS dtinicioafastamento,
                       r45_dtreto AS dtretornoafastamento
            FROM afasta
            JOIN rhpessoal on r45_regist = rh01_regist
            JOIN rhpessoalmov on rh02_regist = rh01_regist and rh02_anousu = " . db_getsession("DB_anousu") . "
            WHERE ((DATE_PART('YEAR',r45_dtreto) = " . db_getsession("DB_anousu") . "
            AND DATE_PART('MONTH',r45_dtreto) = {$iMes}) OR DATE_PART('YEAR',r45_dtreto) > " . db_getsession("DB_anousu") . ")
            AND ((DATE_PART('YEAR',r45_dtafas) = " . db_getsession("DB_anousu") . "
            AND DATE_PART('MONTH',r45_dtafas) < {$iMes}) OR DATE_PART('YEAR',r45_dtafas) < " . db_getsession("DB_anousu") . ")
            AND r45_situac <> 5
            AND r45_mesusu = {$iMes}
            AND r45_dtafas >= '" . db_getsession("DB_anousu") . "-01-01'
            AND rh02_instit = " . db_getsession("DB_instit") . "
            GROUP BY r45_regist,
            si199_tipoafastamento,
            r45_dtlanc,
            r45_dtafas,
            r45_dtreto
            ORDER BY r45_dtreto DESC";

        $rsResult30 = db_query($sSql30); //echo $sSql30 . "<br>"; db_criatabela($rsResult30);

        $aRegistros30 = array();
        for ($iCont = 0; $iCont < pg_num_rows($rsResult30); $iCont++) {

            $oDados = db_utils::fieldsMemory($rsResult30, $iCont);
            //if ($oDados->si199_tipoafastamento == 7) {
            //    continue;
            //}


            if (($oDados->si199_tipoafastamento == 8 || $oDados->si199_tipoafastamento == 7)
                && !in_array($oDados->si201_codvinculopessoa, $aRegistros20)
                && !in_array($oDados->si201_codvinculopessoa, $aRegistros30)
            ) {

                $aRegistros30[] = $oDados->si201_codvinculopessoa;

                $clafast30 = new cl_afast302025();

                $clafast30->si201_tiporegistro = 30;
                $clafast30->si201_codvinculopessoa = $oDados->si201_codvinculopessoa;
                $clafast30->si201_codafastamento = $oDados->si201_codvinculopessoa . str_replace('-', '', $oDados->datalancamento);;
                $clafast30->si201_dtretornoafastamento = $oDados->dtretornoafastamento;
                $clafast30->si201_mes = $iMes;
                $clafast30->si201_inst = db_getsession("DB_instit");

                $clafast30->incluir(null);
                if ($clafast30->erro_status == 0) {
                    throw new Exception($clafast30->erro_msg);
                }
            }
        }

        db_fim_transacao();

        $oGerarAfast = new GerarAFAST();
        $oGerarAfast->iMes = $iMes;
        $oGerarAfast->gerarDados();
    }
}
