<?php

require_once("model/contabilidade/arquivos/sicom/mensal/geradores/GerarAM.model.php");

/**
 * Sicom Acompanhamento Mensal
 * @author marcelo
 * @package Contabilidade
 */
class GerarPROC extends GerarAM
{

  /**
   *
   * Mes de refer�ncia
   * @var Integer
   */
  public $iMes;

  public function gerarDados()
  {

    $this->sArquivo = "tmp/PROC";
    $this->abreArquivo();

    $sSql = "select * from proc102025 where si158_mes = " . $this->iMes;
    $rsPROC10 = db_query($sSql);


    if (pg_num_rows($rsPROC10) == 0) {

      $aCSV['tiporegistro'] = '99';
      $this->sLinha = $aCSV;
      $this->adicionaLinha();

    } else {

      /**
       *
       * Registros 10
       */
      for ($iCont = 0; $iCont < pg_num_rows($rsPROC10); $iCont++) {

        $aPROC10 = pg_fetch_array($rsPROC10, $iCont);

        $aCSVPROC10['si158_tiporegistro']               = $this->padLeftZero($aPROC10['si158_tiporegistro'], 2);
        $aCSVPROC10['si158_codarquivo']                 = substr($aPROC10['si158_codarquivo'], 0, 20);
        $aCSVPROC10['si158_exercicioreferenciaconsid']  = $this->padLeftZero($aPROC10['si158_exercicioreferenciaconsid'], 4);
        $aCSVPROC10['si158_mesreferenciaconsid']        = $this->padLeftZero($aPROC10['si158_mesreferenciaconsid'], 2);
        $aCSVPROC10['si158_consideracoes']              = substr($aPROC10['si158_consideracoes'], 0, 3000);


        $this->sLinha = $aCSVPROC10;
        $this->adicionaLinha();

      }


      $this->fechaArquivo();

    }

  }

}
