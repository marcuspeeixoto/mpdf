<?php
//ini_set('display_errors', 'On');
//error_reporting(E_ALL);
require_once("model/iPadArquivoBaseCSV.interface.php");
require_once("model/contabilidade/arquivos/sicom/SicomArquivoBase.model.php");
require_once("classes/db_subve102025_classe.php");
require_once("model/contabilidade/arquivos/sicom/mensal/geradores/2025/flpg/GerarSUBVE.model.php");

/**
 * Dados Complementares Sicom Acompanhamento Mensal
 * @author marcelo
 * @package Contabilidade
 */
class SicomArquivoSubve extends SicomArquivoBase implements iPadArquivoBaseCSV
{

    /**
     *
     * Codigo do layout. (db_layouttxt.db50_codigo)
     * @var Integer
     */
    protected $iCodigoLayout;

    /**
     *
     * Nome do arquivo a ser criado
     * @var String
     */
    protected $sNomeArquivo = 'SUBVE';

    /**
     *
     * Construtor da classe
     */
    public function __construct() {}

    /**
     * Retorna o codigo do layout
     *
     * @return Integer
     */
    public function getCodigoLayout() {}

    /**
     *esse metodo sera implementado criando um array com os campos que serao necessarios para o escritor gerar o arquivo CSV
     */
    public function getCampos() {}

    /**
     * selecionar os dados de indentificacao da remessa pra gerar o arquivo
     * @see iPadArquivoBase::gerarDados()
     */
    public function gerarDados()
    {

        $clsubve10 = new cl_subve102025();
        $iMes = $this->sDataFinal['5'] . $this->sDataFinal['6'];

        db_inicio_transacao();

        /*
     * excluir informacoes do mes selecionado registro 10
     */

        $result = $clsubve10->sql_query(NULL, "*", NULL, "si180_mes = {$iMes}");
        $result = $clsubve10->sql_record($result);

        if ($result != false)
            if (pg_num_rows($result) > 0) {
                $clsubve10->excluir(NULL, "si180_mes = {$iMes}");
                if ($clsubve10->erro_status == 0) {
                    throw new Exception($clsubve10->erro_msg);
                }
            }

        /*
     * selecionar informacoes registro 10
     */

        $sSql  = "SELECT si179_sequencial,si179_valor,si179_percentual,si179_dataini,si179_lei,si179_publicacao
    FROM subsidiovereadores
    JOIN db_config on db_config.codigo = si179_instit
    JOIN infocomplementaresinstit on infocomplementaresinstit.si09_instit = db_config.codigo
    WHERE DATE_PART('YEAR',si179_dataini) = " . db_getsession("DB_anousu") ."
        AND si179_instit = " . db_getsession("DB_instit") . "
        AND DATE_PART('MONTH',si179_dataini) = {$iMes}
        AND si09_tipoinstit = 1";

        $rsResult10 = db_query($sSql);

        for ($iCont10 = 0; $iCont10 < pg_num_rows($rsResult10); $iCont10++) {

            $clsubve10 = new cl_subve102025();
            $oDados10 = db_utils::fieldsMemory($rsResult10, $iCont10);

            $clsubve10->si180_tiporegistro              = 10;
            $clsubve10->si180_codsubsidio               = $oDados10->si179_sequencial;
            $clsubve10->si180_vlrtotalsubsidio          = $oDados10->si179_valor;
            $clsubve10->si180_porcentagemreajuste       = $oDados10->si179_percentual;
            $clsubve10->si180_dtinicialsubsidio         = $oDados10->si179_dataini;
            $clsubve10->si180_nrleisubsidio             = $oDados10->si179_lei;
            $clsubve10->si180_dtpublicacaoleisubsidio   = $oDados10->si179_publicacao;
            $clsubve10->si180_instit                    = db_getsession("DB_instit");
            $clsubve10->si180_mes                       = $iMes;

            $clsubve10->incluir(null);
            if ($clsubve10->erro_status == 0) {
                throw new Exception($clsubve10->erro_msg);
            }
        }

        db_fim_transacao();

        $oGerarSUBVE = new GerarSUBVE();
        $oGerarSUBVE->iMes = $this->sDataFinal['5'] . $this->sDataFinal['6'];
        $oGerarSUBVE->gerarDados();
    }
}
