<?php

require_once("model/contabilidade/arquivos/sicom/mensal/geradores/GerarAM.model.php");

/**
 * Sicom Acompanhamento Mensal
 * @author Elvio
 * @package Contabilidade
 */
class GerarCONCIBANC extends GerarAM
{

    /**
     *
     * Mes de refer�ncia
     * @var Integer
     */
    public $iMes;

    /**
     *
     * Mes de refer�ncia
     * @var Date
     */
    public $sDataInicial;

    /**
     *
     * Mes de refer�ncia
     * @var Date
     */
    public $sDataFinal;


    public function gerarDados()
    {



       // Arquivo ser� construido.
        $this->sArquivo = "tmp/CONCIBANC";
        $this->abreArquivo();
        $dateparts = explode("-",$this->sDataFinal);
        $sqlConcibanc102025  = "	    select case
                                            when c61_codtce is not null and c61_codtce != 0 then c61_codtce
                                        else k13_reduz
                                        end as c61_codtce,";
        $sqlConcibanc102025 .= "        si09_codorgaotce as si202_codorgao,";
	    $sqlConcibanc102025 .= "              sum(substr(fc_saltessaldo,41,13)::float8) as si202_vlsaldofinalcontabil ";
        $sqlConcibanc102025 .= "    	from (";
 	    $sqlConcibanc102025 .= "              select k13_reduz, c61_codtce, si09_codorgaotce, ";
	    $sqlConcibanc102025 .= "                     fc_saltessaldo(k13_reduz,'".$this->sDataInicial."','".$this->sDataFinal."',null," . db_getsession("DB_instit") . ") ";
	    $sqlConcibanc102025 .= "              from   saltes ";
	    $sqlConcibanc102025 .= "                     inner join conplanoexe   on k13_reduz = c62_reduz ";
		$sqlConcibanc102025 .= "                                              and c62_anousu = ".db_getsession('DB_anousu')." ";
		$sqlConcibanc102025 .= "                     inner join conplanoreduz on c61_anousu=c62_anousu and c61_reduz = c62_reduz and c61_instit = " . db_getsession("DB_instit") . " ";
	    $sqlConcibanc102025 .= "                     inner join conplano      on c60_codcon = c61_codcon and c60_anousu=c61_anousu ";
	    $sqlConcibanc102025 .= "                     left  join conplanoconta on c60_codcon = c63_codcon and c63_anousu=c60_anousu ";
	    $sqlConcibanc102025 .= "                     left  join infocomplementaresinstit on si09_instit = c61_instit and c60_codsis = 6";
        $sqlConcibanc102025 .= "                     join conplanocontabancaria ON c56_codcon = c60_codcon AND c56_anousu = c60_anousu ";
        $sqlConcibanc102025 .= "                     join contabancaria on contabancaria.db83_sequencial = c56_contabancaria ";
        $sqlConcibanc102025 .= "                      where db83_tipoconta in (1,2,3) and k13_limite >=	'".$this->sDataInicial."' or k13_limite is null ";
        $sqlConcibanc102025 .= " and (substr(k13_dtimplantacao,1,4) < '".$dateparts[0]."'";
        $sqlConcibanc102025 .= " or (substr(k13_dtimplantacao,1,4) = '".$dateparts[0]."' and substr(k13_dtimplantacao,6,2) <= '".$dateparts[1]."'))";
        $sqlConcibanc102025 .= "  ) as x ";
        $sqlConcibanc102025 .= "  group by 1,2 ";


        $rsConcibanc102025 = db_query($sqlConcibanc102025);
       // db_criatabela($rsConcibanc102025);

        if(pg_num_rows($rsConcibanc102025) < 0){
            $aCSV['si202_tiporegistro'] = '99';
            $this->sLinha = $aCSV;
            $this->adicionaLinha();
        }

        if(pg_num_rows($rsConcibanc102025) > 0){
            $aConcibanc102025 = db_utils::getCollectionByRecord($rsConcibanc102025, false, false, true);
            foreach($aConcibanc102025 as $oConcibanc102025){
                $aCSV['si202_tiporegistro']         = str_pad(10, 2, "0", STR_PAD_LEFT);
                $aCSV['si202_codorgao']             = $this->padLeftZero($oConcibanc102025->si202_codorgao, 2);
                $aCSV['si202_codctb']               = $oConcibanc102025->c61_codtce;
                $aCSV['si202_vlsaldofinalextrato']  = $this->sicomNumberReal($oConcibanc102025->si202_vlsaldofinalcontabil, 2);
                $aCSV['si202_vlsaldofinalcontabil'] = $this->sicomNumberReal($oConcibanc102025->si202_vlsaldofinalcontabil, 2);
                $this->sLinha = $aCSV;
                $this->adicionaLinha();
            }
        }

    }
}
