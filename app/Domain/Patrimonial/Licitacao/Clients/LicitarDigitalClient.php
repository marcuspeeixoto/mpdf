<?php

namespace App\Domain\Patrimonial\Licitacao\Clients;

use App\Domain\Patrimonial\Licitacao\Exceptions\LicitarDigitalException;
use GuzzleHttp\Client;
use Exception;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\Exception\ConnectException;
use App\Models\Patrimonial\Licitacao\LogEnvioApi;
use App\Repositories\Patrimonial\Licitacao\LogEnvioApiRepository;

class LicitarDigitalClient
{
    private $options;
    private $client;

    public function __construct($apiKey, $apiSecret)
    {
        $this->client = new Client([
            'base_uri' => env('LICITAR_URL'),
            'timeout'  => 30,
        ]);
        $authString = "{$apiKey}:{$apiSecret}";
        $authToken = base64_encode($authString);

        $this->options['headers']['Content-Type'] = 'application/json';
        $this->options['headers']['Accept-Charset'] = 'utf-8';
        $this->options['headers']['Accept'] = 'application/json; charset=utf-8';
        $this->options['headers']['Authorization'] = 'Basic ' . $authToken; // Adicione 'Basic ' antes do token
    }

    public function doRequest($method, $uri, $dados = null, $buscarDados = false)
    {
        try {
            $options = $this->options;

            if (!empty($dados)) {
                $options['json'] = $dados;
            }

            $request = $this->client->request($method, $uri, $options);
            $statusCode = $request->getStatusCode();
            $response = json_decode($request->getBody(), true);

            if (!$buscarDados) {
                $this->salvaLog($dados, $response, $statusCode);
            }

            return $response;

        } catch (ClientException $e) {
            $response = $e->getResponse();
            $errorBody = json_decode($response->getBody()->getContents(), true);

            $exception = new LicitarDigitalException(
                $errorBody['message'] ?? 'Erro no cliente',
                $errorBody['status'] ?? 'error',
                $errorBody['errors'] ?? [],
                $response->getStatusCode()
            );

            if (!$buscarDados) {
                $this->salvaLog($dados, $exception, null, true);
            }

            throw $exception;

        } catch (ServerException $e) {
            throw new LicitarDigitalException(
                'Erro no servidor remoto.',
                $e->getCode(),
                ['response' => (string)$e->getResponse()->getBody()]
            );

        } catch (ConnectException $e) {

            $exception = new LicitarDigitalException(
                'Tempo de resposta excedido (timeout)'
            );

            if (!$buscarDados) {
                $this->salvaLog($dados, $exception, null, true);
            }

            throw $exception;
        } catch (Exception $e) {
            throw new LicitarDigitalException($e->getMessage(), $e->getCode());
        }
    }

    public function cadastrarProcess($dados, $atualizarProcesso = false)
    {
        $metodo = $atualizarProcesso ? 'PATCH' : 'POST';
        return $this->doRequest($metodo, 'createProcess', $dados);
    }

    /**
     * @param $unitId
     * @param $externalId
     * @return mixed|null
     * @throws LicitarDigitalException
     */
    public function buscarProcesso($unitId, $externalId)
    {
        return $this->doRequest(
            'GET',
            'getProcess/?externalId=' . $externalId . '&unitId=' . $unitId,
            null,
            true
        );
    }

    private function salvaLog($dados, $response, $statusCode = null, $isError = false)
    {
        if (!is_null($dados)) {
            $licitacao = $dados['externalId'];
        } else {
            $licitacao = $response['data']['id'];
        }

        $oLogEnvioApiRespository = new LogEnvioApiRepository();

        if (!$isError) {
            if (array_key_exists('message', $response)) {
                $value = $response['message'];
            } else {
                $value = $response['status'];
            }
        }
        $message = $isError ? json_encode($response->getErrors(), JSON_UNESCAPED_UNICODE) : $value;

        $aData = new LogEnvioApi([
            'l211_codigo' => $oLogEnvioApiRespository->getNextVal(),
            'l211_licitacao' => $licitacao,
            'l211_id_usuario' => session()->get('DB_id_usuario'),
            'l211_instit' => session()->get('DB_instit'),
            'l211_datahora' => date('Y-m-d H:i:s'),
            'l211_plataforma' => 2,
            'l211_status' => $isError ? $response->getStatusCode() : $statusCode,
            'l211_message' => $message
        ]);

        $oLogEnvioApiRespository->save($aData);
    }
}
