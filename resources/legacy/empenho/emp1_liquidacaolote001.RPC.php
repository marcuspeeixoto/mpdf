<?php
use App\Repositories\Financeiro\Empenho\EmpenhoRepository;
use Carbon\Carbon;

require_once(modification("libs/db_stdlib.php"));
require_once('libs/db_utils.php');
require_once('libs/db_app.utils.php');
require_once('libs/db_conecta.php');
require_once('libs/db_sessoes.php');
require_once('dbforms/db_funcoes.php');
require_once('libs/JSON.php');
require_once(Modification::getFile("classes/empenho.php"));
require_once("model/protocolo/AssinaturaDigital.model.php");

$oJson = new services_json();
$oParam = $oJson->decode(str_replace("\\","",$_POST["json"]));
$oRetorno = new stdClass();
$objEmpenho = new empenho();
$oRetorno->status = 200;
$oRetorno->message = '';

switch($oParam->exec) {
    case 'pesquisarEmpenhos':
        try {

            $dataliquidacao = $oParam->e91_dataliq;
            $anousu         = db_getsession("DB_anousu");
            $ordenador      = $oParam->e91_ordenador;
            $codigoitem     = $oParam->e91_coditem;
            $dotacao        = $oParam->e91_dotacao;
            $instituicao    = db_getsession("DB_instit");
                
            $dadosEmpenhos = (new EmpenhoRepository())->getpesquisarEmpenhos($anousu, $codigoitem, $dotacao, $instituicao);
            $itens = []; 
            
            if (!empty($dadosEmpenhos)) {
                foreach ($dadosEmpenhos as $dadoempenho) {
                   
                    if($dadoempenho->saldodisponivel > 0) {
                        $objEmpenho = new stdClass();
                        $objEmpenho->empenho = $dadoempenho->e60_codemp.'/'.$dadoempenho->e60_anousu;
                        $objEmpenho->cgccpf = $dadoempenho->z01_cgccpf;
                        $objEmpenho->nome = $dadoempenho->z01_nome;
                        
                        foreach ($dadoempenho->contafornecedor as $contafornecedor) {
                            $objEmpenho->conta[] = [
                                'text' => utf8_encode($contafornecedor['text']),
                                'value' => $contafornecedor['value'],
                                'tipo' => $contafornecedor['tipo']
                            ];
                        }
                        $objEmpenho->saldo = $dadoempenho->saldodisponivel;
                        $objEmpenho->cgm = $dadoempenho->z01_numcgm;
                        $objEmpenho->numeroempenho = $dadoempenho->e60_numemp;
    
                        $itens[] = $objEmpenho;

                     }
                   
                }
                
                $oRetorno->data = $itens;
                $oRetorno->status = 200;
                $oRetorno->message = 'Empenhos encontrados com sucesso';
            } else {
                $oRetorno->data = []; 
                $oRetorno->status = 404; 
                $oRetorno->message = 'Nenhum empenho encontrado'; 
            }   

        } catch (Exception $e) {
            $oRetorno->status = 500;
            $oRetorno->message = $e->getMessage();
        }
        break;

    case 'liquidarEmpenhos':
        
        try {
            $anousu         = db_getsession("DB_anousu");
            $instituicao    = db_getsession("DB_instit");
            $peridoContabil = (new EmpenhoRepository())->getPeridoContabil($anousu, $instituicao);
            $dataLiq = Carbon::parse($oParam->e91_dataliq);
            $datavencimento = null;

            if (!empty($oParam->e91_dataliq) && !empty($periodoContabil)) {
                $dataLiq = Carbon::parse($oParam->e91_dataliq);
                $dataEncerramento = Carbon::parse($periodoContabil);

                if ($dataLiq <= $dataEncerramento) {
                    throw new Exception(utf8_encode('Data da Liquidação é menor que o ENCERRAMENTO de período contábil'));
                }
            }
            
            $empenhosComDataInvalida = [];
            foreach($oParam->empenhos as $dadosempenhos) {

                $dadosempenhos->Empenho = preg_replace('/[^0-9\/]/', '', $dadosempenhos->Empenho);
                list($numero, $ano) = explode('/', $dadosempenhos->Empenho);
                
                $dtEmpenho = (new EmpenhoRepository())->getDataEmpenho($numero,$ano,$instituicao)->dtempenho;

                if (!empty($oParam->e91_dataliq) && !empty($dtEmpenho)) {
                    $dataempenho = Carbon::parse($dtEmpenho);
                    $dataLiq = Carbon::parse($oParam->e91_dataliq);

                    if ($dataLiq < $dataempenho) {
                        $empenhosComDataInvalida[] = $dadosempenhos->Empenho;
                    }
                }   
            }

            if (!empty($empenhosComDataInvalida)) {
                $listaEmpenhos = implode(', ', $empenhosComDataInvalida);
                throw new Exception(utf8_encode(
                    'Data inválida. A data da liquidação deve ser maior que a data do empenho.' . PHP_EOL .
                    'Erro nos Empenhos: ' . $listaEmpenhos)
                );
            }

            $empenhossemsaldo = [];
            foreach ($oParam->empenhos as $dadosempenhos) {
 
                $saldoStr = preg_replace('/[^0-9,]/', '', $dadosempenhos->saldoaliquidar);
                $valorStr = preg_replace('/[^0-9,]/', '', $dadosempenhos->valorentregue);
                
                $saldoaliquidar = (float) str_replace(',', '.', $saldoStr);
                $valorentregue = (float) str_replace(',', '.', $valorStr);
                

                if ($saldoaliquidar < $valorentregue) {
                    $empenhossemsaldo[] = $dadosempenhos->Empenho;
                }
            }

            if (!empty($empenhossemsaldo)) {
                $listaEmpenhos = implode(', ', $empenhossemsaldo);
                throw new Exception(utf8_encode(
                    'Saldo a liquidar não pode ser menor que o Valor Total a Liquidar.' . PHP_EOL .
                    'Erro nos Empenhos: ' . $listaEmpenhos)
                );
            }

            foreach($oParam->empenhos as $dadosempenhos) {

                $anousu         = db_getsession("DB_anousu");
                $dadosempenhos->Empenho = preg_replace('/[^0-9\/]/', '', $dadosempenhos->Empenho);
                list($numero, $ano) = explode('/', $dadosempenhos->Empenho);
                
                $numeroempenho = (new EmpenhoRepository())->getDataEmpenho($numero,$ano,$instituicao)->numeroempenho;
               
                if ($anousu != $ano) {
                    $restosapagar = (new EmpenhoRepository())->getRestoapagar($numeroempenho,$anousu,$instituicao);
               
                    if (empty($restosapagar)) {
                        $empenhossemrestos[] = $dadosempenhos->Empenho;
                    }   
                }
            }
           
            if (!empty($empenhossemrestos)) {
                $listaEmpenhos = implode(', ', $empenhossemrestos);
                throw new Exception(utf8_encode(
                    'Empenho não cadastrado como Restos a Pagar.' . PHP_EOL .
                    'Erro nos Empenhos: ' . $listaEmpenhos)
                );
            }
     
            foreach($oParam->empenhos as $dadosempenhos) {
                
                $saldoStr = preg_replace('/[^0-9,]/', '', $dadosempenhos->saldoaliquidar);
                $valorStr = preg_replace('/[^0-9,]/', '', $dadosempenhos->valorentregue);

                $saldoaliquidar = (float) str_replace(',', '.', $saldoStr);
                $valorentregue = (float) str_replace(',', '.', $valorStr);

                $aNotas = [];
                              
                $oDadosNota = new stdClass();
                $oDadosNota->sequen = 1;
                $oDadosNota->quantidade = (string)$dadosempenhos->quantidade;
                $oDadosNota->vlrtot =(string)$valorentregue;
                $oDadosNota->vlruni = $oParam->e91_valorunitario;
                $oDadosNota->iCodigoCriterioCusto = "";
                    
                $aNotas[] = $oDadosNota;
      
                $oInfoNota = [];

                $oDadosInfoNota = new stdClass();
                $oDadosInfoNota->iCfop = "";
                $oDadosInfoNota->iTipoDocumentoFiscal = 4 ;
                $oDadosInfoNota->iInscrSubstituto = "";
                $oInfoNota[] = $oDadosInfoNota;
            
                $dadosempenhos->Empenho = preg_replace('/[^0-9\/]/', '', $dadosempenhos->Empenho);
                list($numero, $ano) = explode('/', $dadosempenhos->Empenho);
                
                $numeroempenho = (new EmpenhoRepository())->getDataEmpenho($numero,$ano,$instituicao)->numeroempenho;
                
                $sHistorico = db_stdClass::normalizeStringJsonEscapeString($oParam->e91_historico);
                $datanota = Carbon::parse($oParam->e91_dataliq)->format('d/m/Y');
  
                $objEmpenho->setEmpenho($numeroempenho);
                $objEmpenho->setCredor($dadosempenhos->cgm);
                           
                $oRetorno = $objEmpenho->gerarOrdemCompra(
                        "S/N",
                        $valorentregue,
                        $aNotas,
                        true,
                        $datanota,
                        $sHistorico,
                        true,
                        $infonotas,
                        "3",
                        "",
                        "S/N",
                        "",
                        $oParam->e91_tipoconta,
                        true,
                        "",
                        "",
                        "",
                        "",
                        "",
                        "",
                        "",
                        "",
                        "0",
                        "",
                        $oParam->e91_dataliq,
                        "",
                        $dadosempenhos->conta,
                        $oParam->e91_ordenador
                    );

                    $dadosRetorno = json_decode($oRetorno);
                    $codordem[] = $dadosRetorno->e50_codord;
            }
            
            if (json_last_error() === JSON_ERROR_NONE) {
                $oRetorno = new stdClass();
                if ($dadosRetorno->erro == 1) {
                    $oRetorno->status = 200;
                    $oRetorno->e50_codord = $codordem;
                    $oRetorno->message = utf8_encode('Liquidação realizada com sucesso');
                } else {
                    $oRetorno->status = 403;
                    $oRetorno->message = urldecode($dadosRetorno->mensagem)." , Empenho numero $dadosempenhos->Empenho";
                }   
            }

        } catch (Exception $e) {
            $oRetorno->status = 500;
            $oRetorno->message = $e->getMessage();
        }
        break;

    case 'solicitarAssinatura':

        $assinaturaDigital = new AssinaturaDigital();

        try {
            
            $assinaturaDigital->solicitarAssinaturaLiquidacaoLote($oParam->ordens);
            $oRetorno->status = 200;
            $sMensagem = "Documentos enviados para assinatura digital com sucesso.";
            $oRetorno->message = mb_convert_encoding($sMensagem, 'UTF-8', 'ISO-8859-1');

        } catch(\Exception $e) {
            $oRetorno->status = 500;
            $sMensagem = "Liquidações emitidas, porém houve um erro ao solicitar assinatura digital.\n Erro: ".$e->getMessage();
            $oRetorno->message = mb_convert_encoding($sMensagem, 'UTF-8', 'ISO-8859-1');
        }
      
       
       
        
        break;

}

echo $oJson->encode($oRetorno);
?>