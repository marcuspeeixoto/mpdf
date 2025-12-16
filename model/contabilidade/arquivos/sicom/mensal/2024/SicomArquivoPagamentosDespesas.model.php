<?php
require_once("model/iPadArquivoBaseCSV.interface.php");
require_once("model/contabilidade/arquivos/sicom/SicomArquivoBase.model.php");

require_once("classes/db_ops102024_classe.php");
require_once("classes/db_ops112024_classe.php");
require_once("classes/db_ops122024_classe.php");
require_once("classes/db_ops132024_classe.php");

require_once("model/contabilidade/arquivos/sicom/mensal/geradores/2024/GerarOPS.model.php");

require_once("model/orcamento/DeParaRecurso.model.php");

/**
 * Pagamento das Despesas Sicom Acompanhamento Mensal
 * @author Marcelo
 * @package Contabilidade
 */
class SicomArquivoPagamentosDespesas extends SicomArquivoBase implements iPadArquivoBaseCSV
{

  /**
   *
   * Codigo do layout. (db_layouttxt.db50_codigo)
   * @var Integer
   */
  protected $iCodigoLayout = 172;

  /**
   *
   * Nome do arquivo a ser criado
   * @var String
   */
  protected $sNomeArquivo = 'OPS';

  /**
   * @var array Fontes encerradas em 2024
   */
  protected $aFontesEncerradas = array('148', '149', '150', '151', '152', '248', '249', '250', '251', '252');

  private $oDeParaRecurso;

  /**
   *
   * Construtor da classe
   */
  public function __construct()
  {
    $this->oDeParaRecurso = new DeParaRecurso();
  }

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
   *metodo para passar os dados das Acoes e Metas pada o $this->aDados
   */
  public function getCampos()
  {

  }

  /**
   * selecionar os dados dos pagamentos de despesa do mes para gerar o arquivo
   * @see iPadArquivoBase::gerarDados()
   */
  public function gerarDados()
  {


    $clops10 = new cl_ops102024();
    $clops11 = new cl_ops112024();
    $clops12 = new cl_ops122024();
    $clops13 = new cl_ops132024();

      $sSqlUnidade = "SELECT * FROM infocomplementares
                      WHERE si08_anousu = " . db_getsession("DB_anousu") . "
                        AND si08_instit = " . db_getsession("DB_instit");

      $rsResultUnidade = db_query($sSqlUnidade);
      $sTrataCodUnidade = db_utils::fieldsMemory($rsResultUnidade, 0)->si08_tratacodunidade;

    db_inicio_transacao();

      $informacoesRegistro = [
          ['clops' => $clops13, 'campoMes' => 'si135_mes', 'campoInstituicao' => 'si135_instit', 'identificador' => 13, 'mensagemErro' => 'Erro registro 13:'],
          ['clops' => $clops12, 'campoMes' => 'si134_mes', 'campoInstituicao' => 'si134_instit', 'identificador' => 12, 'mensagemErro' => 'Erro registro 12:'],
          ['clops' => $clops11, 'campoMes' => 'si133_mes', 'campoInstituicao' => 'si133_instit', 'identificador' => 11, 'mensagemErro' => 'Erro registro 11:'],
          ['clops' => $clops10, 'campoMes' => 'si132_mes', 'campoInstituicao' => 'si132_instit', 'identificador' => 10, 'mensagemErro' => 'Erro registro 10:'],
      ];

      foreach ($informacoesRegistro as $info) {
          $valorMes = $this->sDataFinal['5'] . $this->sDataFinal['6'];
          $this->tratamentoExclusao($info['clops'], $info['campoMes'], $info['campoInstituicao'], $info['mensagemErro'], $valorMes);
      }

    $sSql = "SELECT 10 AS tiporesgistro,
                   si09_codorgaotce AS codorgao,
                   lpad((CASE
                             WHEN o40_codtri = '0'
                                  OR NULL THEN o40_orgao::varchar
                             ELSE o40_codtri
                         END),2,0)||lpad((CASE
                                              WHEN o41_codtri = '0'
                                                   OR NULL THEN o41_unidade::varchar
                                              ELSE o41_codtri
                                          END),3,0) AS codunidadesub,
                   c71_codlan||lpad(e50_codord,10,0) AS nroop,
                   c80_data AS dtpagamento,
                   c70_valor AS valor,
                   e50_obs AS especificacaoop,
                   o41_ordpagamento,
                   o41_orgao,
                   o41_unidade,
                   o41_anousu,
                   o.z01_cgccpf AS cpfresppgto,
                   e50_codord AS ordem,
                   e60_numemp,
                   o41_subunidade AS subunidade,
                   c71_codlan AS lancamento,
                   CASE
       		            WHEN c72_complem ILIKE 'Referente%' THEN 1
       		            ELSE 0
   		           END AS retencao
            FROM pagordem
            JOIN pagordemele ON e53_codord = e50_codord
            JOIN empempenho ON e50_numemp = e60_numemp
            JOIN orcdotacao ON (e60_anousu, e60_coddot) = (o58_anousu, o58_coddot)
            JOIN orcunidade ON (o58_anousu, o58_orgao, o58_unidade) = (o41_anousu, o41_orgao, o41_unidade)
            JOIN orcorgao ON (o40_orgao, o40_anousu) = (o41_orgao, o41_anousu)
            JOIN conlancamord ON c80_codord = e50_codord
            JOIN conlancamdoc ON c71_codlan = c80_codlan
            JOIN conlancam ON c70_codlan = c71_codlan
            LEFT JOIN conlancamcompl ON c72_codlan = c71_codlan
            LEFT JOIN db_usuacgm ON id_usuario = e50_id_usuario
            LEFT JOIN infocomplementaresinstit ON si09_instit = e60_instit
            LEFT JOIN cgm o ON o.z01_numcgm = o41_ordpagamento
            WHERE c80_data BETWEEN '" . $this->sDataInicial . "' AND '" . $this->sDataFinal . "'
              AND c71_coddoc IN (5, 35, 37)
              AND e60_instit = " . db_getsession("DB_instit") . "
            ORDER BY e50_codord, c70_valor";

    $rsEmpenhosPagosGeral = db_query($sSql);

    //$aCaracteres = array("Â°",chr(13),chr(10),"'",);
    // matriz de entrada
    $what = array( 'ä','ã','à','á','â','ê','ë','è','é','ï','ì','í','ö','õ','ò','ó','ô','ü','ù','ú','û',
    'Ä','Ã','À','Á','Â','Ê','Ë','È','É','Ï','Ì','Í','Ö','Õ','Ò','Ó','Ô','Ü','Ù','Ú','Û',
    'ñ','Ñ','ç','Ç','-','(',')',',',';',':','|','!','"','#','$','%','&','/','=','?','~','^','>','<','ª','°', "°",chr(13),chr(10),"'");

    // matriz de saída
    $by = array( 'a','a','a','a','a','e','e','e','e','i','i','i','o','o','o','o','o','u','u','u','u',
    'A','A','A','A','A','E','E','E','E','I','I','I','O','O','O','O','O','U','U','U','U',
    'n','N','c','C',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ',' ', " "," "," "," ");
    $aInformado = array();
    for ($iCont = 0; $iCont < pg_num_rows($rsEmpenhosPagosGeral); $iCont++) {

      $oEmpPago = db_utils::fieldsMemory($rsEmpenhosPagosGeral, $iCont);

      /**
       * pegar quantidade de extornos
       */


      $sSqlExtornos = "SELECT sum(c70_valor) AS valor
                       FROM conlancamdoc
                       JOIN conhistdoc ON c53_coddoc = c71_coddoc
                       JOIN conlancamord ON c71_codlan = c80_codlan
                       JOIN conlancam ON c70_codlan = c71_codlan
                       WHERE c53_tipo IN (31, 30)
                         AND c80_codord = {$oEmpPago->ordem}
                         AND c70_data BETWEEN  '{$this->sDataInicial}'  AND '{$this->sDataFinal}'";
      $rsQuantExtornos = db_query($sSqlExtornos);

      if (db_utils::fieldsMemory($rsQuantExtornos, 0)->valor == "" || db_utils::fieldsMemory($rsQuantExtornos, 0)->valor > 0) {
        $sHash = $oEmpPago->ordem;

        if (!isset($aInformado[$sHash])) {

          $clops10 = new cl_ops102024();

            if (($sTrataCodUnidade == 2) && ($oEmpPago->subunidade != '' && $oEmpPago->subunidade != 0)) {

                $sCodUnidade  = $oEmpPago->codunidadesub;
                $sCodUnidade .= str_pad($oEmpPago->subunidade, 3, "0", STR_PAD_LEFT);

            } else {

                $sCodUnidade  = $oEmpPago->codunidadesub;

            }
          /*
           * Verifica se o empenho existe na tabela dotacaorpsicom
           * Caso exista, busca os dados da dotaÃ§Ã£o.
           * */
          $sSqlDotacaoRpSicom = "select * from dotacaorpsicom where si177_numemp = {$oEmpPago->e60_numemp}";
          $iFonteAlterada = '0';
          if (pg_num_rows(db_query($sSqlDotacaoRpSicom)) > 0) {
            $aDotacaoRpSicom = db_utils::getColectionByRecord(db_query($sSqlDotacaoRpSicom));
            $iFonteAlterada = str_pad($aDotacaoRpSicom[0]->si177_codfontrecursos, 3, "0", STR_PAD_LEFT);
            $clops10->si132_codorgao = str_pad($aDotacaoRpSicom[0]->si177_codorgaotce, 2, "0", STR_PAD_LEFT);
            $clops10->si132_codunidadesub = strlen($aDotacaoRpSicom[0]->si177_codunidadesub) != 5 && strlen($aDotacaoRpSicom[0]->si177_codunidadesub) != 8 ? "0" . $aDotacaoRpSicom[0]->si177_codunidadesub : $aDotacaoRpSicom[0]->si177_codunidadesub;
          } else {
            $clops10->si132_codorgao = $oEmpPago->codorgao;
            $clops10->si132_codunidadesub = $sCodUnidade;
          }
          $clops10->si132_tiporegistro = $oEmpPago->tiporesgistro;
          $clops10->si132_nroop = $oEmpPago->nroop;
          $clops10->si132_dtpagamento = $oEmpPago->dtpagamento;
          $clops10->si132_vlop = $oEmpPago->valor;
          $clops10->si132_especificacaoop = $oEmpPago->especificacaoop == '' ? 'SEM HISTORICO'
            : trim(preg_replace("/[^a-zA-Z0-9 ]/", "", substr(str_replace($what, $by, $oEmpPago->especificacaoop), 0, 500)));
          $clops10->si132_cpfresppgto = substr($oEmpPago->cpfresppgto, 0, 11);
          $clops10->si132_mes = $this->sDataFinal['5'] . $this->sDataFinal['6'];
          $clops10->si132_instit = db_getsession("DB_instit");
          $clops10->retencao = 0;

          $clops10->incluir(null);
          if ($clops10->erro_status == 0) {

            throw new Exception($clops10->erro_msg);
          }
          $aInformado[$sHash] = $clops10;

          $sSql11 = " SELECT tiporegistro, codreduzidoop, codunidadesub, nroop, tipopagamento, nroempenho, dtempenho, nroliquidacao, dtliquidacao,
                             codfontrecursos, sum(valorfonte) AS valorfonte, o15_codigo, e60_emendaparlamentar,
                            e60_esferaemendaparlamentar, tipodocumentocredor,e60_codco, nrodocumento, codorgaoempop, codunidadeempop, subunidade, tipodespesa
                      FROM
                          (SELECT 11 AS tiporegistro,
                                  c71_codlan||e50_codord AS codreduzidoop,
                                  lpad((CASE
                                            WHEN o40_codtri = '0'
                                                 OR NULL THEN o40_orgao::varchar
                                            ELSE o40_codtri
                                        END),2,0)||lpad((CASE
                                                             WHEN o41_codtri = '0'
                                                                  OR NULL THEN o41_unidade::varchar
                                                             ELSE o41_codtri
                                                         END),3,0) AS codunidadesub,
                                  c71_codlan||lpad(e50_codord,10,0) AS nroop,
                                  CASE
                                      WHEN c71_coddoc = 35 THEN 3
                                      WHEN c71_coddoc = 37 THEN 4
                                      WHEN substr(o56_elemento,2,2) = '46' THEN 2
                                      ELSE 1
                                  END AS tipopagamento,
                                  e60_codemp AS nroempenho,
                                  e60_emiss AS dtempenho,
                                  CASE
                                      WHEN date_part('year',e50_data) < 2024 THEN e71_codnota::varchar /*nao alterar esse ano*/
                                      ELSE (rpad(e71_codnota::varchar,9,'0') || lpad(e71_codord::varchar,9,'0'))
                                  END AS nroliquidacao,
                                  e50_data AS dtliquidacao,
                                  o15_codtri AS codfontrecursos,
                                  o15_codigo as o15_codigo,
                                  e60_emendaparlamentar,
                            e60_esferaemendaparlamentar,
                            e60_codco,
                                  c70_valor AS valorfonte,
                                  CASE
                                      WHEN length(forn.z01_cgccpf) = 11 THEN 1
                                      ELSE 2
                                  END AS tipodocumentocredor,
                                  forn.z01_cgccpf AS nrodocumento,
                                  ' '::char AS codorgaoempop,
                                  ' '::char AS codunidadeempop,
                                  e60_instit AS instituicao,
                                  o41_subunidade AS subunidade,
                                  e60_tipodespesa AS tipodespesa
                           FROM pagordem
                           JOIN pagordemele ON e53_codord = e50_codord
                           JOIN empempenho ON e50_numemp = e60_numemp
                           JOIN orcdotacao ON o58_anousu = e60_anousu AND e60_coddot = o58_coddot
                           JOIN orcunidade ON o58_anousu = o41_anousu AND o58_orgao = o41_orgao AND o58_unidade =o41_unidade
                           JOIN orcorgao ON o40_orgao = o41_orgao AND o40_anousu = o41_anousu
                           JOIN conlancamord ON c80_codord = e50_codord
                           JOIN conlancamdoc ON c71_codlan = c80_codlan
                           JOIN conlancam ON c70_codlan = c71_codlan
                           JOIN orcelemento ON o58_codele = o56_codele AND o58_anousu = o56_anousu
                           JOIN orctiporec ON o58_codigo = o15_codigo
                           JOIN cgm forn ON e60_numcgm = forn.z01_numcgm
                           JOIN pagordemnota ON e71_codord = e50_codord
                           LEFT JOIN infocomplementaresinstit ON si09_instit = e60_instit
                           WHERE c71_data BETWEEN '" . $this->sDataInicial . "' AND '" . $this->sDataFinal . "'
                             AND c71_coddoc IN (5, 35, 37)
                             AND e50_codord = {$oEmpPago->ordem}
                             AND c71_codlan = {$oEmpPago->lancamento}
                           ORDER BY c71_codlan) AS pagamentos
                      GROUP BY tiporegistro, codreduzidoop, codunidadesub, nroop, tipopagamento, nroempenho, dtempenho, nroliquidacao,
                               dtliquidacao, codfontrecursos, tipodocumentocredor, nrodocumento, codorgaoempop, codunidadeempop, subunidade, o15_codigo,e60_emendaparlamentar,
                               e60_esferaemendaparlamentar, tipodespesa, e60_codco ";

          $rsPagOrd11 = db_query($sSql11);

          $reg11 = db_utils::fieldsMemory($rsPagOrd11, 0);

          if (pg_num_rows($rsPagOrd11) > 0) {
            $clops11 = new cl_ops112024();
           
            if ($reg11->subunidade != '' && $reg11->subunidade != 0) {
              $reg11->codunidadesub .= str_pad($reg11->subunidade, 3, "0", STR_PAD_LEFT);
            }
            $clops11->si133_tiporegistro = $reg11->tiporegistro;
            $clops11->si133_codreduzidoop = $reg11->codreduzidoop;
            $clops11->si133_codunidadesub = $clops10->si132_codunidadesub;
            $clops11->si133_nroop = $oEmpPago->nroop;
            $clops11->si133_dtpagamento = $oEmpPago->dtpagamento;
            $clops11->si133_tipopagamento = $reg11->tipopagamento;
            $clops11->si133_nroempenho = $reg11->nroempenho;
            $clops11->si133_dtempenho = $reg11->dtempenho;
            if($reg11->tipopagamento == 3){
                $clops11->si133_nroliquidacao = "";
                $clops11->si133_dtliquidacao = "";
            }else{
                $clops11->si133_nroliquidacao = $reg11->nroliquidacao;
                $clops11->si133_dtliquidacao = $reg11->dtliquidacao;
            }
            
            $clops11->si133_codfontrecursos = $this->oDeParaRecurso->getDePara($reg11->o15_codigo);
            $clops11->si133_codco = $reg11->e60_codco;
            $clops11->si133_valorfonte = $oEmpPago->valor;
            $clops11->si133_tipodocumentocredor = $reg11->tipodocumentocredor;
            $clops11->si133_nrodocumento = $reg11->nrodocumento;
            $clops11->si133_codorgaoempop = $reg11->codorgaoempop;
            $clops11->si133_codunidadeempop = $reg11->codunidadeempop;
            $clops11->si133_mes = $this->sDataFinal['5'] . $this->sDataFinal['6'];
            $clops11->si133_reg10 = $clops10->si132_sequencial;
            $clops11->si133_instit = db_getsession("DB_instit");


            $clops11->incluir(null);
            if ($clops11->erro_status == 0) {
              throw new Exception($clops11->erro_msg);
            }

          }

          $anoSessao = db_getsession("DB_anousu");
          $institSessao = db_getsession("DB_instit");

          $sSql12 = $clops12->sqlReg12($anoSessao, $oEmpPago, $institSessao);

          $rsPagOrd12 = db_query($sSql12);

          $reg12 = db_utils::fieldsMemory($rsPagOrd12, 0);

          /**
           * Será feito consulta para ver se houveram retencoes para esse movimento da OP
           * e essa consulta definirá se será montado o Reg. 13 para esse movimento da OP.
           */
          list($sqlReten, $nVolorOp, $saldopag) = $clops12->verificaRetencao($reg12, $oEmpPago, $aInformado[$sHash], $this->sDataInicial, $this->sDataFinal);

           if (pg_num_rows($rsPagOrd12) > 0 && $reg12->codctb != '') {
                $clops12 = new cl_ops122024();

                $where = " WHERE si95_instit = {$institSessao}
                             AND c61_reduz = {$reg12->codctb}
                             AND c61_anousu = {$anoSessao}";

                $sSqlContaPagFont = $clops12->validaCtaExist($where);

                $rsResultContaPag = db_query($sSqlContaPagFont) or die($sSqlContaPagFont . " teste1");

                $ContaPag = db_utils::fieldsMemory($rsResultContaPag)->contapag;;

                $clops12->si134_tiporegistro = $reg12->tiporegistro;
                $clops12->si134_codreduzidoop = $reg11->codreduzidoop;
                $clops12->si134_tipodocumentoop = $reg12->tipodocumentoop;
                $clops12->si134_nrodocumento = ($reg12->tipodocumentoop == '99' && $reg12->e81_numdoc != '') ? ' ' : $reg12->nrodocumento;
                $clops12->si134_codctb = $ContaPag;
                $clops12->si134_codfontectb = $clops11->si133_codfontrecursos;
                if ($reg12->tipodocumentoop == '99' && $reg12->e81_numdoc != '') {
                    $clops12->si134_desctipodocumentoop = $reg12->e81_numdoc;
                } elseif ($reg12->tipodocumentoop == '99') {
                    $clops12->si134_desctipodocumentoop = 'TED';
                } else {
                    $clops12->si134_desctipodocumentoop = ' ';
                }
                $clops12->si134_dtemissao = $reg12->dtemissao;
                $clops12->si134_vldocumento = $nVolorOp;
                $clops12->si134_mes = $this->sDataFinal['5'] . $this->sDataFinal['6'];
                $clops12->si134_reg10 = $clops10->si132_sequencial;
                $clops12->si134_instit = db_getsession("DB_instit");
          } else {

                $fromLanc = true;

                $where = " WHERE si95_instit = {$institSessao}
                             AND c82_codlan = {$oEmpPago->lancamento}
                             AND c61_anousu = {$anoSessao}
                             AND si95_mes <= " . $this->sDataFinal['5'] . $this->sDataFinal['6'];

                $sSqlContaPagFont = $clops12->validaCtaExist($where, $fromLanc);

                $rsResultContaPag = db_query($sSqlContaPagFont) or die($sSqlContaPagFont . " teste2");

                $ContaPag2 = db_utils::fieldsMemory($rsResultContaPag)->contapag;

                $FontContaPag2 = db_utils::fieldsMemory($rsResultContaPag)->fonte;

                $sSqlDocOp = $clops12->verificaDocumentoOp($oEmpPago);

                $oDocOp = db_utils::fieldsMemory(db_query($sSqlDocOp));

                $clops12 = new cl_ops122024();

                $clops12->si134_tiporegistro = 12;
                $clops12->si134_codreduzidoop = $reg11->codreduzidoop;
                $clops12->si134_tipodocumentoop = $oDocOp->tipodocumentoop;
                $clops12->si134_nrodocumento = ($oDocOp->tipodocumentoop == '99' && $oDocOp->e81_numdoc != '') ? ' ' : $oDocOp->nrodocumento;
                $clops12->si134_codctb = $ContaPag2;
                $clops12->si134_codfontectb = $clops11->si133_codfontrecursos;
                if ($oDocOp->tipodocumentoop == '99' && $oDocOp->e81_numdoc != '') {
                  $clops12->si134_desctipodocumentoop = $oDocOp->e81_numdoc;
                } elseif ($oDocOp->tipodocumentoop == '99') {
                  $clops12->si134_desctipodocumentoop = 'TED';
                } else {
                  $clops12->si134_desctipodocumentoop = ' ';
                }
                $clops12->si134_dtemissao = $oEmpPago->dtpagamento;
                $clops12->si134_vldocumento = $nVolorOp;
                $clops12->si134_mes = $this->sDataFinal['5'] . $this->sDataFinal['6'];
                $clops12->si134_reg10 = $clops10->si132_sequencial;
                $clops12->si134_instit = db_getsession("DB_instit");
          }

          $clops12->incluir(null);
          if ($clops12->erro_status == 0) {
            throw new Exception($clops12->erro_msg);
          }
          $nVolorOp = 0;
          if ($saldopag > 0 && $aInformado[$sHash]->retencao == 1) {
            $sSql13 = "SELECT 13 AS tiporegistro,
                              e20_pagordem AS codreduzidoop,
                              CASE
                                  WHEN substr(k02_estorc,1,9) IN ('411130311', '411130341', '411180231') THEN 1
                                  ELSE c60_tipolancamento
                              END AS c60_tipolancamento,
                              CASE
                                  WHEN substr(k02_estorc,1,9) = '411180231' THEN 4
                                  WHEN substr(k02_estorc,1,9) IN ('411130311', '411130341') THEN 3
                                  ELSE c60_subtipolancamento
                              END AS c60_subtipolancamento,
                              CASE
                                 WHEN k02_reduz IS NULL THEN k02_codrec
                                 ELSE k02_reduz
                              END AS k02_reduz,
                              CASE
                                  WHEN e21_retencaotipocalc = 5 OR substr(k02_estorc,1,9)::integer = 411180231 THEN 4
                                  WHEN e21_retencaotipocalc IN (3, 4, 7) THEN 1
                                  WHEN e21_retencaotipocalc IN (1, 2) OR substr(k02_estorc,1,9)::integer IN (411130311, 411130341) THEN 3
                                  ELSE lpad(k02_reduz,4,0)::integer
                              END AS tiporetencao,
                              CASE
                                  WHEN e21_retencaotipocalc NOT IN (1, 2, 3, 4, 5, 7) THEN e21_descricao
                                  ELSE NULL
                              END AS descricaoretencao,
                              e23_valorretencao AS vlrentencao
                       FROM retencaopagordem
                       JOIN retencaoreceitas ON e23_retencaopagordem = e20_sequencial
                       JOIN retencaotiporec ON e23_retencaotiporec = e21_sequencial
                       LEFT JOIN tabrec tr ON tr.k02_codigo = e21_receita
                       LEFT JOIN tabplan tp ON tp.k02_codigo = tr.k02_codigo AND tp.k02_anousu = " . db_getsession("DB_anousu") . "
                       LEFT JOIN conplano ON (tp.k02_anousu, tp.k02_estpla) = (conplano.c60_anousu, conplano.c60_estrut)
                       LEFT JOIN taborc ON tr.k02_codigo = taborc.k02_codigo AND taborc.k02_anousu = " . db_getsession("DB_anousu") . "
                       JOIN retencaoempagemov on e27_retencaoreceitas = e23_sequencial
                       WHERE e23_recolhido = TRUE";

            if ($reg12->e81_codmov == ''){
                $sSql13 .= " AND (e20_pagordem) = ({$oEmpPago->ordem})";
            } else {
                $sSql13 .= " AND (e20_pagordem, e27_empagemov) = ({$oEmpPago->ordem}, {$reg12->e81_codmov})";
            }
            $sSql13 .= " AND e23_dtcalculo BETWEEN '" . $this->sDataInicial . "' AND '" . $this->sDataFinal . "'";

            $rsPagOrd13 = db_query($sSql13);

            if (pg_num_rows($rsPagOrd13) > 0 && $aInformado[$sHash]->retencao == 1) {

              $aOps23 = array();
              $subTipo = array(1, 2, 3, 4);
              for ($iCont13 = 0; $iCont13 < pg_num_rows($rsPagOrd13); $iCont13++) {

                $reg13 = db_utils::fieldsMemory($rsPagOrd13, $iCont13);
                $sHash = $reg13->tiporetencao . $reg13->codreduzidoop;
                if ($reg13->c60_tipolancamento == 1){
                  $sHash .= $reg13->c60_tipolancamento.$reg13->c60_subtipolancamento;
                }

                if (!isset($aOps23[$sHash])) {
                  $clops13 = new stdClass();

                  $clops13->si135_tiporegistro = $reg13->tiporegistro;
                  $clops13->si135_codreduzidoop = $reg11->codreduzidoop;

                  if ($reg13->c60_tipolancamento == 1){
                    $clops13->si135_tiporetencao = $reg13->c60_subtipolancamento;
                  } elseif ($reg13->c60_tipolancamento != 1 && !empty($reg13->c60_subtipolancamento)) {
                    $clops13->si135_tiporetencao = substr($reg13->c60_tipolancamento, 0, 2).substr($reg13->c60_subtipolancamento,-2);
                  } else {
                    $clops13->si135_tiporetencao = $reg13->tiporetencao;
                  }

                  if ($reg13->c60_tipolancamento == 1 && in_array($reg13->c60_subtipolancamento, $subTipo)){
                    $clops13->si135_descricaoretencao = " ";
                  } else {
                    $clops13->si135_descricaoretencao = substr($reg13->descricaoretencao, 0, 50);
                  }

                  $clops13->si135_vlretencao = $reg13->vlrentencao;
                  $clops13->si135_mes = $this->sDataFinal['5'] . $this->sDataFinal['6'];
                  $clops13->si135_reg10 = $clops10->si132_sequencial;
                  $clops13->si135_instit = db_getsession("DB_instit");

                  $aOps23[$sHash] = $clops13;
                } else {
                  $aOps23[$sHash]->si135_vlretencao += $reg13->vlrentencao;
                }
              }

              foreach ($aOps23 as $oOps23ag) {

                $clops13 = new cl_ops132024();

                $clops13->si135_tiporegistro = $oOps23ag->si135_tiporegistro;
                $clops13->si135_codreduzidoop = $oOps23ag->si135_codreduzidoop;
                $clops13->si135_tiporetencao = $oOps23ag->si135_tiporetencao;
                $clops13->si135_descricaoretencao = substr($oOps23ag->si135_descricaoretencao, 0, 50);
                $clops13->si135_vlretencao = $oOps23ag->si135_vlretencao;
                $clops13->si135_mes = $oOps23ag->si135_mes;
                $clops13->si135_reg10 = $oOps23ag->si135_reg10;
                $clops13->si135_instit = $oOps23ag->si135_instit;

                $clops13->incluir(null);
                if ($clops13->erro_status == 0) {
                  echo "<pre>";
                  print_r($clops13);
                  throw new Exception($clops13->erro_msg);
                }
              }


            }
          }

        } else {
          /*
           * CASO JA EXISTE UMA ORDEM DE PAGAMENTO INFORMADA NO ARRAY O SISTEMA VERIFICARA NOVAMENTE O LANCAMENTO CONTABIL DE
           * PAGAMENTO PARA INFORMAR COMO UM NOVO PAGAMENTO
           */

          $clops10 = new cl_ops102024();
          if ($oEmpPago->subunidade != '' && $oEmpPago->subunidade != 0) {
            $oEmpPago->codunidadesub .= str_pad($oEmpPago->subunidade, 3, "0", STR_PAD_LEFT);
          }

          /*
          * Verifica se o empenho existe na tabela dotacaorpsicom
          * Caso exista, busca os dados da dotaÃ§Ã£o.
          * */
          $sSqlDotacaoRpSicom = "select * from dotacaorpsicom where si177_numemp = {$oEmpPago->e60_numemp}";
          $iFonteAlterada = '0';
          if (pg_num_rows(db_query($sSqlDotacaoRpSicom)) > 0) {
            $aDotacaoRpSicom = db_utils::getColectionByRecord(db_query($sSqlDotacaoRpSicom));
            $iFonteAlterada = str_pad($aDotacaoRpSicom[0]->si177_codfontrecursos, 3, "0", STR_PAD_LEFT);
            $clops10->si132_codorgao = str_pad($aDotacaoRpSicom[0]->si177_codorgaotce, 2, "0", STR_PAD_LEFT);
            $clops10->si132_codunidadesub = strlen($aDotacaoRpSicom[0]->si177_codunidadesub) != 5 && strlen($aDotacaoRpSicom[0]->si177_codunidadesub) != 8 ? "0" . $aDotacaoRpSicom[0]->si177_codunidadesub : $aDotacaoRpSicom[0]->si177_codunidadesub;
          } else {
            $clops10->si132_codorgao = $oEmpPago->codorgao;
            $clops10->si132_codunidadesub = $oEmpPago->codunidadesub;
          }
          $clops10->si132_tiporegistro = $oEmpPago->tiporesgistro;
          $clops10->si132_nroop = $oEmpPago->nroop;
          $clops10->si132_dtpagamento = $oEmpPago->dtpagamento;
          $clops10->si132_vlop = $oEmpPago->valor;
          $clops10->si132_especificacaoop = $oEmpPago->especificacaoop == '' ? 'SEM HISTORICO'
            : trim(preg_replace("/[^a-zA-Z0-9 ]/", "", substr(str_replace($what, $by, $oEmpPago->especificacaoop), 0, 500)));
          $clops10->si132_cpfresppgto = substr($oEmpPago->cpfresppgto, 0, 11);
          $clops10->si132_mes = $this->sDataFinal['5'] . $this->sDataFinal['6'];
          $clops10->si132_instit = db_getsession("DB_instit");
          $clops10->retencao = 0;

          $clops10->incluir(null);

          if ($clops10->erro_status == 0) {
            throw new Exception($clops10->erro_msg);
          }


          $sSql11 = " SELECT tiporegistro, codreduzidoop, codunidadesub, nroop, tipopagamento, nroempenho, dtempenho, nroliquidacao, dtliquidacao,
                             codfontrecursos, sum(valorfonte) AS valorfonte, tipodocumentocredor, nrodocumento, codorgaoempop, codunidadeempop, subunidade, o15_codigo,  e60_emendaparlamentar,
                                  e60_esferaemendaparlamentar,e60_codco,tipodespesa
                      FROM
                          (SELECT 11 AS tiporegistro,
                                  c71_codlan||e50_codord AS codreduzidoop,
                                  lpad(o58_orgao,2,0)||lpad(o58_unidade,3,0) AS codunidadesub,
                                  c71_codlan||lpad(e50_codord,10,0) AS nroop,
                                  CASE
                                      WHEN substr(o56_elemento,2,2) = '46' THEN 2
                                      WHEN c71_coddoc = 35 THEN 3
                                      WHEN c71_coddoc = 37 THEN 4
                                      ELSE 1
                                  END AS tipopagamento,
                                  e60_codemp AS nroempenho,
                                  e60_emiss AS dtempenho,
                                  e60_emendaparlamentar,
                                  e60_esferaemendaparlamentar,
                                  e60_codco,
                                  CASE
                                      WHEN date_part('year',e50_data) < 2024 THEN e71_codnota::varchar
                                      ELSE (rpad(e71_codnota::varchar,9,'0') || lpad(e71_codord::varchar,9,'0'))
                                  END AS nroliquidacao,
                                  e50_data AS dtliquidacao,
                                  o15_codtri AS codfontrecursos,
                                  c70_valor AS valorfonte,
                                  CASE
                                      WHEN length(forn.z01_cgccpf) = 11 THEN 1
                                      ELSE 2
                                  END AS tipodocumentocredor,
                                  forn.z01_cgccpf AS nrodocumento,
                                  ' '::char AS codorgaoempop,
                                  ' '::char AS codunidadeempop,
                                  e60_instit AS instituicao,
                                  o41_subunidade AS subunidade,
                                  o15_codigo,
                                  e60_tipodespesa AS tipodespesa
                           FROM pagordem
                           JOIN pagordemele ON e53_codord = e50_codord
                           JOIN empempenho ON e50_numemp = e60_numemp
                           JOIN orcdotacao ON o58_anousu = e60_anousu AND e60_coddot = o58_coddot
                           JOIN orcunidade ON o58_anousu = o41_anousu AND o58_orgao = o41_orgao AND o58_unidade =o41_unidade
                           JOIN conlancamord ON c80_codord = e50_codord
                           JOIN conlancamdoc ON c71_codlan = c80_codlan
                           JOIN conlancam ON c70_codlan = c71_codlan
                           JOIN orcelemento ON o58_codele = o56_codele AND o58_anousu = o56_anousu
                           JOIN orctiporec ON o58_codigo = o15_codigo
                           JOIN cgm forn ON e60_numcgm = forn.z01_numcgm
                           JOIN pagordemnota ON e71_codord = e50_codord
                           LEFT JOIN infocomplementaresinstit ON si09_instit = e60_instit
                           WHERE c71_data BETWEEN '" . $this->sDataInicial . "' AND '" . $this->sDataFinal . "'
                             AND c71_coddoc IN (5, 35, 37)
                             AND e50_codord = {$oEmpPago->ordem}
                             AND c71_codlan = {$oEmpPago->lancamento}
                           ORDER BY c71_codlan) AS pagamentos
                      GROUP BY tiporegistro, codreduzidoop, codunidadesub, nroop, tipopagamento, nroempenho, dtempenho, nroliquidacao,
                               dtliquidacao, codfontrecursos, tipodocumentocredor, nrodocumento, codorgaoempop, codunidadeempop, subunidade,
                               o15_codigo, e60_emendaparlamentar,
                               e60_esferaemendaparlamentar,tipodespesa,e60_codco ";

          $rsPagOrd11 = db_query($sSql11);

          $reg11 = db_utils::fieldsMemory($rsPagOrd11, 0);

          if (pg_num_rows($rsPagOrd11) > 0) {
            $clops11 = new cl_ops112024();
            
            if ($reg11->subunidade != '' && $reg11->subunidade != 0) {
              $reg11->codunidadesub .= str_pad($reg11->subunidade, 3, "0", STR_PAD_LEFT);
            }
            $clops11->si133_tiporegistro = $reg11->tiporegistro;
            $clops11->si133_codreduzidoop = $reg11->codreduzidoop;
            $clops11->si133_codunidadesub = $clops10->si132_codunidadesub;
            $clops11->si133_nroop = $oEmpPago->nroop;
            $clops11->si133_dtpagamento = $oEmpPago->dtpagamento;
            $clops11->si133_tipopagamento = $reg11->tipopagamento;
            $clops11->si133_nroempenho = $reg11->nroempenho;
            $clops11->si133_dtempenho = $reg11->dtempenho;
              if($reg11->tipopagamento == 3){
                  $clops11->si133_nroliquidacao = "";
                  $clops11->si133_dtliquidacao = "";
              }else{
                  $clops11->si133_nroliquidacao = $reg11->nroliquidacao;
                  $clops11->si133_dtliquidacao = $reg11->dtliquidacao;
              }
            $clops11->si133_codfontrecursos = $this->oDeParaRecurso->getDePara($reg11->o15_codigo);
            $clops11->si133_codco = $reg11->e60_codco;
            $clops11->si133_valorfonte = $oEmpPago->valor;
            $clops11->si133_tipodocumentocredor = $reg11->tipodocumentocredor;
            $clops11->si133_nrodocumento = $reg11->nrodocumento;
            $clops11->si133_codorgaoempop = $reg11->codorgaoempop;
            $clops11->si133_codunidadeempop = $reg11->codunidadeempop;
            $clops11->si133_mes = $this->sDataFinal['5'] . $this->sDataFinal['6'];
            $clops11->si133_reg10 = $clops10->si132_sequencial;
            $clops11->si133_instit = db_getsession("DB_instit");


            $clops11->incluir(null);
            if ($clops11->erro_status == 0) {
              throw new Exception($clops11->erro_msg . " 11 ");
            }
          }

          $anoSessao = db_getsession("DB_anousu");
          $institSessao = db_getsession("DB_instit");

          $sSql12 = $clops12->sqlReg12($anoSessao, $oEmpPago, $institSessao);

          $rsPagOrd12 = db_query($sSql12) or die($sSql12);

          $reg12 = db_utils::fieldsMemory($rsPagOrd12, 0);

          /**
           * NOVA VERIFICAÇÃO DE RETENÇÃO PARA A ORDEM, PARA QUE O VALOR DA RETENÇÃO SEJA SUBTRAÍDO DO VALOR DO LANÇAMENTO.
           */
          if ($reg12->e81_codmov == ''){
            $reg12->e81_codmov = 0;
          }
          $sqlReten = "SELECT sum(e23_valorretencao) AS descontar
                       FROM retencaopagordem
                       JOIN retencaoreceitas ON e23_retencaopagordem = e20_sequencial
                       JOIN retencaotiporec ON e23_retencaotiporec = e21_sequencial
                       JOIN retencaoempagemov on e27_retencaoreceitas = e23_sequencial
                       WHERE e23_recolhido = TRUE
                         AND (e20_pagordem, e27_empagemov) = ({$oEmpPago->ordem}, {$reg12->e81_codmov})
                         AND e23_dtcalculo BETWEEN '" . $this->sDataInicial . "' AND '" . $this->sDataFinal . "'
                       GROUP BY e27_empagemov";
          $rsReteIs = db_query($sqlReten);

          if ($aInformado[$sHash]->retencao == 0 && $oEmpPago->retencao == 1) {
            if (pg_num_rows($rsReteIs) > 0) {

              $retencao2 = $aInformado[$sHash]->retencao;


              $nVolorOp = $oEmpPago->valor - db_utils::fieldsMemory($rsReteIs, 0)->descontar;
              $saldopag = db_utils::fieldsMemory($rsReteIs, 0)->descontar;
              $aInformado[$sHash]->retencao = 1;
              if ($nVolorOp < 0) {
                $nVolorOp = $oEmpPago->valor;
                $aInformado[$sHash]->retencao = 0;
              }


            } else {
              $nVolorOp = $oEmpPago->valor;
              $saldopag = $nVolorOp;
            }
          } else {
            $retencao2 = 1;
            $aInformado[$sHash]->retencao = 0;
            $nVolorOp = $oEmpPago->valor;
          }

          if (pg_num_rows($rsPagOrd12) > 0 && $reg12->codctb != '') {

            $clops12 = new cl_ops122024();

              $where = " WHERE si95_instit = {$institSessao}
                           AND c61_reduz = {$reg12->codctb}
                           AND c61_anousu = {$anoSessao}";

              $sSqlContaPagFont = $clops12->validaCtaExist($where);

              $rsResultContaPag = db_query($sSqlContaPagFont) or die($sSqlContaPagFont . " teste3");

              $ContaPag = db_utils::fieldsMemory($rsResultContaPag)->contapag;

              $FontContaPag = db_utils::fieldsMemory($rsResultContaPag)->fonte;

              $clops12->si134_tiporegistro = $reg12->tiporegistro;
              $clops12->si134_codreduzidoop = $reg11->codreduzidoop;
              $clops12->si134_tipodocumentoop = $reg12->tipodocumentoop;
              $clops12->si134_nrodocumento = ($reg12->tipodocumentoop == '99' && $reg12->e81_numdoc != '') ? ' ' : $reg12->nrodocumento;
              $clops12->si134_codctb = $ContaPag;
              $clops12->si134_codfontectb = $clops11->si133_codfontrecursos;
              if ($reg12->tipodocumentoop == '99' && $reg12->e81_numdoc != '') {
                  $clops12->si134_desctipodocumentoop = $reg12->e81_numdoc;
              } elseif ($reg12->tipodocumentoop == '99') {
                  $clops12->si134_desctipodocumentoop = 'TED';
              } else {
                  $clops12->si134_desctipodocumentoop = ' ';
              }
              $clops12->si134_dtemissao = $reg12->dtemissao;
              $clops12->si134_vldocumento = $nVolorOp;
              $clops12->si134_mes = $this->sDataFinal['5'] . $this->sDataFinal['6'];
              $clops12->si134_reg10 = $clops10->si132_sequencial;
              $clops12->si134_instit = db_getsession("DB_instit");
          } else {

            $fromLanc = true;

              $where = " WHERE si95_instit = {$institSessao}
                           AND c82_codlan = {$oEmpPago->lancamento}
                           AND c61_anousu = {$anoSessao}
                           AND si95_mes <= " . $this->sDataFinal['5'] . $this->sDataFinal['6'];

              $sSqlContaPagFont = $clops12->validaCtaExist($where, $fromLanc);

              $rsResultContaPag = db_query($sSqlContaPagFont) or die($sSqlContaPagFont . " teste4");

              $ContaPag2 = db_utils::fieldsMemory($rsResultContaPag)->contapag;

              $FontContaPag2 = db_utils::fieldsMemory($rsResultContaPag)->fonte;

              $sSqlDocOp = $clops12->verificaDocumentoOp($oEmpPago);

              $oDocOp = db_utils::fieldsMemory(db_query($sSqlDocOp));

              $clops12 = new cl_ops122024();


              $clops12->si134_tiporegistro = 12;
              $clops12->si134_codreduzidoop = $reg11->codreduzidoop;
              $clops12->si134_tipodocumentoop = $oDocOp->tipodocumentoop;
              $clops12->si134_nrodocumento = ($oDocOp->tipodocumentoop == '99' && $oDocOp->e81_numdoc != '') ? ' ' : $oDocOp->nrodocumento;
              $clops12->si134_codctb = $ContaPag2;
              $clops12->si134_codfontectb = $clops11->si133_codfontrecursos;
              if ($oDocOp->tipodocumentoop == '99' && $oDocOp->e81_numdoc != '') {
                $clops12->si134_desctipodocumentoop = $oDocOp->e81_numdoc;
              } elseif ($oDocOp->tipodocumentoop == '99') {
                $clops12->si134_desctipodocumentoop = 'TED';
              } else {
                $clops12->si134_desctipodocumentoop = ' ';
              }
              $clops12->si134_dtemissao = $oEmpPago->dtpagamento;
              $clops12->si134_vldocumento = $nVolorOp;
              $clops12->si134_mes = $this->sDataFinal['5'] . $this->sDataFinal['6'];
              $clops12->si134_reg10 = $clops10->si132_sequencial;
              $clops12->si134_instit = db_getsession("DB_instit");
          }

          $clops12->incluir(null);
          if ($clops12->erro_status == 0) {
            throw new Exception($clops12->erro_msg);
          }

          if ($saldopag >= 0 && $retencao2 == 0 && $oEmpPago->retencao == 1) {

            $sSql13 = "SELECT 13 AS tiporegistro,
                              e20_pagordem AS codreduzidoop,
                              CASE
                                  WHEN substr(k02_estorc,1,9) IN ('411130311', '411130341', '411180231') THEN 1
                                  ELSE c60_tipolancamento
                              END AS c60_tipolancamento,
                              CASE
                                  WHEN substr(k02_estorc,1,9) = '411180231' THEN 4
                                  WHEN substr(k02_estorc,1,9) IN ('411130311', '411130341') THEN 3
                                  ELSE c60_subtipolancamento
                              END AS c60_subtipolancamento,
                              CASE
                                 WHEN k02_reduz IS NULL THEN k02_codrec
                                 ELSE k02_reduz
                              END AS k02_reduz,
                              CASE
                                  WHEN e21_retencaotipocalc = 5 OR substr(k02_estorc,1,9)::integer = 411180231 THEN 4
                                  WHEN e21_retencaotipocalc IN (3, 4, 7) THEN 1
                                  WHEN e21_retencaotipocalc IN (1, 2) OR substr(k02_estorc,1,9)::integer IN (411130311, 411130341) THEN 3
                                  ELSE lpad(k02_reduz,4,0)::integer
                              END AS tiporetencao,
                              CASE
                                  WHEN e21_retencaotipocalc NOT IN (1, 2, 3, 4, 5, 7) THEN e21_descricao
                                  ELSE NULL
                              END AS descricaoretencao,
                              e23_valorretencao AS vlrentencao
                       FROM retencaopagordem
                       JOIN retencaoreceitas ON e23_retencaopagordem = e20_sequencial
                       JOIN retencaotiporec ON e23_retencaotiporec = e21_sequencial
                       LEFT JOIN tabrec tr ON tr.k02_codigo = e21_receita
                       LEFT JOIN tabplan tp ON tp.k02_codigo = tr.k02_codigo AND tp.k02_anousu = " . db_getsession("DB_anousu") . "
                       LEFT JOIN conplano ON (tp.k02_anousu, tp.k02_estpla) = (conplano.c60_anousu, conplano.c60_estrut)
                       LEFT JOIN taborc ON tr.k02_codigo = taborc.k02_codigo AND taborc.k02_anousu = " . db_getsession("DB_anousu") . "
                       JOIN retencaoempagemov on e27_retencaoreceitas = e23_sequencial
                       WHERE e23_recolhido = TRUE
                         AND (e20_pagordem, e27_empagemov) = ({$oEmpPago->ordem}, {$reg12->e81_codmov})
                         AND e23_dtcalculo BETWEEN '" . $this->sDataInicial . "' AND '" . $this->sDataFinal . "'";

            $rsPagOrd13 = db_query($sSql13);

            if (pg_num_rows($rsPagOrd13) > 0) {

              $aOps23 = array();
              $subTipo = array(1, 2, 3, 4);
              for ($iCont13 = 0; $iCont13 < pg_num_rows($rsPagOrd13); $iCont13++) {

                $reg13 = db_utils::fieldsMemory($rsPagOrd13, $iCont13);
                $sHash = $reg13->tiporetencao . $reg13->codreduzidoop;
                if ($reg13->c60_tipolancamento == 1){
                  $sHash .= $reg13->c60_tipolancamento.$reg13->c60_subtipolancamento;
                }

                if (!isset($aOps23[$sHash])) {
                  $clops13 = new stdClass();

                  $clops13->si135_tiporegistro = $reg13->tiporegistro;
                  $clops13->si135_codreduzidoop = $reg11->codreduzidoop;

                  if ($reg13->c60_tipolancamento == 1){
                    $clops13->si135_tiporetencao = $reg13->c60_subtipolancamento;
                  } elseif ($reg13->c60_tipolancamento != 1 && !empty($reg13->c60_subtipolancamento)) {
                    $clops13->si135_tiporetencao = substr($reg13->c60_tipolancamento, 0, 2).substr($reg13->c60_subtipolancamento,-2);
                  } else {
                    $clops13->si135_tiporetencao = $reg13->tiporetencao;
                  }

                  if ($reg13->c60_tipolancamento == 1 && in_array($reg13->c60_subtipolancamento, $subTipo)){
                    $clops13->si135_descricaoretencao = " ";
                  } else {
                    $clops13->si135_descricaoretencao = substr($reg13->descricaoretencao, 0, 50);
                  }

                  $clops13->si135_vlretencao = $reg13->vlrentencao;
                  $clops13->si135_mes = $this->sDataFinal['5'] . $this->sDataFinal['6'];
                  $clops13->si135_reg10 = $clops10->si132_sequencial;
                  $clops13->si135_instit = db_getsession("DB_instit");

                  $aOps23[$sHash] = $clops13;
                } else {
                  $aOps23[$sHash]->si135_vlretencao += $reg13->vlrentencao;
                }
              }

              foreach ($aOps23 as $oOps23ag) {

                $clops13 = new cl_ops132024();

                $clops13->si135_tiporegistro = $oOps23ag->si135_tiporegistro;
                $clops13->si135_codreduzidoop = $oOps23ag->si135_codreduzidoop;
                $clops13->si135_tiporetencao = $oOps23ag->si135_tiporetencao;
                $clops13->si135_descricaoretencao = substr($oOps23ag->si135_descricaoretencao, 0, 50);
                $clops13->si135_vlretencao = $oOps23ag->si135_vlretencao;
                $clops13->si135_mes = $oOps23ag->si135_mes;
                $clops13->si135_reg10 = $oOps23ag->si135_reg10;
                $clops13->si135_instit = $oOps23ag->si135_instit;

                $clops13->incluir(null);
                if ($clops13->erro_status == 0) {
                  echo "<pre>";
                  print_r($clops13);
                  throw new Exception($clops13->erro_msg);
                }
              }


            }
          }

        }

      }
    }
    db_fim_transacao();
    $oGerarOPS = new GerarOPS();
    $oGerarOPS->iMes = $this->sDataFinal['5'] . $this->sDataFinal['6'];;
    $oGerarOPS->gerarDados();
  }

    /**
     * Tratamento para excluir os Registros 10 a 13 antes da geração dos novos registros.
     *
     * @param $clops
     * @param $campoMes
     * @param $campoInstituicao
     * @param $mensagemErro
     * @param $valorMes
     * @return void
     * @throws Exception
     */
    private function tratamentoExclusao($clops, $campoMes, $campoInstituicao, $mensagemErro, $valorMes)
    {
        $valorInstituicao = db_getsession("DB_instit");
        $clausulaWhere = "$campoMes = $valorMes and $campoInstituicao = $valorInstituicao";

        $result = $clops->sql_record($clops->sql_query(null, "*", null, $clausulaWhere));
        if (pg_num_rows($result) > 0) {
            $clops->excluir(null, $clausulaWhere);
            if ($clops->erro_status == 0) {
                throw new Exception($mensagemErro . "\n" . $clops->erro_msg);
            }
        }
    }
}
