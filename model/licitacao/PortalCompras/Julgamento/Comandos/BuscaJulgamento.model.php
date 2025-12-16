<?php

class BuscaJulgamento
{
    private array $envs;

    /**
     * Construtor
     */
    public function __construct()
    {
        $this->envs = parse_ini_file('legacy_config/apipcp/.env', true);
    }

    /**
     * Undocumented function
     *
     * @param integer $codigo
     * @param string $publicKey
     * @return array
     */
    public function execute(int $codigo, string $publicKey): array
    {
        try {

            $url = $this->envs['URL']."/comprador/$publicKey/processo/$codigo?idExterno=true";
            
            $client = new GuzzleHttp\Client();
            $res = $client->request('GET', $url, []);
    
            $resultado = json_decode($res->getBody()->__toString(), true);
    
            return [
                'success' => true,
                'message' => $resultado,
            ];
    
        } catch(GuzzleHttp\Exception\ClientException $e) {

            $responseBody = $e->getResponse()->getBody()->getContents();
            $resultado = json_decode($responseBody, true);
            
            // Verifica se existe a chave 'mensagem' no resultado
            $errorMessage = "Erro desconhecido";
            if (is_array($resultado)) {
                if (isset($resultado['mensagem'])) {
                    $errorMessage = $resultado['mensagem'];
                } elseif (isset($resultado['message'])) {
                    $errorMessage = $resultado['message'];
                } elseif (!empty($responseBody)) {
                    $errorMessage = $responseBody;
                }
            }
            
            return [
                'success' => false,
                'message' => "Erro: " . $errorMessage,
            ];

        } catch(\Exception $e) {

            // Captura qualquer outra exceção
            return [
                'success' => false,
                'message' => "Erro: " . $e->getMessage(),
            ];

        }
    }
}
