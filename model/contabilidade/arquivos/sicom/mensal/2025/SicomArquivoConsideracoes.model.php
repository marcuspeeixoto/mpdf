<?php
require_once("model/iPadArquivoBaseCSV.interface.php");
require_once("model/contabilidade/arquivos/sicom/SicomArquivoBase.model.php");
require_once("classes/db_consid102025_classe.php");
require_once("model/contabilidade/arquivos/sicom/mensal/geradores/2025/GerarCONSID.model.php");

/**
 * Dados Complementares Sicom Acompanhamento Mensal
 * @author marcelo
 * @package Contabilidade
 */
class SicomArquivoConsideracoes extends SicomArquivoBase implements iPadArquivoBaseCSV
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
  protected $sNomeArquivo = 'CONSID';

  /**
   * Retorna o mês de referência no formato mm.
   *
   * @return string
   */
  protected function getMesReferencia()
  {

    return $this->sDataFinal['5'] . $this->sDataFinal['6'];
  }

  /**
   *
   * Construtor da classe
   */
  public function __construct()
  {

  }

  /**
   * Retorna o codigo do layout
   *
   * @return Integer
   */
  public function getCodigoLayout()
  {

  }

  /**
   *esse metodo sera implementado criando um array com os campos que serao necessarios para o escritor gerar o arquivo CSV
   */
  public function getCampos()
  {

  }

  /**
   * selecionar os dados de Dados Complementares ï¿½ LRF do mes para gerar o arquivo
   * @see iPadArquivoBase::gerarDados()
   */
  public function gerarDados()
  {

    $sMesReferencia = $this->getMesReferencia();

    $clconsid10 = new cl_consid102025();

    db_inicio_transacao();

    /*
     * excluir informacoes do mes selecionado registro 10
     */
    $result = $clconsid10->sql_record(
      $clconsid10->sql_query(
        null,
        "*",
        null,
        "si158_mes = " . $sMesReferencia
      )
    );

    if (pg_num_rows($result) > 0) {
      $clconsid10->excluir(null, "si158_mes = " . $sMesReferencia);
      if ($clconsid10->erro_status == 0) {
        throw new Exception($clconsid10->erro_msg);
      }
    }

    
    $instituicao = db_getsession("DB_instit");
    $rsResult10 = DB::table('consideracoes')
      ->where('si171_mesreferencia', $sMesReferencia)
      ->where('si171_instit', $instituicao)
      ->get();

    if ($rsResult10->isEmpty()) {
      $rsResult10 = DB::table('consideracoes')
        ->where('si171_mesreferencia', $sMesReferencia)
        ->where('si171_instit', null)
        ->get();
      $setInstitFromSession = true;
    } else {
      $setInstitFromSession = false;
    }

    foreach ($rsResult10 as $oDados10) {

      $clconsid10 = new cl_consid102025();

      $clconsid10->si158_tiporegistro              = 10;
      $clconsid10->si158_codarquivo                = $oDados10->si171_codarquivo;
      $clconsid10->si158_consideracoes             = $oDados10->si171_consideracoes;
      $clconsid10->si158_exercicioreferenciaconsid = $oDados10->si171_anousu;
      $clconsid10->si158_mesreferenciaconsid       = $sMesReferencia;
      $clconsid10->si158_mes                       = $sMesReferencia;
      
      $clconsid10->si158_instit = $setInstitFromSession ? $instituicao : $oDados10->si171_instit;

      $clconsid10->incluir(null);
      if ($clconsid10->erro_status == 0) {
        throw new Exception($clconsid10->erro_msg);
      }
    }
    


    db_fim_transacao();

    $oGerarCONSID = new GerarCONSID();
    $oGerarCONSID->iMes = $sMesReferencia;
    $oGerarCONSID->gerarDados();

  }

}
