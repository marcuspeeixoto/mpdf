<?php

require_once("model/contabilidade/arquivos/sicom/mensal/geradores/GerarAM.model.php");

/**
 * Sicom Acompanhamento Mensal
 * @author marcelo
 * @package Contabilidade
 */

class GerarSUBVE extends GerarAM
{

    /**
     *
     * Mes de referencia
     * @var Integer
     */
    public $iMes;

    public function gerarDados()
    {

        $this->sArquivo = "tmp/SUBVE";
        $this->abreArquivo();

        $sSql     = "select * from subve102025 where si180_mes = {$this->iMes} and si180_instit = " . db_getsession("DB_instit");
        $rsSUBVE  = db_query($sSql); //db_criatabela($rsSUBVE);

        if (pg_num_rows($rsSUBVE) == 0) {

            $aCSV['tiporegistro'] =   '99';
            $this->sLinha = $aCSV;
            $this->adicionaLinha();
        } else {

            for ($iCont = 0; $iCont < pg_num_rows($rsSUBVE); $iCont++) {

                $aSUBVE     = pg_fetch_array($rsSUBVE, $iCont, PGSQL_ASSOC);

                unset($aSUBVE['si180_sequencial']);
                unset($aSUBVE['si180_mes']);
                unset($aSUBVE['si180_instit']);

                $aSUBVE['si180_tiporegistro']               =  str_pad($aSUBVE['si180_tiporegistro'], 2, "0", STR_PAD_LEFT);
                $aSUBVE['si180_codsubsidio']                =  str_pad($aSUBVE['si180_codsubsidio'], 10, "0", STR_PAD_LEFT);
                $aSUBVE['si180_vlrtotalsubsidio']           =  number_format($aSUBVE['si180_vlrtotalsubsidio'], 2, ",", "");
                $aSUBVE['si180_porcentagemreajuste']        =  number_format($aSUBVE['si180_porcentagemreajuste'], 2, ",", "");
                $aSUBVE['si180_dtinicialsubsidio']          =  implode("", array_reverse(explode("-", $aSUBVE['si180_dtinicialsubsidio'])));
                $aSUBVE['si180_nrleisubsidio']              =  $aSUBVE['si180_nrleisubsidio'];
                $aSUBVE['si180_dtpublicacaoleisubsidio']    =  implode("", array_reverse(explode("-", $aSUBVE['si180_dtpublicacaoleisubsidio'])));

                $this->sLinha = $aSUBVE;
                $this->adicionaLinha();
            }

            $this->fechaArquivo();
        }
    }
}
