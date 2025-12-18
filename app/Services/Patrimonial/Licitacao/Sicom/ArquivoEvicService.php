<?php


namespace App\Services\Licitacao\Sicom;

require_once("model/contabilidade/arquivos/sicom/mensal/geradores/GerarAM.model.php");

use GerarAM;

class ArquivoEvicService extends GerarAM
{

    public function gerarArquivo()
    {

        $aCSV = array();
        $this->sArquivo = "tmp/EVIC";
        $this->abreArquivo();
        $aCSV['tiporegistro'] = '99';
        $this->sLinha = $aCSV;
        $this->adicionaLinha();
        $this->fechaArquivo();
    }
}
