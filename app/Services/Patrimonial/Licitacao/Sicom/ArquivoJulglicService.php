<?php


namespace App\Services\Licitacao\Sicom;

require_once("model/contabilidade/arquivos/sicom/mensal/geradores/GerarAM.model.php");

use App\Repositories\Patrimonial\Licitacao\Sicom\ArquivoJulglicRepository;
use Illuminate\Database\Capsule\Manager as DB;
use GerarAM;
use stdClass;

class ArquivoJulglicService extends GerarAM
{

    /**
     * @var ArquivoJulglicRepository
     */
    private $arquivoJulglicRepository;

    public function __construct()
    {
        $this->arquivoJulglicRepository = new ArquivoJulglicRepository();
    }

    public function gerarArquivo($licitacoes)
    {

        $this->sArquivo = "tmp/JULGLIC";
        $this->abreArquivo();

        if (empty($licitacoes)) {
            $aCSV10 = array();
            $aCSV10['tiporegistro'] = '99';
            $this->sLinha = $aCSV10;
            $this->adicionaLinha();
            $this->fechaArquivo();
            return;
        }

        $aCSV10 = array();
        $aCSV20 = array();
        $aCSV30 = array();
        $aCSV50 = array();

        $tiposOrgaos = ["50","51","52","53","54","55","56","57","58"];
        $tipoOrgao = db_gettipoinstit(db_getsession('DB_instit'));

        $dadosReg10 = $this->arquivoJulglicRepository->getDadosRegistro10($licitacoes);

        foreach ($dadosReg10 as $dadoReg10) {

            $codUnidadeSub = !empty($dadoReg10->codunidsubant) ? $dadoReg10->codunidsubant : $dadoReg10->codunidadesubresp;

            $aCSV10['tiporegistro']          = $this->padLeftZero('10', 2);
            $aCSV10['tipocadastro']          = "1";
            $aCSV10['codorgao']              = $this->padLeftZero($dadoReg10->codorgaoresp, 3);
            $aCSV10['codunidadesub'] = in_array($tipoOrgao, $tiposOrgaos) ? '' : $this->padLeftZero($codUnidadeSub, 5);
            $aCSV10['codunidadesubrespestadual'] = in_array($tipoOrgao, $tiposOrgaos) ? $this->padLeftZero($dadoReg10->codunidadesubrespestadual,4) : '';
            $aCSV10['exerciciolicitacao']             = $this->padLeftZero($dadoReg10->exerciciolicitacao, 4);
            $aCSV10['nroprocessolicitatorio']             = substr($dadoReg10->nroprocessolicitatorio, 0, 12);
            $aCSV10['tipodocumento']       = $this->padLeftZero($dadoReg10->tipodocumento, 1);
            $aCSV10['nrodocumento']           = substr($dadoReg10->nrodocumento, 0, 14);
            $aCSV10['nomeestrangeiro']         = "";
            $aCSV10['nrolote']                = substr($dadoReg10->nrolote, 0, 4);
            $aCSV10['coditem']               = substr($dadoReg10->coditem, 0, 15);
            $aCSV10['vlunitario']             = $this->sicomNumberReal($dadoReg10->vlunitario, 4);
            $aCSV10['quantidade']   = $this->sicomNumberReal($dadoReg10->quantidade, 4);

            $this->sLinha = $aCSV10;
            $this->adicionaLinha();

		}

        $dadosReg20 = $this->arquivoJulglicRepository->getDadosRegistro20($licitacoes);
        $aDadosAgrupados20 = array();

        foreach ($dadosReg20 as $dadoReg20) {

            $sHash20 = '20' . $dadoReg20->exerciciolicitacao . $dadoReg20->nroprocessolicitatorio . $dadoReg20->nrodocumento . $dadoReg20->nrolote . $dadoReg20->coditem;
               
            if (!isset($aDadosAgrupados20[$sHash20])) {

                    $oDados20 = new stdClass();
                    
					$oDados20->tiporegistro = 20;
                    $oDados20->tipocadastro = 1;
					$oDados20->codorgaoresp = $dadoReg20->codorgaoresp;

                    $codUnidadeSub = !empty($dadoReg20->codunidsubant) ? $dadoReg20->codunidsubant : $dadoReg20->codunidadesubresp;
                    $oDados20->codunidadesub = in_array($tipoOrgao, $tiposOrgaos) ? '' : $codUnidadeSub;
                    $oDados20->codunidadesubrespestadual = in_array($tipoOrgao, $tiposOrgaos) ? $dadoReg20->codunidadesubrespestadual : ''; 

					$oDados20->exerciciolicitacao = $dadoReg20->exerciciolicitacao;
					$oDados20->nroprocessolicitatorio = $dadoReg20->nroprocessolicitatorio;
					$oDados20->tipodocumento = $dadoReg20->tipodocumento;
					$oDados20->nrodocumento = $dadoReg20->nrodocumento;
					$oDados20->nrolote = $dadoReg20->tipojulgamento == 3 ? $dadoReg20->nrolote : '';
					$oDados20->coditem = $dadoReg20->coditem;
					$oDados20->percdesconto = $dadoReg20->percdesconto;

					$aDadosAgrupados20[$sHash20] = $oDados20;

			}
            
        }

        foreach ($aDadosAgrupados20 as $oDadosAgrupados) {

            $aCSV20['tiporegistro']          = $this->padLeftZero('20', 2);
            $aCSV20['tipocadastro']          = "1";
            $aCSV20['codorgao']              = $this->padLeftZero($oDadosAgrupados->codorgaoresp, 3);
            $aCSV20['codunidadesub'] = $oDadosAgrupados->codunidadesub == '' ? '' : $this->padLeftZero($oDadosAgrupados->codunidadesub, 5);
            $aCSV20['codunidadesubrespestadual'] =  $oDadosAgrupados->codunidadesubrespestadual == '' ? '' : $this->padLeftZero($oDadosAgrupados->codunidadesubrespestadual, 4); 
            $aCSV20['exerciciolicitacao']             = $this->padLeftZero($oDadosAgrupados->exerciciolicitacao, 4);
            $aCSV20['nroprocessolicitatorio']             = substr($oDadosAgrupados->nroprocessolicitatorio, 0, 12);
            $aCSV20['tipodocumento']       = $this->padLeftZero($oDadosAgrupados->tipodocumento, 1);
            $aCSV20['nrodocumento']           = substr($oDadosAgrupados->nrodocumento, 0, 14);
            $aCSV20['nrolote']                = substr($oDadosAgrupados->nrolote, 0, 4);
            $aCSV20['coditem']               = substr($oDadosAgrupados->coditem, 0, 15);
            $aCSV20['percdesconto']   = $this->sicomNumberReal($oDadosAgrupados->percdesconto, 2);

            $this->sLinha = $aCSV20;
            $this->adicionaLinha();

		}

        $dadosReg30 = $this->arquivoJulglicRepository->getDadosRegistro30($licitacoes);
        $aDadosAgrupados30 = array();

        foreach ($dadosReg30 as $dadoReg30) {

            $sHash30 = '30' . $dadoReg30->codorgaoresp . $dadoReg30->codunidadesubresp . $dadoReg30->exerciciolicitacao . $dadoReg30->nroprocessolicitatorio .
            $dadoReg30->tipodocumento . $dadoReg30->nrodocumento . $dadoReg30->nrolote . $dadoReg30->coditem;

            if (!isset($aDadosAgrupados30[$sHash30])) {
                
                $oDados30 = new stdClass();
                    
				$oDados30->tiporegistro = 30;
                $oDados30->tipocadastro = 1;
				$oDados30->codorgaoresp = $dadoReg30->codorgaoresp;

                $codUnidadeSub = !empty($dadoReg30->codunidsubant) ? $dadoReg30->codunidsubant : $dadoReg30->codunidadesubresp;
                $oDados30->codunidadesub = in_array($tipoOrgao, $tiposOrgaos) ? '' : $codUnidadeSub;
                $oDados30->codunidadesubrespestadual = in_array($tipoOrgao, $tiposOrgaos) ? $dadoReg30->codunidadesubrespestadual : ''; 

				$oDados30->exerciciolicitacao = $dadoReg30->exerciciolicitacao;
				$oDados30->nroprocessolicitatorio = $dadoReg30->nroprocessolicitatorio;
				$oDados30->tipodocumento = $dadoReg30->tipodocumento;
				$oDados30->nrodocumento = $dadoReg30->nrodocumento;
				$oDados30->nrolote = $dadoReg30->tipojulgamento == 3 ? $dadoReg30->nrolote : '';
				$oDados30->coditem = $dadoReg30->coditem;
				$oDados30->perctaxaadm = $dadoReg30->perctaxaadm;

				$aDadosAgrupados30[$sHash30] = $oDados30;
            }

        }

        foreach ($aDadosAgrupados30 as $oDadosAgrupados) {

            $aCSV30['tiporegistro']          = $this->padLeftZero('30', 2);
            $aCSV30['tipocadastro']          = "1";
            $aCSV30['codorgao']              = $this->padLeftZero($oDadosAgrupados->codorgaoresp, 3);
            $aCSV30['codunidadesub'] =  $oDadosAgrupados->codunidadesub == '' ? '' : $this->padLeftZero($oDadosAgrupados->codunidadesub, 5);
            $aCSV30['codunidadesubrespestadual'] =  $oDadosAgrupados->codunidadesubrespestadual == '' ? '' : $this->padLeftZero($oDadosAgrupados->codunidadesubrespestadual, 4);    
            $aCSV30['exerciciolicitacao']             = $this->padLeftZero($oDadosAgrupados->exerciciolicitacao, 4);
            $aCSV30['nroprocessolicitatorio']             = substr($oDadosAgrupados->nroprocessolicitatorio, 0, 12);
            $aCSV30['tipodocumento']       = $this->padLeftZero($oDadosAgrupados->tipodocumento, 1);
            $aCSV30['nrodocumento']           = substr($oDadosAgrupados->nrodocumento, 0, 14);
            $aCSV30['nomeestrangeiro']           = "";
            $aCSV30['nrolote']                = substr($oDadosAgrupados->nrolote, 0, 4);
            $aCSV30['coditem']               = substr($oDadosAgrupados->coditem, 0, 15);
            $aCSV30['perctaxaadm']   = $this->sicomNumberReal($oDadosAgrupados->perctaxaadm, 2);

            $this->sLinha = $aCSV30;
            $this->adicionaLinha();

		}

        $dadosReg50 = $this->arquivoJulglicRepository->getDadosRegistro50($licitacoes);
        $aDadosAgrupados50 = array();

        foreach ($dadosReg50 as $dadoReg50) {

			$sHash50 = '50' . $dadoReg50->codorgaoresp . $dadoReg50->codunidadesubresp . $dadoReg50->exerciciolicitacao . $dadoReg50->nroprocessolicitatorio; 

                if (!isset($aDadosAgrupados50[$sHash50])) {

                    $oDados50 = new stdClass();
                    
					$oDados50->tiporegistro = 50;
                    $oDados50->tipocadastro = 1;
					$oDados50->codorgao = $dadoReg50->codorgaoresp;

                    $codUnidadeSub = !empty($dadoReg50->codunidsubant) ? $dadoReg50->codunidsubant : $dadoReg50->codunidadesubresp;
                    $oDados50->codunidadesub = in_array($tipoOrgao, $tiposOrgaos) ? '' : $codUnidadeSub;
                    $oDados50->codunidadesubrespestadual = in_array($tipoOrgao, $tiposOrgaos) ? $dadoReg50->codunidadesubrespestadual : ''; 

					$oDados50->exerciciolicitacao = $dadoReg50->exerciciolicitacao;
					$oDados50->nroprocessolicitatorio = $dadoReg50->nroprocessolicitatorio;
                    $dtjulgamento = DB::select("SELECT l11_sequencial,l11_data FROM liclicitasituacao WHERE l11_liclicita=$dadoReg50->l20_codigo AND l11_licsituacao=1 ORDER BY l11_sequencial DESC LIMIT 1")[0] ?? null;

                    $oDados50->dtjulgamento = $dtjulgamento->l11_data;

                    $oDados50->presencalicitantes = $dadoReg50->leidalicitacao == 2 ? $dadoReg50->presencalicitantes : null;
                    $oDados50->renunciarecurso = $dadoReg50->leidalicitacao == 2 ? $dadoReg50->renunciarecurso : null;

					$aDadosAgrupados50[$sHash50] = $oDados50;

				}

        }

        foreach ($aDadosAgrupados50 as $oDadosAgrupados) {

            $aCSV50['tiporegistro']          = $this->padLeftZero('50', 2);
            $aCSV50['tipocadastro']          = "1";
            $aCSV50['codorgao']              = $this->padLeftZero($oDadosAgrupados->codorgao, 3);
            $aCSV50['codunidadesub'] = $oDadosAgrupados->codunidadesub == '' ? '' : $this->padLeftZero($oDadosAgrupados->codunidadesub, 5);
            $aCSV50['codunidadesubrespestadual'] =  $oDadosAgrupados->codunidadesubrespestadual == '' ? '' : $this->padLeftZero($oDadosAgrupados->codunidadesubrespestadual, 4); 
            $aCSV50['exerciciolicitacao']             = $this->padLeftZero($oDadosAgrupados->exerciciolicitacao, 4);
            $aCSV50['nroprocessolicitatorio']             = substr($oDadosAgrupados->nroprocessolicitatorio, 0, 12);
            $aCSV50['dtjulgamento']       = $this->sicomDate($oDadosAgrupados->dtjulgamento);
            $aCSV50['si62_presencalicitantes']     = $oDadosAgrupados->presencalicitantes;
            $aCSV50['si62_renunciarecurso']        = $oDadosAgrupados->renunciarecurso;

            $this->sLinha = $aCSV50;
            $this->adicionaLinha();

		}

        if (empty(array_filter([$dadosReg10, $dadosReg20, $dadosReg30, $dadosReg50]))) {
            $this->sLinha = ['tiporegistro' => '99'];
            $this->adicionaLinha();
            $this->fechaArquivo();
            return;
        }        

        $this->fechaArquivo();
    }
}