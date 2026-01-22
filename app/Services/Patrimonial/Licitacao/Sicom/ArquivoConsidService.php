<?php


namespace App\Services\Licitacao\Sicom;

require_once("model/contabilidade/arquivos/sicom/mensal/geradores/GerarAM.model.php");

use App\Repositories\Patrimonial\Licitacao\Sicom\ArquivoConsidRepository;
use GerarAM;

class ArquivoConsidService extends GerarAM
{

    /**
     * @var ArquivoConsidRepository
     */
    private $arquivoConsidRepository;

    public function __construct()
    {
        $this->arquivoConsidRepository = new ArquivoConsidRepository();
    }

    public function gerarArquivo()
    {

        $aCSV = array();
        $this->sArquivo = "tmp/CONSID";
        $this->abreArquivo();
        $aCSV['tiporegistro'] = '99';
        $this->sLinha = $aCSV;
        $this->adicionaLinha();
        $this->fechaArquivo();
    }
}
