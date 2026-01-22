<?php

function enviaDadosRFid($oParam,$codigobem)
{
  switch ($oParam->exec) {
    case 'salvar':

      $iDBInstituicao = db_getsession("DB_instit");
      $dadosApi = db_query("select * from cfpatriinstituicao where t59_instituicao = $iDBInstituicao "); // consulta de Dados da API
      $dadosApi = db_utils::fieldsMemory($dadosApi, 0);
      $endpoint = $_ENV['URLRFID'];

      if ($dadosApi->t59_ativo == 't') {

        $token = require("conectaAPI.php");

        if ($codigobem != "") {
          $placaBem = db_query("select * from bens where t52_bem = $codigobem");                // consulta de Dados dos Bens
          $placaBem = db_utils::fieldsMemory($placaBem, 0);
        } else {
          $codigobem = $oParam->t52_bem;
        }

        if ($oParam->t64_codcla != "") {
          $t64_codcla = db_query("select t64_descr from clabens where t64_codcla = $oParam->t64_codcla");                           // consulta de Dados da classicaï¿½ï¿½o dos Bens
          $t64_codcla = db_utils::fieldsMemory($t64_codcla, 0);
        }

        if ($oParam->t52_numcgm != "") {
          $t52_numcgm = db_query("select z01_nome from cgm where z01_numcgm = $oParam->t52_numcgm");                                // consulta de Dados do CGM dos Bens
          $t52_numcgm = db_utils::fieldsMemory($t52_numcgm, 0);
        }

        if ($oParam->t45_sequencial != "") {
          $t45_sequencial = db_query("select t45_descricao from benstipoaquisicao where t45_sequencial = $oParam->t45_sequencial"); // consulta de Dados da Requisiï¿½ï¿½o da Aquisiï¿½ï¿½o dos Bens
          $t45_sequencial = db_utils::fieldsMemory($t45_sequencial, 0);
        }

        if ($oParam->t52_depart != "") {
          $t52_depart = db_query("select descrdepto from db_depart where coddepto = $oParam->t52_depart");                           // consulta de Dados dos Departamentos
          $t52_depart = db_utils::fieldsMemory($t52_depart, 0);
        }

        if ($oParam->divisao != "") {
          $divisao = db_query("select t30_descr from departdiv where t30_codigo = $oParam->divisao");                               // consulta de Dados das Divisï¿½es dos Departamentos
          $divisao = db_utils::fieldsMemory($divisao, 0);
        }

        if ($oParam->t04_sequencial != "") {
          $t04_sequencial = db_query("select z01_nome from benscadcedente inner join cgm on z01_numcgm = t04_numcgm where t04_sequencial = $oParam->t04_sequencial");  // consulta de Dados do Convenio
          $t04_sequencial = db_utils::fieldsMemory($t04_sequencial, 0);
        }

        if ($oParam->t56_situac != "") {
          $t56_situac = db_query("select t70_descr from situabens where t70_situac = $oParam->t56_situac");                         // consulta de Dados da Situaï¿½ï¿½o do Bem
          $t56_situac = db_utils::fieldsMemory($t56_situac, 0);
        }

        if ($oParam->cod_depreciacao != "") {
          $cod_depreciacao = db_query("select t46_descricao from benstipodepreciacao where t46_sequencial = $oParam->cod_depreciacao");  // consulta de Dados da Depreciaï¿½ï¿½o
          $cod_depreciacao = db_utils::fieldsMemory($cod_depreciacao, 0);
        }

        if ($oParam->t67_sequencial != "") {
          $t67_sequencial = db_query("select t67_descricao from bensmedida where t67_sequencial = $oParam->t67_sequencial");        // consulta de Dados da Medida
          $t67_sequencial = db_utils::fieldsMemory($t67_sequencial, 0);
        }

        if ($oParam->t65_sequencial != "") {
          $t65_sequencial = db_query("select t65_descricao from bensmarca where t65_sequencial = $oParam->t65_sequencial");                        // consulta de Dados do Modelo
          $t65_sequencial = db_utils::fieldsMemory($t65_sequencial, 0);
        }

        if ($oParam->t66_sequencial != "") {
          $t66_sequencial = db_query("select t66_descricao from bensmodelo where t66_sequencial = $oParam->t66_sequencial");                        // consulta de Dados do Modelo
          $t66_sequencial = db_utils::fieldsMemory($t66_sequencial, 0);
        }

        $arraybens = array(
          'Codigo_bem'          => $codigobem,
          'Placa_impressa'      => $oParam->sPlaca,
          'Data_da_aquisicao'   => $oParam->t52_dtaqu,
          'Classificacao'       => $t64_codcla->t64_descr,
          'Fornecedor'          => $t52_numcgm->z01_nome,
          'Descricao_aquisicao' => $t45_sequencial->t45_descricao,
          'Departamento'        => $t52_depart->descrdepto,
          'Divisao'             => $divisao->t30_descr,
          'Convenio'            => $t04_sequencial->z01_nome,
          'Situacao_bem'        => $t56_situac->t70_descr,
          'Valor_aquisicao'     => $oParam->vlAquisicao,
          'Valor_residual'      => $oParam->vlResidual,
          'Valor_depreciavel'   => $oParam->vlAquisicao -  $oParam->vlResidual,
          'Valor_atual'         => $oParam->vlTotal,
          'Tipo_depreciacao'    => $cod_depreciacao->t46_descricao,
          'Vida_util'           => $oParam->vidaUtil,
          'Medida'              => $t67_sequencial->t67_descricao,
          'Modelo'              => $t66_sequencial->t66_descricao,
          'Marca'               => $t65_sequencial->t65_descricao,
          'Codigo_item_nota'    => $oParam->iCodigoItemNota,
          'Contabilizado'      => $oParam->contabilizado,
          'Observacoes'         => $oParam->obser,

        );
        if ($oParam->cod_lote) { // Quando o Bem é Global
          $arraybensglobal = array(
            'Codigo_lote'       => $oParam->cod_lote,
            'Quant_lote'        => $oParam->quant_lote,
            'Descricao_lote'    => $oParam->descr_lote,
            'Itbql'             => $oParam->t54_itbql,
            'Observacoesimovel' => $oParam->observacoesimovel,
            'Cod_notafiscal'    => $oParam->cod_notafiscal,
            'Empenho'           => $oParam->t53_empen,
            'Cod_ordemdecompra' => $oParam->cod_ordemdecompra,
            'Garantia'          => $oParam->garantia,
            'Empenhosistema'    => $oParam->empenhosistema
          );
          $arraybens = array_merge($arraybens, $arraybensglobal);
        }

        $arraybensjson = json_encode(DBString::utf8_encode_all($arraybens));

        $bens = array('data' => $arraybensjson, 'PlacaAnterior' => $oParam->t41_placa, 'Descricao' => $oParam->t52_descr);
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => $endpoint.'/ws/add/bem?a=a',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_SSL_VERIFYHOST => false,
          CURLOPT_SSL_VERIFYPEER => false,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => $bens,
          CURLOPT_HTTPHEADER => array(
            'Authorization: ' . $token
          ),
        ));
        $response = curl_exec($curl);
        if (curl_errno($curl))
          echo curl_error($curl);
        else {
          $decode = json_decode($response, true);
        }

        if ($placaBem->t52_codexterno == '' || $placaBem->t52_codexterno == 0 || $placaBem->t52_codexterno == null) {
           atualizarbens($decode['msg']['id'], $codigobem);
        }

        if (!$decode['status'] || $decode['status'] != 'success') {
          salvarBenspendentes($arraybens, $oParam->t41_placa, $oParam->t52_descr);
        }
        
        curl_close($curl);
        if ($decode) {
            if ($decode['status'] == 'error'  &&  $decode['msg'] == 'Placa repetida') {
              return $decode['msg'];
          }
        }
       
        return $decode['status'];
      }
      return $dadosApi->t59_ativo;
      break;

    case 'baixarBem':
        try {
            $iDBInstituicao = db_getsession("DB_instit");
            $dadosApi = obterDadosInstituicao($iDBInstituicao);
            
            if ($dadosApi->t59_ativo != 't') {
              return $dadosApi->t59_ativo;
            }

            $iMotivo = $oParam->iMotivo;
            $dDataBaixa = formatarDataBaixa($oParam->dtBaixa);
            $sObservacao = $oParam->sObservacao;
            $iDestino = $oParam->iDestino;
            $iCodigoBem = $codigobem;
            $endpoint = $_ENV['URLRFID'] ?? '';
    
            if (empty($endpoint)) {
                throw new RuntimeException('Endpoint da API não configurado');
            }

            $placaBem = obterDadosBem($iCodigoBem);
            $motivoBaixa = obterMotivoBaixa($iMotivo);
    
            $token = require("conectaAPI.php");
        
            if (!$token) {
              echo 'alert("Token não encontrado ou inválido. Por favor, gere um novo token.");';
              echo 'return;';
            }
                        
            if (!verificarRegistroBem($placaBem->t52_ident, $token, $iCodigoBem)) {
                salvarBaixapendentes($motivoBaixa->t51_descr, $sObservacao, $placaBem->t52_ident, $iCodigoBem);
                return 'erro';
            }
    
            $dadosBaixa = prepararDadosBaixa(
                $placaBem->t52_ident,
                $dDataBaixa,
                $motivoBaixa->t51_descr,
                $sObservacao
            );
    
            $response = enviarBaixaParaAPI($endpoint, $token, $dadosBaixa);
            $decode = json_decode($response, true);
    
            if (!baixaFoiProcessadaComSucesso($decode)) {
                salvarBaixapendentes($motivoBaixa->t51_descr, $sObservacao, $placaBem->t52_ident, $iCodigoBem);
                return 'erro';
            }
    
            return 'success';
    
        } catch (Exception $e) {
            error_log("Erro no processo de baixa de bem: " . $e->getMessage());
            if (isset($placaBem)) {
               salvarBaixapendentes($motivoBaixa->t51_descr ?? '', $sObservacao ?? '', $placaBem->t52_ident ?? '', $iCodigoBem ?? 0);
            }
            return 'erro';
        }
        break;
    case 'enviarBenspendentes':

      $iDBInstituicao = db_getsession("DB_instit");
      $dadosApi = db_query("select * from cfpatriinstituicao where t59_instituicao = $iDBInstituicao "); // consulta de Dados da API
      $dadosApi = db_utils::fieldsMemory($dadosApi, 0);
      $endpoint = $_ENV['URLRFID'];

      if ($dadosApi->t59_ativo == 't') {

        $token = require("conectaAPI.php");

        $clbemcontrolerfid = new cl_benscontrolerfid();

        foreach ($oParam->aBens as $aBens) {

          $sSqlBemcontrolerfid =  $clbemcontrolerfid->sql_query_file(null, "*", null, " t214_codigobem = $aBens->codigobem and t214_controlerfid = 2 ");
          $rsBemcontrolerfid = $clbemcontrolerfid->sql_record($sSqlBemcontrolerfid);

          if (pg_num_rows($rsBemcontrolerfid) > 0) {
            $oDadosBens      = new stdClass();
            $oBens = db_utils::fieldsMemory($rsBemcontrolerfid, 0);
          }

          $arraybens = array(
            'Codigo_bem'          => $oBens->t214_codigobem,
            'Placa_impressa'      => $oBens->t214_placabem,
            'Data_da_aquisicao'   => $oBens->t214_data_da_aquisicao,
            'Classificacao'       => $oBens->t214_classificacao,
            'Fornecedor'          => $oBens->t214_fornecedor,
            'Descricao_aquisicao' => $oBens->t214_descricao_aquisicao,
            'Departamento'        => $oBens->t214_departamento,
            'Divisao'             => $oBens->t214_divisao,
            'Convenio'            => $oBens->t214_convenio,
            'Situacao_bem'        => $oBens->t214_situacao_bem,
            'Valor_aquisicao'     => $oBens->t214_valor_aquisicao,
            'Valor_residual'      => $oBens->t214_valor_residual,
            'Valor_depreciavel'   => $oBens->t214_valor_depreciavel,
            'Valor_atual'         => $oBens->t214_valor_atual,
            'Tipo_depreciacao'    => $oBens->t214_tipo_depreciacao,
            'Vida_util'           => $oBens->t214_vida_util,
            'Medida'              => $oBens->t214_medida,
            'Modelo'              => $oBens->t214_modelo,
            'Marca'               => $oBens->t214_marca,
            'Codigo_item_nota'    => $oBens->t214_codigo_item_nota,
            'Contabilizado'       => $oBens->t214_contabilizado,
            'Observacoes'         => $oBens->t214_observacoes,

          );
          if ($oBens->t214_codigo_lote) { // Quando o Bem é Global
            $arraybensglobal = array(
              'Codigo_lote'       => $oBens->t214_codigo_lote,
              'Quant_lote'        => $oBens->t214_quant_lote,
              'Descricao_lote'    => $oBens->t214_descricao_lote,
              'Itbql'             => $oBens->t214_itbql,
              'Observacoesimovel' => $oBens->t214_observacoesimovel,
              'Cod_notafiscal'    => $oBens->t214_cod_notafiscal,
              'Empenho'           => $oBens->t214_empenho,
              'Cod_ordemdecompra' => $oBens->t214_cod_ordemdecompra,
              'Garantia'          => $oBens->t214_garantia,
              'Empenhosistema'    => $oBens->t214_empenhosistema
            );
            $arraybens = array_merge($arraybens, $arraybensglobal);
          }

          $arraybensjson = json_encode(DBString::utf8_encode_all($arraybens));

          $bens = array('data' => $arraybensjson, 'PlacaAnterior' => $oBens->t214_placabem, 'Descricao' => $oBens->t214_descbem);
          $curl = curl_init();
          curl_setopt_array($curl, array(
            CURLOPT_URL => $endpoint.'/ws/add/bem?a=a',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $bens,
            CURLOPT_HTTPHEADER => array(
              'Authorization: ' . $token
            ),
          ));
          $response = curl_exec($curl);
          if (curl_errno($curl))
            echo curl_error($curl);
          else {
            $decode = json_decode($response, true);
          }
          if ($decode['msg'] == 'Placa repetida' || $decode['status'] == 'success') {
             excluirBenspendentes($oBens->t214_codigobem, 2);
          }
          curl_close($curl);
        }
        if ($decode['msg'] == 'Placa repetida' ) {
          return 'placarepetida';
        }

        if ($decode['status'] == 'success') {
          return 'success';
        }
      
        return 'erro';
      }
      return $dadosApi->t59_ativo;
      break;

    case 'enviarBaixaspendentes':
        try {
            $iDBInstituicao = db_getsession("DB_instit");
            $endpoint = $_ENV['URLRFID'] ?? '';
            
            if (empty($endpoint)) {
                throw new RuntimeException('Endpoint da API não configurado');
            }
    
            $dadosApi = obterDadosInstituicao($iDBInstituicao);
            if ($dadosApi->t59_ativo != 't') {
                return $dadosApi->t59_ativo;
            }

            $token = require("conectaAPI.php");
            $clbemcontrolerfid = new cl_benscontrolerfid();
            $resultadoFinal = 'success';
    
            foreach ($oParam->aBens as $aBens) {
                $processamentoBem = processarBaixaPendente($clbemcontrolerfid,$aBens,$token,$endpoint );
    
                if ($processamentoBem !== true) {
                    $resultadoFinal = 'erro';
                }
            }
    
            return $resultadoFinal;
    
        } catch (Exception $e) {
            error_log("Erro ao enviar baixas pendentes: " . $e->getMessage());
            return 'erro';
        }
        break;
  }
}

function processarBaixaPendente(cl_benscontrolerfid $controller,object $bem,string $token,string $endpoint): bool 
{
  try {

      $dadosBem = obterDadosBemPendente($controller, $bem->codigobem);
      if (!$dadosBem) {
          return false;
      }

      if (!verificarRegistroBem($bem->placabem, $token, $bem->codigobem)) {
          return false;
      }

      $dadosBaixa = prepararDadosBaixaPendente($dadosBem);
      $response = enviarBaixaParaAPI($endpoint, $token, $dadosBaixa);
      $decode = json_decode($response, true);

      if (baixaFoiProcessadaComSucesso($decode)) {
          excluirBensPendentes($dadosBem->t214_codigobem, 3);
          return true;
      }

      return false;

  } catch (Exception $e) {
      error_log("Erro ao processar bem {$bem->codigobem}: " . $e->getMessage());
      return false;
  }
}

function obterDadosBemPendente(cl_benscontrolerfid $controller, int $codigoBem): ?object 
{
    $sql = $controller->sql_query_file(null, "*", null, "t214_codigobem = $codigoBem AND t214_controlerfid = 3");
    $result = $controller->sql_record($sql);

    return (pg_num_rows($result) > 0) ? db_utils::fieldsMemory($result, 0) : null;
}

function prepararDadosBaixaPendente(object $dadosBem): array 
{
    $dataBaixa = str_replace("-", "", $dadosBem->t214_dtlancamento) . "000000";

    return [
        'DataBaixa' => $dataBaixa,
        'MotivoBaixa' => $dadosBem->t214_departamento,
        'Observacao' => $dadosBem->t214_observacoes,
        'Bens' => [
            [
                'PlacaAtual' => "",
                'PlacaAnterior' => $dadosBem->t214_placabem
            ]
        ]
    ];
}

function formatarDataBaixa(string $data): string 
{
    return implode("", array_reverse(explode("/", $data))) . "000000";
}

function obterDadosInstituicao(int $instituicaoId): object 
{
    $result = db_query("SELECT * FROM cfpatriinstituicao WHERE t59_instituicao = $instituicaoId");
    return db_utils::fieldsMemory($result, 0);
}

function obterDadosBem(int $bemId): object 
{
    $result = db_query("SELECT * FROM bens WHERE t52_bem = $bemId");
    return db_utils::fieldsMemory($result, 0);
}

function obterMotivoBaixa(int $motivoId): object 
{
    $result = db_query("SELECT t51_descr FROM bensmotbaixa WHERE t51_motivo = $motivoId");
    return db_utils::fieldsMemory($result, 0);
}

function verificarRegistroBem(string $placa, string $token, int $codigoBem): bool 
{    
    return consultarRegistro($placa, $token, $codigoBem) !== false;
}

function prepararDadosBaixa(string $placa, string $data, string $motivo, string $observacao): array 
{
    return [
        'DataBaixa' => $data,
        'MotivoBaixa' => $motivo,
        'Observacao' => $observacao,
        'Bens' => [
            [
                'PlacaAtual' => "",
                'PlacaAnterior' => $placa
            ]
        ]
    ];
}

function enviarBaixaParaAPI(string $endpoint, string $token, array $dados): string 
{
    $curl = curl_init();
    $jsonDados = json_encode(DBString::utf8_encode_all($dados));
    
    curl_setopt_array($curl, [
        CURLOPT_URL => $endpoint.'/ws/add/baixa',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => ['Dados' => $jsonDados],
        CURLOPT_HTTPHEADER => [
            'Authorization: ' . $token,
            'Content-Type: multipart/form-data'
        ],
    ]);

    $response = curl_exec($curl);
    $error = curl_error($curl);
    curl_close($curl);

    if ($error) {
        throw new RuntimeException("Erro cURL: $error");
    }

    return $response;
}

function baixaFoiProcessadaComSucesso(?array $response): bool 
{
    if (!$response || !isset($response['msg']['id'])) {
        return false;
    }
    
    return substr($response['msg']['id'], 4, 3) == 200;
}

function salvarBenspendentes($oParam, $placa, $descricao)
{
  if (!$oParam['Codigo_bem']) {
    $codigobem = db_query("select * from bens where t52_ident = '$placa'");
    $codigobem = db_utils::fieldsMemory($codigobem, 0);
    $oParam['Codigo_bem'] = $codigobem->t52_bem;
  }

  $clbemcontrolerfid = new cl_benscontrolerfid(); 
  $clbemcontrolerfid->t214_codigobem = $oParam['Codigo_bem'];
  $clbemcontrolerfid->t214_placabem = $placa ? $placa : "0";
  $clbemcontrolerfid->t214_descbem = $descricao ? $descricao : "0";
  $clbemcontrolerfid->t214_placa_impressa = $oParam['Placa_impressa'] ? $oParam['Placa_impressa'] : 0;
  $clbemcontrolerfid->t214_usuario = db_getsession('DB_id_usuario');
  $clbemcontrolerfid->t214_dtlancamento = date('Y-m-d', db_getsession('DB_datausu'));
  $clbemcontrolerfid->t214_instit = db_getsession('DB_instit');
  $clbemcontrolerfid->t214_data_da_aquisicao = ($oParam['Data_da_aquisicao']) ? $oParam['Data_da_aquisicao'] : "0";
  $clbemcontrolerfid->t214_classificacao = ($oParam['Classificacao']) ? $oParam['Classificacao'] : "0";
  $clbemcontrolerfid->t214_fornecedor = ($oParam['Fornecedor']) ? $oParam['Fornecedor'] : "0";
  $clbemcontrolerfid->t214_descricao_aquisicao = ($oParam['Descricao_aquisicao']) ? $oParam['Descricao_aquisicao'] : "0";
  $clbemcontrolerfid->t214_departamento = ($oParam['Departamento']) ? $oParam['Departamento'] : "0";
  $clbemcontrolerfid->t214_divisao = ($oParam['Divisao']) ? $oParam['Divisao'] : "0";
  $clbemcontrolerfid->t214_convenio = ($oParam['Convenio']) ? $oParam['Convenio'] : "0";
  $clbemcontrolerfid->t214_situacao_bem = ($oParam['Situacao_bem']) ? $oParam['Situacao_bem'] : "0";
  $clbemcontrolerfid->t214_valor_aquisicao = ($oParam['Valor_aquisicao']) ? $oParam['Valor_aquisicao'] : "0";
  $clbemcontrolerfid->t214_valor_residual = ($oParam['Valor_residual']) ? $oParam['Valor_residual'] : "0";
  $clbemcontrolerfid->t214_valor_depreciavel = ($oParam['Valor_depreciavel']) ? $oParam['Valor_depreciavel'] : "0";
  $clbemcontrolerfid->t214_tipo_depreciacao = ($oParam['Tipo_depreciacao']) ? $oParam['Tipo_depreciacao'] : "0";
  $clbemcontrolerfid->t214_valor_atual = ($oParam['Valor_atual']) ? $oParam['Valor_atual'] : "0";
  $clbemcontrolerfid->t214_vida_util = ($oParam['Vida_util']) ? $oParam['Vida_util'] : "0";
  $clbemcontrolerfid->t214_medida = ($oParam['Medida']) ? $oParam['Medida'] : "0";
  $clbemcontrolerfid->t214_modelo = ($oParam['Modelo']) ? $oParam['Modelo'] : "0";
  $clbemcontrolerfid->t214_marca = ($oParam['Marca']) ? $oParam['Marca'] : "0";
  $clbemcontrolerfid->t214_codigo_item_nota = ($oParam['Codigo_item_nota']) ? $oParam['Codigo_item_nota'] : "0";
  $clbemcontrolerfid->t214_contabilizado = ($oParam['Contabilizado']) ? $oParam['Contabilizado'] : "0";
  $clbemcontrolerfid->t214_observacoes = ($oParam['Observacoes']) ? $oParam['Observacoes'] : "0";
  $clbemcontrolerfid->t214_codigo_lote = ($oParam['Codigo_lote']) ? $oParam['Codigo_lote'] : "0";
  $clbemcontrolerfid->t214_quant_lote = ($oParam['Quant_lote']) ? $oParam['Quant_lote'] : "0";
  $clbemcontrolerfid->t214_descricao_lote = ($oParam['Descricao_lote']) ? $oParam['Descricao_lote'] : "0";
  $clbemcontrolerfid->t214_itbql = ($oParam['Itbql']) ? $oParam['Itbql'] : "0";
  $clbemcontrolerfid->t214_observacoesimovel = ($oParam['Observacoesimovel']) ? $oParam['Observacoesimovel'] : "0";
  $clbemcontrolerfid->t214_cod_notafiscal = ($oParam['Cod_notafiscal']) ? $oParam['Cod_notafiscal'] : "0";
  $clbemcontrolerfid->t214_empenho = ($oParam['Empenho']) ? $oParam['Empenho'] : "0";
  $clbemcontrolerfid->t214_cod_ordemdecompra = ($oParam['Cod_ordemdecompra']) ? $oParam['Cod_ordemdecompra'] : "0";
  $clbemcontrolerfid->t214_garantia = ($oParam['Garantia']) ? $oParam['Garantia'] : "0";
  $clbemcontrolerfid->t214_empenhosistema = ($oParam['Empenhosistema']) ? $oParam['Empenhosistema'] : "0";
  $clbemcontrolerfid->t214_controlerfid = 2;

  $sSqlBuscaDadosBem          = $clbemcontrolerfid->sql_query_file(null, " * ", null, " t214_placabem = $clbemcontrolerfid->t214_placabem and t214_controlerfid = $clbemcontrolerfid->t214_controlerfid");
  $rsBuscaDadosBem            = $clbemcontrolerfid->sql_record($sSqlBuscaDadosBem);

  if ($clbemcontrolerfid->numrows > 0) {
    $clbemcontrolerfid->alterar($clbemcontrolerfid->t214_codigobem);
    return;
  }

  $clbemcontrolerfid->incluir();
  return;
}
function excluirBenspendentes($t214_codigobem, $controle)
{
  $clbemcontrolerfid = new cl_benscontrolerfid();
  $clbemcontrolerfid->excluir("", "t214_codigobem = $t214_codigobem and t214_controlerfid = $controle");
  return;
}
function salvarBaixapendentes($motivodabaixa, $observacao, $placa, $iCodigoBem)
{
 
  $descricaoBem = db_query("select * from bens where t52_bem = $iCodigoBem");                // consulta de Dados dos Bens
  $descricaoBem = db_utils::fieldsMemory($descricaoBem, 0);
 
  $clbemcontrolerfid = new cl_benscontrolerfid();
  $clbemcontrolerfid->t214_codigobem           = $iCodigoBem;
  $clbemcontrolerfid->t214_placabem            = $placa;
  $clbemcontrolerfid->t214_descbem             = $descricaoBem->t52_descr;
  $clbemcontrolerfid->t214_usuario             = db_getsession('DB_id_usuario');
  $clbemcontrolerfid->t214_dtlancamento        = date('Y-m-d', db_getsession('DB_datausu'));
  $clbemcontrolerfid->t214_instit              = db_getsession('DB_instit');
  $clbemcontrolerfid->t214_observacoes         = $observacao;
  $clbemcontrolerfid->t214_departamento        = $motivodabaixa;
  $clbemcontrolerfid->t214_controlerfid        = 3;

  $sSqlBuscaDadosBem          = $clbemcontrolerfid->sql_query_file(null, " * ", null, " t214_placabem = $placa and t214_controlerfid = $clbemcontrolerfid->t214_controlerfid");
  $rsBuscaDadosBem            = $clbemcontrolerfid->sql_record($sSqlBuscaDadosBem);

  if ($clbemcontrolerfid->numrows > 0) {
    $clbemcontrolerfid->alterar($clbemcontrolerfid->t214_codigobem);
    return;
  }
  $clbemcontrolerfid->incluir();
  return;
}
function atualizarbens($codexterno, $codbem)
{
  $clbens = new cl_bens();
  $clbens->t52_bem        = $codbem;
  $clbens->t52_codexterno = $codexterno;
  $clbens->alterar($codbem);
}
function consultarRegistro(string $placaanterior, string $token, string $codigobem): string
{
    $endpoint = $_ENV['URLRFID'] ?? '';
    
    if (empty($endpoint)) {
        throw new RuntimeException('URL endpoint não configurada');
    }

    try {

        $dados = [
            'Key' => 'PlacaAnterior',
            'Bens' => [
                DBString::utf8_encode_all(['Valor' => $placaanterior])
            ]
        ];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $endpoint.'/ws/check/bem',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query(['Dados' => json_encode($dados)]),
            CURLOPT_HTTPHEADER => [
                'Authorization: ' . $token,
                'Content-Type: application/x-www-form-urlencoded'
            ],
        ]);

        $response = curl_exec($curl);
        
        if (curl_errno($curl)) {
            throw new RuntimeException('Erro cURL: ' . curl_error($curl));
        }

        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        if ($httpCode !== 200) {
            throw new RuntimeException("HTTP status code inválido: {$httpCode}");
        }

        $decode = json_decode($response, true) ?? [];
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('Resposta JSON inválida: ' . json_last_error_msg());
        }

        if (!empty($decode['error'])) {
            throw new RuntimeException('Erro na API: ' . ($decode['msg'] ?? 'Erro desconhecido'));
        }

        if (empty($decode['msg']['Dados'])) {
            throw new RuntimeException('Dados da resposta estão vazios');
        }

        $dadosArray = json_decode($decode['msg']['Dados'], true);
        if (empty($dadosArray)) {
            throw new RuntimeException('Falha ao decodificar dados da resposta');
        }

        $situacao = filter_var($dadosArray[0]['Situacao'] ?? null, FILTER_VALIDATE_BOOLEAN);

        if ($situacao) {
            return 'success';
        }

        return 'erro';
        
    } catch (Exception $e) {
        error_log("Erro em consultarRegistro: " . $e->getMessage());
        return 'erro';
    } finally {
        if (isset($curl)) {
            curl_close($curl);
        }
    }
}
