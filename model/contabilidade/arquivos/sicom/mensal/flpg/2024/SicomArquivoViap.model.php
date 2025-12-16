<?php
require_once ("model/iPadArquivoBaseCSV.interface.php");
require_once ("model/contabilidade/arquivos/sicom/SicomArquivoBase.model.php");
require_once ("classes/db_viap102024_classe.php");
require_once ("model/contabilidade/arquivos/sicom/mensal/geradores/2024/flpg/GerarVIAP.model.php");

//ini_set('display_errors', 'On');
//error_reporting(E_ALL);

/**
 * gerar arquivo de identificacao da Remessa Sicom Acompanhamento Mensal
 * @author marcelo
 * @package Contabilidade
 */
class SicomArquivoViap extends SicomArquivoBase implements iPadArquivoBaseCSV {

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
    protected $sNomeArquivo = 'VIAP';

    /**
     *
     * Contrutor da classe
     */
    public function __construct() {

    }

    /**
     * Retorna o codigo do layout
     *
     * @return Integer
     */
    public function getCodigoLayout(){
        return $this->iCodigoLayout;
    }

    /**
     *esse metodo sera implementado criando um array com os campos que serao necessarios para o escritor gerar o arquivo CSV
     */
    public function getCampos(){

        $aElementos  = array(

        );
        return $aElementos;
    }

    /**
     * selecionar os dados de indentificacao da remessa pra gerar o arquivo
     * @see iPadArquivoBase::gerarDados()
     */
    public function gerarDados(){

        $iMes = $this->sDataFinal['5'] . $this->sDataFinal['6'];

        /**
         * classe para inclusao dos dados na tabela do sicom correspondente ao arquivo
         */
        $clviap = new cl_viap102024();

        /**
         * inserir informacoes no banco de dados
         */
        db_inicio_transacao();
        $result = $clviap->sql_record($clviap->sql_query(NULL,"*",NULL,"si198_mes = {$iMes} and si198_instit = ".db_getsession("DB_instit")));
        if (pg_num_rows($result) > 0) {
            $clviap->excluir(NULL,"si198_mes = {$iMes} and si198_instit = ".db_getsession("DB_instit"));
            if ($clviap->erro_status == 0) {
                throw new Exception($clviap->erro_msg);
            }
        }

        $sWhereRescisao = "
        rh05_seqpes is null
                    or
                    (date_part('MONTH',rh05_recis) = 01
                     and date_part('YEAR',rh05_recis) = 2024
                    )
                    or
                    (date_part('MONTH',rh05_recis) = 12
                     and date_part('YEAR',rh05_recis) = 2023
                    )
                    or
                    (date_part('MONTH',rh05_recis) = 12
                     and date_part('YEAR',rh05_recis) = 2022
                    )
                    or
                    (date_part('MONTH',rh05_recis) = 12
                     and date_part('YEAR',rh05_recis) = 2021
                    )
                    or
                    (date_part('MONTH',rh05_recis) = 12
                     and date_part('YEAR',rh05_recis) = 2020
                    )
                    or
                    (date_part('MONTH',rh05_recis) = 12
                     and date_part('YEAR',rh05_recis) = 2019
                    )
                    or
                    (date_part('MONTH',rh05_recis) = 12
                     and date_part('YEAR',rh05_recis) = 2018
                    )
                    or
                    (date_part('MONTH',rh05_recis) = 12
                     and date_part('YEAR',rh05_recis) = 2017
                    )
        ";

        if ($iMes != 01) {

            $sSql = "SELECT DISTINCT z01_cgccpf,
		       rh01_regist,
			   z01_numcgm
		      FROM cgm
		      INNER JOIN rhpessoal ON rh01_numcgm = z01_numcgm
		      INNER JOIN rhpessoalmov ON rh01_regist = rh02_regist
              AND rh02_anousu = " . db_getsession("DB_anousu") . "
              AND rh02_mesusu = {$iMes}
		      LEFT JOIN rhpesrescisao ON rh02_seqpes = rh05_seqpes
		      WHERE (z01_cgccpf != '00000000000' AND z01_cgccpf != '00000000000000')
		        /*AND rh01_regist NOT IN (SELECT si198_codvinculopessoa FROM viap102024 WHERE si198_mes < {$iMes} )*/
              AND date_part('MONTH',rh01_admiss) = {$iMes}
              AND date_part('YEAR',rh01_admiss) = " . db_getsession("DB_anousu") . "
              AND rh01_instit =  " . db_getsession("DB_instit") . "
              AND (
                    /*{$sWhereRescisao}*/
                    rh05_seqpes IS NULL
                    OR
                    (date_part('MONTH',rh05_recis) = {$iMes}
                     AND date_part('YEAR',rh05_recis) = " . db_getsession("DB_anousu") . "
                    )
                  )
              AND rh01_sicom = 1";
        }else{

            $sSql = "SELECT DISTINCT z01_cgccpf,
		       rh01_regist,
			   z01_numcgm
		      FROM cgm
		      INNER JOIN rhpessoal ON rh01_numcgm = z01_numcgm
		      INNER JOIN rhpessoalmov ON rh01_regist = rh02_regist
              AND rh02_anousu = " . db_getsession("DB_anousu") . "
              AND rh02_mesusu = {$iMes}
		      LEFT JOIN rhpesrescisao ON rh02_seqpes = rh05_seqpes
		      WHERE (z01_cgccpf != '00000000000' AND z01_cgccpf != '00000000000000')
              AND date_part('MONTH',rh01_admiss) = {$iMes}
              AND date_part('YEAR',rh01_admiss) = " . db_getsession("DB_anousu") . "
		      AND rh01_instit =  " . db_getsession("DB_instit") . "
		      AND (
                    /*{$sWhereRescisao}*/
                    rh05_seqpes IS NULL
                    OR
                    (date_part('MONTH',rh05_recis) = {$iMes}
                     AND date_part('YEAR',rh05_recis) = " . db_getsession("DB_anousu") . "
                    )
                  )
              AND rh01_sicom = 1";

        }


        $rsResult  = db_query($sSql);//echo $sSql;db_criatabela($rsResult);exit(pg_last_error());


        for ($iCont = 0; $iCont < pg_num_rows($rsResult); $iCont++) {

            $clviap = new cl_viap102024();
            $oDadosViap = db_utils::fieldsMemory($rsResult, $iCont);

            $sSqlPrimeiraMov = "SELECT rh02_mesusu,rh02_anousu
                FROM rhpessoalmov mov
                WHERE mov.rh02_regist = {$oDadosViap->rh01_regist}
                ORDER BY rh02_anousu,
                         rh02_mesusu
                LIMIT 1";
            $rsPrimeiraMov  = db_query($sSqlPrimeiraMov);
            $oPrimeiraMov = db_utils::fieldsMemory($rsPrimeiraMov, 0);
            if ($oPrimeiraMov->rh02_mesusu != intval($iMes) || $oPrimeiraMov->rh02_anousu != db_getsession("DB_anousu"))
                continue;

            $clviap->si198_tiporegistro         = 10;
            $clviap->si198_nrocpfagentepublico  = $oDadosViap->z01_cgccpf;
            $clviap->si198_codmatriculapessoa	= $oDadosViap->z01_numcgm;
            $clviap->si198_codvinculopessoa     = $oDadosViap->rh01_regist;
            $clviap->si198_mes                  = $this->sDataFinal['5'].$this->sDataFinal['6'];
            $clviap->si198_instit               = db_getsession("DB_instit");


            $clviap->incluir(null);
            if ($clviap->erro_status == 0) {
                throw new Exception($clviap->erro_msg);
            }

        }

        db_fim_transacao();

        $oGerarViap = new GerarVIAP();
        $oGerarViap->iMes = $iMes;
        $oGerarViap->gerarDados();

    }

}
