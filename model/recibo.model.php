<?php

use App\Models\Arretipo;
use App\Models\Numpref;
use App\Services\Tributario\Arrecadacao\GenerateFebrabanBarCodeService;
use App\Services\Tributario\Arrecadacao\GeneratePixWithQRCodeService;
use App\Services\Tributario\Arrecadacao\ResolvePixProviderService;
use App\Support\String\StringHelper;
use App\Exceptions\Modules\Tributario\ReciboException;

/**
 * Classe responsável pela manutenção de recibos do sistema
 * @package Caixa
 */
class Recibo
{

  const TIPOEMISSAO_RECIBO_AVULSO = 1;
  const TIPOEMISSAO_RECIBO_CGF    = 2;

  /**
   * Código da arrecadacao
   *
   * @var integer
   */
  private $iNumpre = null;

  /**
   * Array com o código das matriculas que devem ser vinculadas ao recibo (iptubase.j02_matric)
   *
   * @var array
   */
  private $aMatricula = array();

  /**
   * Array com os código das Inscrições municipais que devem ser vinculadas ao recibo (issbase.q02_inscr)
   *
   * @var array
   */
  private $aInscricao  = array();

  /**
   * Array com os códigos dos cgms que devem ser vinculados ao recibo (cgm.z01_numcgm)
   *
   * @var array
   */
  private $aVinculoCgm = array();

  /**
   * Tipo de Recibo a ser Gerado
   *
   * @var integer
   */
  private $iTipoRecibo = null;

  /**
   * Receitas do recibo.
   *
   * @var array;
   */
  private $aReceitas = array();

  /**
   * Tipo de recibo que sera emitido. 1 - recibo protocolo
   *
   * @var integer
   */
  private $iTipoEmissao = null;

  /**
   * Código do Cgm do Recibo
   *
   * @var integer
   */
  private $iNumCgm = null;

  /**
   * Data de emissao do Recibo
   *
   * @var string
   */
  private $dtRecibo = null;

  /**
   * exercicio
   *
   * @var integer
   */
  private $iAnoUsu = null;

  /**
   * Código da conta pagadora do recibo
   *
   * @var integer
   */
  private $iConta = null;

  /**
   * Código do Grupo da autenticação
   *
   * @var integer
   */
  private $iCodigoGrupoAutenticacao = 0;

  /**
   * Numpres de Debitos em aberto
   * que serao utilizados na confeção do recibo;
   * @var array;
   */
  private $aNumpres  = array();

  /**
   * Recursos que o recibo possui.
   *
   * @var array de objetos do tipo stdclass
   */
  private $aRecursos = array();

  /**
   * Numero de banco gerado pelo sistema.
   *
   * @var string
   */
  private $sNumBco = "";

  /**
   * Código do histórico
   *
   * Definido 502 = RECIBO PROTOCOLO como padrão
   * @var integer
   */
  private $iCodigoHistorico = 502;

  /**
   * Historico do recibo usado na consulta geral financeira e na reemissão do recibo
   *
   * @var string
   */
  private $sHistorico = "";

  /**
   * Data de vencimento do recibo que será passado para a função fc_recibo
   *
   * @var string
   */
  private $dtVencRecibo  = null;

  /**
   * Desconto utilizado
   *
   * @var array
   */
  private $aDescReciboWeb = array();

  /**
   * Caracteristica peculiar
   *
   * @var integer_type
   */
  private $iCaracteristicaPeculiar;

  private bool $isReciboRetencao;

  private bool $isReciboCredito;

  /**
   * Cria um novo recibo
   *
   * @param integer $iTipoEmissao tipo da emissao do recibo = 1 recibo avulso, 2 - recibo d CGF
   * @param integer $iNumCgm   Código do Cgm para que está sendo emitido o Recibo
   * @param integer
   *
   */
    public function __construct($iTipoEmissao = null,
                                $iNumCgm = null,
                                $iTipo = 1,
                                $iNumnov = null,
                                $reciboRetencao = false,
                                $isReciboCredito = false
    )
    {

    $this->isReciboRetencao = $reciboRetencao;
    $this->isReciboCredito = $isReciboCredito;

  	if ($iNumnov != null) {

  	  $oDaoArrebanco = new cl_arrebanco();
      $oDaoReciboPaga= new cl_recibopaga();
  	  $sSqlArrebanco = $oDaoArrebanco->sql_queryRecibo($iNumnov);
  	  $rsArrebanco   = $oDaoArrebanco->sql_record($sSqlArrebanco);

      if ($oDaoArrebanco->numrows > 0) {

        $oRecibo    = db_utils::fieldsMemory($rsArrebanco, 0);
        $this->setNumBco              ($oRecibo->k00_numbco);
        $this->setHistorico           ($oRecibo->k00_histtxt);
        $this->setDataRecibo          ($oRecibo->k00_dtoper);
        $this->setNumnov              ($oRecibo->k00_numnov);
        $this->setDataVencimentoRecibo($oRecibo->k00_dtpaga);
        $this->setExercicioRecibo     (date("Y", strtotime($oRecibo->k00_dtoper)));
        $this->setConta               ($oRecibo->k00_conta);
        $this->setTipoEmissao         ($oRecibo->tipo_emissao);
        $this->iNumCgm = $oRecibo->k00_numcgm;
        $sSqlDebitosRecibo            = $oDaoReciboPaga->sql_query_file(null," distinct k00_numpre, k00_numpar ",
                                                                        null," k00_numnov = {$iNumnov} ");
        $rsDebitosRecibo              = $oDaoReciboPaga->sql_record($sSqlDebitosRecibo);

      }
  	} else {

	    $this->dtRecibo         = date("Y-m-d", db_getsession("DB_datausu"));
	    $this->dtVencRecibo     = date("Y-m-d", db_getsession("DB_datausu"));
	    $this->iAnoUsu          = date("Y", db_getsession("DB_datausu"));
	    $this->iTipoEmissao     = $iTipoEmissao;
	    $this->iNumCgm          = $iNumCgm;
	    $this->iTipoDBreciboWeb = $iTipo;

	    /*
	     * Definimos o tipo de recibo conforme a instituição
	     */
	    $sSqlTiporecibo  = "select k03_reciboprot         ";
	    $sSqlTiporecibo .= "  from numpref                ";
	    $sSqlTiporecibo .= " where k03_anousu =  ".db_getsession("DB_anousu");
	    $sSqlTiporecibo .= "   and k03_instit =  ".db_getsession("DB_instit");
	    $rsTipoRecibo    = db_query($sSqlTiporecibo);
	    if (pg_num_rows($rsTipoRecibo) == 0) {
	      throw  new Exception("Erro [1] - Não há Configuração do tributário para o ano e instituição Correntes");
	    }
	    $this->iTipoRecibo = db_utils::fieldsMemory($rsTipoRecibo, 0)->k03_reciboprot;

  	}

  }

  /**
   * Define o numero de banco gerado pelo sistema
   *
   * @param string $sNumBco
   */
  function setNumBco($sNumBco) {
    $this->sNumBco = $sNumBco;
  }

  /**
   * Define valor aDescReciboWeb
   *
   * @param integer $iNumpre
   * @param integer $iNumpar
   */

  function setDescontoReciboWeb($iNumpre,$iNumpar,$nValorDesconto) {

  	$oDesconto = new stdClass();
  	$oDesconto->iNumpre        = $iNumpre;
  	$oDesconto->iNumpar        = $iNumpar;
  	$oDesconto->nValorDesconto = $nValorDesconto;

  	$this->aDescReciboWeb[]    = $oDesconto;

  }

  /**
   * Retorna valor de desconto
   *
   * @param integer $iNumpre
   * @param integer $iNumpar
   * @return integer
   */
  function getDescontoReciboWeb($iNumpre,$iNumpar) {

  	$nDesconto = 0;

    foreach ( $this->aDescReciboWeb as $oDesconto ) {

    	if ( $oDesconto->iNumpre == $iNumpre && $oDesconto->iNumpar == $iNumpar ) {
    		 $nDesconto = $oDesconto->nValorDesconto;
    	}

    }

    return $nDesconto;
  }

  /**
   * Define o código dos cgms envolvidos no recibo
   *
   * @param integer $iCgm
   */
  function setVinculoCgm($iCgm) {

  	$this->aVinculoCgm[] = $iCgm;
  }

  /**
   * Retorna os cgms que devem ter vinculo com o numpre
   *
   * @return array
   */
  function getVinculoCgm() {

  	return $this->aVinculoCgm;
  }

  /**
   * Define o código da matricula
   *
   * @param integer $iMatricula
   */
  function setMatricula($iMatricula) {

    $this->aMatricula[] = $iMatricula;
  }

  /**
   * Retorna o codigo da matricula definida para o recibo.
   *
   * @return array
   */
  function getMatricula() {
    return $this->aMatricula;
  }

  /**
   * Define o código da Inscricao
   *
   * @param integer $iInscricao
   */
  function setInscricao($iInscricao) {

    $this->aInscricao[] = $iInscricao;

  }

  /**
   * Retorna o codigo da Inscricao definida para o recibo.
   *
   * @return array
   */
  function getInscricao() {
    return $this->aInscricao;
  }

  /**
   * Define a conta pagadora
   *
   * @param integer $iConta
   */
  function setConta($iConta) {
    $this->iConta = $iConta;
  }

  /**
   * Retorna a conta definida pelo usuario
   *
   * @return integer
   */
  function getConta() {

    return $this->iConta;
  }

  /**
   * Define o Grupo de Autenticação (corgrupo.k104_sequencial);
   *
   * @param integer $iCorGrupo Código do Grupo (corgrupo.k104_sequencial)
   */
  function setGrupoAutenticacao($iCorGrupo) {
    $this->iCodigoGrupoAutenticacao = $iCorGrupo;
  }

  /**
   * Retorna o grupo de autenticação definido.
   *
   * @return integer
   */
  function getGrupoArrecadacao() {
    return $this->iCodigoGrupoAutenticacao;
  }

  /**
   * Define o Historico do Recibo;
   *
   * @param string $sHistorico Historico do pagamento
   */
  function setHistorico($sHistorico) {
    $this->sHistorico = addslashes($sHistorico);
  }

  /**
   * Retorna o Historico do recibo;
   *
   * @return string
   */
  function getHistorico() {
    return $this->sHistorico;
  }
  /**
   * @return string
   */
  public function getDataRecibo() {

    return $this->dtRecibo;
  }

  /**
   * Define a data do recibo
   * @param string $dtRecibo
   */
  public function setDataRecibo($dtRecibo) {

    $this->dtRecibo = $dtRecibo;
  }


  /**
   * Define o Tipo de emissao;
   *
   * @param string $iTipoEmissao tipo de emissao
   */
  function setTipoEmissao($iTipoEmissao) {
    $this->iTipoEmissao = $iTipoEmissao;
  }

  /**
   * Retorna o tipo de emissao;
   *
   * @return string
   */
  function getTipoEmissao() {
    return $this->iTipoEmissao;
  }

  /**
   * Define o código do histórico
   * @param $iCodigoHistorico
   */
  public function setCodigoHistorico($iCodigoHistorico){
    $this->iCodigoHistorico = $iCodigoHistorico;
  }

  /**
   * Retorna o código do histórico
   * @return integer
   */
  public function getCodigoHistorico(){
    return $this->iCodigoHistorico;
  }


  /**
   * adiciona um numpre/numpar ao recibo;
   *
   * @param integer $iNumpre Código de arrecação
   * @param integer $iNumpar parcela
   */
  function addNumpre($iNumpre, $iNumpar) {

    if ( trim($iNumpre) == '' ) {
      throw new ReciboException(" Erro [1] Numpre não pode ser vazio");
    }

    if ( trim($iNumpar) == '' ) {
      throw new ReciboException(" Erro [2] Numpar não pode ser vazio");
    }

    $sSqlArrecad  = "select distinct k00_numpre,";
    if ($iNumpar <> 0) {
    	$sSqlArrecad .= " k00_numpar, ";
    } else{
      $sSqlArrecad .= " 0 as k00_numpar, ";
    }
    $sSqlArrecad .= "       k00_tipo ";
    $sSqlArrecad .= "  from arrecad ";
    $sSqlArrecad .= " where k00_numpre = {$iNumpre} ";
    if ($iNumpar <> 0 ) {
      $sSqlArrecad .= "   and k00_numpar = {$iNumpar} ";
    }
    $rsArrecad    = db_query($sSqlArrecad);
    if (pg_num_rows($rsArrecad) == 0) {
      throw new ReciboException(" Erro [3] Débito não encontrado!");
    }
    $oNumpre          = db_utils::fieldsMemory($rsArrecad, 0);
    if (!in_array($oNumpre,$this->aNumpres)) {
      $this->aNumpres[] = $oNumpre;
    }
    unset($oNumpre);

  }
  /**
   * Adiciona uma receita ao recibo.
   *
   * @param integer $iCodRec
   * @param float $nValorReceita
   * @param integer $iCodSubReceita
   * @return void
   */
  function adicionarReceita($iCodRec, $nValorReceita, $iCodSubReceita = 0, $iCaracteristicaPeculiar = null) {

    $oReceita = new stdClass();
    $oReceita->iCodRec                 = $iCodRec;
    $oReceita->nValorReceita           = $nValorReceita;
    $oReceita->iCodSubReceita          = $iCodSubReceita;
    $oReceita->iCaracteristicaPeculiar = $iCaracteristicaPeculiar;
    $this->aReceitas[]                 = $oReceita;
    return true;

  }

  /**
   * Adiciona um recurso ao recibo.
   *
   * @param integer $iRecurso
   */
  function adicionarRecurso($iRecurso) {

    if (!in_array($iRecurso,$this->aRecursos)) {
      $this->aRecursos[] = $iRecurso;
    }
  }

  /**
   * Emite novo recibo
   * @throws Exception
   * @return boolean
   */
  function emiteRecibo() {

    if (!db_utils::inTransaction()) {
      throw new ReciboException("Erro [0] - Não existe Transação Ativa.");
    }

    $nDescontoReciboWeb = 0;

    if ($this->iTipoEmissao == 1) {

      if (count($this->aReceitas) == 0) {
        throw new ReciboException("Erro [1] - Recibo sem Receitas Configuradas!");
      }

      $rsNumpre      = db_query("select nextval('numpref_k03_numpre_seq') as k03_numpre");
      $this->iNumpre = db_utils::fieldsMemory($rsNumpre, 0)->k03_numpre;
      $iDigitoNumpre = db_sqlformatar($this->iNumpre,8,'0')."001001";
      $iDigitoNumpre = db_CalculaDV($iDigitoNumpre);
      foreach ($this->aReceitas as $oReceita) {

        if ($oReceita->nValorReceita == 0) {
          throw new ReciboException("Erro [2] - Receita {$oReceita->iCodRec} com valor incorreto({$oReceita->nValorReceita})!");
        }

        $dtVencimento = $this->dtRecibo;
        if (isset($this->dtVencRecibo) && $this->dtVencRecibo != null) {

        	$dtVencimento = $this->dtVencRecibo;

        }

        $sSqlRec = "insert into recibo (k00_numcgm,
		  		                      			  k00_dtoper,
							                          k00_receit,
							                          k00_hist  ,
							                          k00_valor ,
							                          k00_dtvenc,
							                          k00_numpre,
							                          k00_numpar,
							                          k00_numtot,
							                          k00_numdig,
							                          k00_tipo  ,
							                          k00_numnov,
							                          k00_codsubrec)
					                      values ({$this->iNumCgm},
							                          '{$this->dtRecibo}',
							                          {$oReceita->iCodRec},
							                          {$this->getCodigoHistorico()},
							                          {$oReceita->nValorReceita},
							                          '{$dtVencimento}',
							                          {$this->iNumpre},
							                          1,
							                          1,
							                          {$iDigitoNumpre},
							                          {$this->iTipoRecibo},
							                          0,
							                          {$oReceita->iCodSubReceita})";


        $rsInclusaoReceita = db_query($sSqlRec);
        if (!$rsInclusaoReceita) {
           throw new ReciboException("Erro [3] - Não foi possível incluir Receita.");
        }
        if (isset($oReceita->iCaracteristicaPeculiar) && $oReceita->iCaracteristicaPeculiar != "") {

          $oDaoReciboConCarPeculiar = db_utils::getDao("reciboconcarpeculiar");
  		    $oDaoReciboConCarPeculiar->k130_numpre         = $this->iNumpre;
  		    $oDaoReciboConCarPeculiar->k130_numpar         = 1;
  		    $oDaoReciboConCarPeculiar->k130_receit         = $oReceita->iCodRec;
  		    $oDaoReciboConCarPeculiar->k130_concarpeculiar = "{$oReceita->iCaracteristicaPeculiar}";
  		    $oDaoReciboConCarPeculiar->incluir(null);
  		    if ($oDaoReciboConCarPeculiar->erro_status == 0) {
  		    	throw new ReciboException("Erro [3] - Não foi possível incluir concarpeculiar.\n{$oDaoReciboConCarPeculiar->erro_msg}");
  		    }
        }
      }

      if ( count($this->aVinculoCgm) > 0) {

      	$oDaoArreNumcgm = db_utils::getDao("arrenumcgm");
      	for ($iIndCgm = 0; $iIndCgm < count($this->aVinculoCgm); $iIndCgm++) {

      		$oDaoArreNumcgm->incluir($this->aVinculoCgm[$iIndCgm], $this->iNumpre);
      		if ($oDaoArreNumcgm->erro_status == 0) {
      			throw new ReciboException("Erro [3.1] - Não foi possuivel realizar vinculo do recibo com o cgm.\n{$oDaoArreNumcgm->erro_msg}");
      		}
      	}

      }

      if (count($this->aMatricula) > 0) {

      	$oDaoArreMatric = db_utils::getDao("arrematric");
      	for ($iIndMatricula = 0; $iIndMatricula < count($this->aMatricula); $iIndMatricula++) {

      		$oDaoArreMatric->k00_perc   = round(100/count($this->aMatricula),2);
      		$oDaoArreMatric->incluir($this->iNumpre, $this->aMatricula[$iIndMatricula]);
      		if ($oDaoArreMatric->erro_status == 0) {
      			throw new ReciboException("Erro [3.2] - Não foi possuivel realizar vinculo do recibo com a matricula.\n{$oDaoArreMatric->erro_msg}");
      		}
      	}

      }

      if (count($this->aInscricao) > 0 ) {

      	$oDaoArreInscr = db_utils::getDao("arrematric");
      	for ($iIndInscricao = 0; $iIndInscricao < count($this->aInscrula); $iIndInscricao++) {

      		$oDaoArreInscr->k00_perc   = round(100/count($this->aInscricao),2);
      		$oDaoArreInscr->incluir($this->iNumpre, $this->aInscricao[$iIndInscricao]);
      		if ($oDaoArreInscr->erro_status == 0) {
      			throw new ReciboException("Erro [3.3] - Não foi possuivel realizar vinculo do recibo com a inscrição.\n{$oDaoArreInscr->erro_msg}");
      		}
      	}

      }

      $sSqlhistorico = "insert into arrehist (k00_numpre,
                                              k00_numpar,
                         	                    k00_hist,
			                                        k00_dtoper,
			                                        k00_hora,
			                                        k00_id_usuario,
			                                        k00_histtxt,
			                                        k00_limithist,
			                                        k00_idhist)
			                                values ({$this->iNumpre},
			                                        0,
			                                        {$this->getCodigoHistorico()},
			                                        '{$this->dtRecibo}',
			      		                              '".date("H:i")."',
			      		                              ".db_getsession("DB_id_usuario").",
			                                        '".$this->getHistorico()."',
			                                        null,
			                                        nextval('arrehist_k00_idhist_seq'))";

	  $rsHistorico = db_query($sSqlhistorico);
	  if (!$rsHistorico) {
	    throw new ReciboException("Erro [4] - Não foi possivel informar histórico do Recibo" );
	  }

	  /**
	   * Incluimos os recursos no recibo
	   */
	  for ($i = 0; $i < count($this->aRecursos); $i++) {

	     $sInsertRecursos = "insert into reciborecurso (k00_sequen,
						   	                                      k00_numpre,
							                                        k00_recurso)
		  		                                    values (nextval('reciborecurso_k00_sequen_seq'),
				                                              {$this->iNumpre},
				                                              {$this->aRecursos[$i]})";
        $rsRecurso = db_query($sInsertRecursos);
        if (!$rsRecurso) {
          throw new ReciboException("Erro [4] - Não foi possivel informar recursos do Recibo" );
        }
	  }

    } else if ($this->iTipoEmissao == 2) {


      if (count($this->aNumpres) == 0) {
        throw new ReciboException("Erro [5] - Não há debitos Adicionados no recibo");
      }

      /**
       * Pesquisamos a informação do banco para o tipo do debito.
       */
      if (empty($this->iNumpre)) {
        $rsNumpre      = db_query("select nextval('numpref_k03_numpre_seq') as k03_numpre");
        $this->iNumpre = db_utils::fieldsMemory($rsNumpre, 0)->k03_numpre;
      }

      $iDigitoNumpre = db_sqlformatar($this->iNumpre,8,'0')."001001";
      $iDigitoNumpre = db_CalculaDV($iDigitoNumpre);

      /*
       * Adicionamos o historico
       */
      if ($this->getHistorico() != "") {

        $sSqlhistorico = "insert into arrehist (k00_numpre,
                                                k00_numpar,
  			                                        k00_hist,
  			                                        k00_dtoper,
  			                                        k00_hora,
  			                                        k00_id_usuario,
  			                                        k00_histtxt,
  			                                        k00_limithist,
  			                                        k00_idhist)
  			                                values ({$this->iNumpre},
  			                                        0,
  			                                        {$this->getCodigoHistorico()},
  			                                        '{$this->dtRecibo}',
  			      		                              '".date("H:i")."',
  			      		                              ".db_getsession("DB_id_usuario").",
  			                                        '".$this->getHistorico()."',
  			                                        null,
  			                                        nextval('arrehist_k00_idhist_seq'))";

  	    $rsHistorico = db_query($sSqlhistorico);
  	    if (!$rsHistorico) {
  	      throw new ReciboException("Erro [4] - Não foi possivel informar histórico do Recibo" );
  	    }
      }

 	    /**
       * Percorremos os debitos adicionados, e cr
       */

      foreach ( $this->aNumpres as $oDebito ) {

      	$nDescontoReciboWeb = $this->getDescontoReciboWeb($oDebito->k00_numpre,$oDebito->k00_numpar);

        $sSqlBanco  = "select k00_codbco,k00_codage,k00_descr,k00_hist1, ";
        $sSqlBanco .= "       k00_hist2,k00_hist3,k00_hist4,k00_hist5,k00_hist6, ";
        $sSqlBanco .= "       k00_hist7,k00_hist8,k03_tipo,k00_tipoagrup, ";
        $sSqlBanco .= "       '' as fc_numbco ";
        $sSqlBanco .= "  from arretipo where k00_tipo ={$oDebito->k00_tipo}";
        $rsBanco    = db_query($sSqlBanco);

        if (pg_num_rows($rsBanco) == 0) {
          throw new ReciboException("O código do banco não esta cadastrado no arquivo arretipo para este tipo.");
        }

        $oBanco         = db_utils::fieldsMemory($rsBanco, 0);

        $sSqlReciboWeb  = "insert into db_reciboweb ";
        $sSqlReciboWeb .= "            (k99_numpre,";
        $sSqlReciboWeb .= "             k99_numpar,";
        $sSqlReciboWeb .= "             k99_numpre_n,";
        $sSqlReciboWeb .= "             k99_codbco,";
        $sSqlReciboWeb .= "             k99_codage,";
        $sSqlReciboWeb .= "             k99_numbco,";
        $sSqlReciboWeb .= "             k99_desconto,";
        $sSqlReciboWeb .= "             k99_tipo,";
        $sSqlReciboWeb .= "             k99_origem ";
        $sSqlReciboWeb .= "            ) ";
        $sSqlReciboWeb .= "            values ";
        $sSqlReciboWeb .= "            ({$oDebito->k00_numpre},   ";
        $sSqlReciboWeb .= "             {$oDebito->k00_numpar},   ";
        $sSqlReciboWeb .= "             {$this->iNumpre},         ";
        $sSqlReciboWeb .= "             {$oBanco->k00_codbco},    ";
        $sSqlReciboWeb .= "             '{$oBanco->k00_codage}',  ";

        if ( $this->sNumBco != "" ) {
	        $sSqlReciboWeb .= "             '{$this->sNumBco}', ";
        } else {
        	$sSqlReciboWeb .= "             '{$oBanco->fc_numbco}', ";
        }

        $sSqlReciboWeb .= "             {$nDescontoReciboWeb},{$this->iTipoDBreciboWeb},1)";
        $rsReciboWeb    = db_query($sSqlReciboWeb);

        if (!$rsReciboWeb) {
          throw  new Exception("Erro [6] - Nao foi possivel emitir recibo!\n".pg_last_error());
        }
      }

      /**
       * rodamos a funcao fc_recibo no numprenovo que criamos
       */
      $sFcRecibo  = "select * from fc_recibo({$this->iNumpre}, '{$this->dtVencRecibo}'::date,'{$this->dtVencRecibo}'::date, {$this->iAnoUsu})";
      $rsFcRecibo = db_query($sFcRecibo);
      if ( !$rsFcRecibo ) {
        throw new ReciboException("Erro [7] Não foi possivel Emitir recibo.\n".pg_last_error());
      } else {

      	$oFcRecibo = db_utils::fieldsMemory($rsFcRecibo,0);
      	if ( isset($oFcRecibo->rlerro) && $oFcRecibo->rlerro == 't' ) {
      		throw new ReciboException($oFcRecibo->rvmensagem);
      	}
      }

      /**
       * insere na tabela de Cabecalho da recibopaga
       */

      $oDaoReciboPagaBoleto = db_utils::getDao("recibopagaboleto");
      $oDaoReciboPagaBoleto->k138_numnov  = $this->getNumpreRecibo();
      $oDaoReciboPagaBoleto->k138_data    = date("Y-m-d",db_getsession("DB_datausu"));
      $oDaoReciboPagaBoleto->k138_hora    = date("H:i:s",db_getsession("DB_datausu"));
      $oDaoReciboPagaBoleto->k138_usuario = db_getsession("DB_id_usuario");
      $oDaoReciboPagaBoleto->incluir("");

      if ( (int)$oDaoReciboPagaBoleto->erro_status == 0 ) {
      	throw new ReciboException("Gravar dados recibopagaboleto: \n" . $oDaoReciboPagaBoleto->erro_msg );
      }

    }

    if($_SESSION['flag'] == 1){
      $ano = $_SESSION['DB_anousu'];
      $instituicao = $_SESSION['DB_instit'];
      $query = "select * from caixa.numpref where k03_anousu = $ano and k03_instit = $instituicao limit 1";
      $result = db_query($query);
      $settings = db_utils::fieldsMemory($result, 0);
    }else{
      $settings = Numpref::query()
        ->where('k03_anousu', db_getsession("DB_anousu"))
        ->where('k03_instit', db_getsession("DB_instit"))
        ->first();
    }

      /**
       * @var Numpref $settings
       */
      $settings = Numpref::query()
          ->where('k03_anousu', db_getsession("DB_anousu"))
          ->where('k03_instit', db_getsession("DB_instit"))
          ->first();

      /**
       * Não gera qrcode para recibos de retencao
       */
      if (!$settings->k03_ativo_integracao_pix || $this->isReciboRetencao || $this->isReciboCredito) {
          return true;
      }

      $providerConfig = (new ResolvePixProviderService())->execute($settings);
      $valor = $this->getTotalReciboComTaxaExpediente();
      $sValorCodigoBarras = StringHelper::barCodeAmountFormart($valor);
      $ip = db_getsession("DB_ip");
      $dataOperacao = (new DateTime(date("Y-m-d", db_getsession("DB_datausu"))));
      $dataVencimento = (new DateTime($this->getDataVencimentoRecibo()));

      $generateFebrabanBarCodeService = new GenerateFebrabanBarCodeService(
          $valor,
          $sValorCodigoBarras,
          $this->getNumpreRecibo(),
          (int) db_getsession("DB_instit"),
          $dataOperacao,
          $dataVencimento,
          $ip
      );

      $body['codigoGuiaRecebimento'] = $generateFebrabanBarCodeService->execute();
      $body['descricaoSolicitacaoPagamento'] = "Arrecadacao Pix";
      $body['valorOriginalSolicitacao'] = $valor;
      $body['k00_numnov'] = $this->getNumpreRecibo();
      $body['k00_dtvenc'] = $this->getDataVencimentoRecibo();
      $body['k03_instituicao_financeira'] = $settings->k03_instituicao_financeira;

      $service = new GeneratePixWithQRCodeService($providerConfig);

      try {
          $service->execute($body);
      } catch (Exception $e) {
          throw new \BusinessException('Erro ao gerar QRCode: '. $e->getMessage());
      }

    return true;
  }

  /**
   * @param      $dtAutenticacao
   * @param null $sCaracteristicaPeculiar
   * @param null $iSequencialEmpenho
   *
   * @return bool
   * @throws \BusinessException
   * @throws \Exception
   */
  function autenticarRecibo($dtAutenticacao, $sCaracteristicaPeculiar=null, $iSequencialEmpenho = null) {

    if (!db_utils::inTransaction()) {
      throw new ReciboException("Erro [0] - Não existe Transação Ativa.");
    }
    if ($this->iNumpre == null) {
      throw new ReciboException("Erro [1] -  Código da Arrecadação não informado.");
    }
    if ($this->getConta() == null) {
      throw new ReciboException("Erro [2] -  Conta pagadora não informada.");
    }


    $oAutenticacaoArrecadacao = new AutenticacaoArrecadacao($this->iNumpre,
                                                            "0",
                                                            $this->getConta(),
                                                            $this->getGrupoArrecadacao(),
                                                            $dtAutenticacao,
                                                            $sCaracteristicaPeculiar,
                                                            $iSequencialEmpenho
                                                           );
    if (count($this->aRecursos)  == 1) {

      $oAutenticacaoArrecadacao->setCodigoRecurso($this->aRecursos[0]);
    }

    $oAutenticacaoArrecadacao->autenticar();
    return true;
  }

  function estornarRecibo($iNumpre, $sCaracteristicaPeculiar=null, $iSequencialEmpenho = null, $dataLancamento = null) {

  if (!db_utils::inTransaction()) {
      throw new ReciboException("Erro [0] - Não existe Transação Ativa.");
    }
    if ($iNumpre == null) {
      throw new ReciboException("Erro [1] -  Código da Arrecadação não informado.");
    }
    if ($this->getConta() == null) {
      throw new ReciboException("Erro [2] -  Conta pagadora não informada.");
    }

    $oAutenticacaoArrecadacao = new AutenticacaoArrecadacao($iNumpre, "0", $this->getConta(), $this->getGrupoArrecadacao(), $dataLancamento ?? null, $sCaracteristicaPeculiar, $iSequencialEmpenho);
    if (count($this->aRecursos)  == 1) {
      $oAutenticacaoArrecadacao->setCodigoRecurso($this->aRecursos[0]);
    }
    $oAutenticacaoArrecadacao->estornar($dataLancamento ?? null);
    return true;
  }

  /**
   * Método que executa os lancamentos contabeis de uma receita extra-orcamentaria
   * @param integer $iId
   * @param date $dtLancamento
   * @param integer $iAutent
   * @param booelan $lEstorno
   */
  private function executarLancamentoContabil($iId, $dtLancamento, $iAutent, $lEstorno=false, $sCaracteristicaPeculiar=null) {

    $iCodigoDocumento = 160;
    $oDaoCorrente = db_utils::getDao('corrente');
    $sql = $oDaoCorrente->sql_query_arrecadacao_extra($iId, $dtLancamento, $iAutent);
    $sCampoValorEstorno = 'arrecada';
    if ($lEstorno) {

      $sql = $oDaoCorrente->sql_query_estorno_arrecadacao_extra($iId, $dtLancamento, $iAutent);
      $iCodigoDocumento = 162;
      $sCampoValorEstorno = 'estorna';
    }

    $rsBuscaAutenticacao = db_query($sql);
    $iTotalLinhas        = pg_num_rows($rsBuscaAutenticacao);
    for ($iRowAutenticacao = 0; $iRowAutenticacao < $iTotalLinhas; $iRowAutenticacao++) {

      $oDadoAutenticacao = db_utils::fieldsMemory($rsBuscaAutenticacao, $iRowAutenticacao);

      $sObservacaoHistorico = "Arrecadação de Receita Extra-Orçamentária";
      if ($oDadoAutenticacao->k12_histcor != "") {
        $sObservacaoHistorico = $oDadoAutenticacao->k12_histcor;
      }

      $oContaCorrenteDetalhe = new ContaCorrenteDetalhe();

      $oLancamentoAuxiliar = new LancamentoAuxiliarArrecadacaoReceitaExtraOrcamentaria();
      $oLancamentoAuxiliar->setObservacaoHistorico($sObservacaoHistorico. "{$sCampoValorEstorno}:{$iRowAutenticacao}");
      $oLancamentoAuxiliar->setValorTotal($oDadoAutenticacao->$sCampoValorEstorno);
      $oLancamentoAuxiliar->setHistorico(9500);
      $oLancamentoAuxiliar->setContaCredito($oDadoAutenticacao->k02_reduz);
      $oLancamentoAuxiliar->setContaDebito($oDadoAutenticacao->k12_conta);
      $oLancamentoAuxiliar->setAutenticacao($iId);
      $oLancamentoAuxiliar->setDataAutenticacao($dtLancamento);
      $oLancamentoAuxiliar->setAutenticadora($iAutent);
      $oLancamentoAuxiliar->setContaCorrenteDetalhe($oContaCorrenteDetalhe);

      $oLancamentoAuxiliar->setEstorno($lEstorno);
      if (count($this->aRecursos)  == 1) {
        $oLancamentoAuxiliar->setCodigoRecurso($this->aRecursos[0]);
      }
      if (!empty($sCaracteristicaPeculiar)) {
        $oLancamentoAuxiliar->setCaracteristicaPeculiar($sCaracteristicaPeculiar);
      }

      $oEventoContabil = new EventoContabil($iCodigoDocumento, db_getsession("DB_anousu"));
      $oEventoContabil->executaLancamento($oLancamentoAuxiliar, $dtLancamento);
    }
  }


  /**
   * Retorna Numpre do recibo
   * @return number
   */
  function getNumpreRecibo() {
  	return $this->iNumpre;
  }

  /**
   * Define numpre novo do recibo
   * @param integer $iNumpre
   */
  function setNumnov($iNumpre){
  	$this->iNumpre = $iNumpre;
  }

  /**
   * Define a data de vencimento do recibo
   * @param integer $dtDataVenc
   */
  function setDataVencimentoRecibo($dtDataVenc){
  	$this->dtVencRecibo = $dtDataVenc;
  }

  /**
   * Retorna a data de vencimento do recibo
   * @return string
   */
  function getDataVencimentoRecibo(){
    return $this->dtVencRecibo;
  }

  function getDataVencimento() {
    return $this->dtVencRecibo;

  }
  /**
   * Retorna o array de débitos(numpre) do recibo gerado/a ser gerado
   * @return array;
   */
  function getDebitosRecibo(){
  	return $this->aNumpres;
  }

  /**
   * Define o exercicio que o recibo vai ser gerado
   * @param integer $iAnoUsu
   */
  function setExercicioRecibo($iAnoUsu){
  	$this->iAnoUsu = $iAnoUsu;
  }

  /**
   * Buscamos o total do recibo conforme o tipo do mesmo
   * Caso o tipo seja 1, buscamos as informações na tabela 'recibo'
   * Caso o tipo seja 2, buscamos as informações na tabela 'recibopaga'
   * @return number
   */
  function getTotalRecibo() {

    switch ($this->iTipoEmissao) {

      /**
       * Se o recibo for do tipo 1 buscamos o valor do mesmo na tabela 'recibo'
       */
      case 1:

      	$sNomeTabela  = "recibo";
      	$sWhereRecibo = "k00_numpre = {$this->getNumpreRecibo()}";
      break;

      /**
       * Seo recibo for do tipo 2 buscamos o valor do mesmo na tabela 'recibopaga'
       */
      case 2:

      	$sNomeTabela  = "recibopaga";
      	$sWhereRecibo = "k00_numnov = {$this->getNumpreRecibo()}";
      break;
    }

    $oDaoRecibo      = db_utils::getDao($sNomeTabela);
    $sSqlBuscaRecibo = $oDaoRecibo->sql_query_file(null, "coalesce(sum(k00_valor), 0) as soma_k00_valor", null, $sWhereRecibo);
    $rsBuscaRecibo   = $oDaoRecibo->sql_record($sSqlBuscaRecibo);

    return db_utils::fieldsMemory($rsBuscaRecibo, 0)->soma_k00_valor;
  }

    /**
     * Retorna o total do recibo incluindo a taxa de expediente
     * vinculada ao tipo de debito
     * @return float
     */
    public function getTotalReciboComTaxaExpediente(): float
    {
        $totalRecibo = (float) $this->getTotalRecibo();
        $debitos = current($this->getDebitosRecibo());

        if(!$debitos) {
            return $totalRecibo;
        }

        $arretipo = Arretipo::query()->where('k00_tipo', $debitos->k00_tipo)->firstOrFail();
        $valorTaxaExpediente = (float) $arretipo->k00_txban;
        return $totalRecibo + $valorTaxaExpediente;
    }

  /**
   * Cancela o Recibo
   * @return bool
   */
  public function cancelar($sMotivoCancelamento) {

  	/**
  	 * Valida a conexão
  	 */
  	if (!db_utils::inTransaction()) {
  		throw new ReciboException("Não existe Transação Ativa Para efetuar o Cancelamento.".pg_last_error());
  	}
  	/**
  	 * Valida se é recibo avulso
  	 */
  	if ($this->getTipoEmissao() == 1) {
  	  throw new ReciboException("Não é possivel efetuar o cancelamento de um Recibo Avulso. ");
  	}
  	$oDaoCancReciboPaga = db_utils::getDao("cancrecibopaga");

  	$oDaoCancReciboPaga->k134_numnov  = $this->getNumpreRecibo();
  	$oDaoCancReciboPaga->k134_motivo  = $sMotivoCancelamento;
  	$oDaoCancReciboPaga->k134_data    = date("Y-m-d", db_getsession("DB_datausu") );
  	$oDaoCancReciboPaga->k134_usuario = db_getsession("DB_id_usuario");
  	$oDaoCancReciboPaga->incluir(null);

  	if ($oDaoCancReciboPaga->erro_status == "0") {
  		throw new ReciboException("Erro ao Cancelar Recibo:".$oDaoCancReciboPaga->erro_msg);
  	}
    return true;
  }


  /**
   * Verifica se o Recibo é valido.
   * @return boolean
   */
  public function isValido() {

     $oHoje       = new DBDate( date("y-m-d", db_getsession("DB_datausu")) );
     $oDataRecibo = new DBDate( $this->getDataVencimentoRecibo() );

     if ( $oHoje->getTimeStamp() <= $oDataRecibo->getTimeStamp() ) {
       return true;
     }
     return false;
  }

  /**
   * Retorna instancias de Recibo apartir de um numpre de debito.
   *
   * @param integer $iNumpre
   * @throws DBException - Quando Houver erro de query
   * @return Recibo[]
   */
  public static function getRecibosByNumpreDebito( $iNumpre ) {

    $oDaoRecibopaga = new cl_recibopaga();
    $sSqlRecibos    = $oDaoRecibopaga->sql_query_file(null, 'k00_numnov', null, "k00_numpre = {$iNumpre}");
    $rsRecibos      = db_query($sSqlRecibos);

    if ( !$rsRecibos ) {
      throw new DBException("Erro ao consultar recibos do numpre {$iNumpre}. Erro:\n" . pg_last_error() );
    }

    $aRecibos       = db_utils::getCollectionByRecord($rsRecibos);
    $aRecibosNumpre = array();

    foreach ($aRecibos as $oRecibo) {
      $aRecibosNumpre[] = new Recibo(null, null, null, $oRecibo->k00_numnov);
    }

    return $aRecibosNumpre;

  }

}
