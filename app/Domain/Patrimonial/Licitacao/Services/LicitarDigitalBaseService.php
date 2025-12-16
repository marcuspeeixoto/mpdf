<?php

namespace App\Domain\Patrimonial\Licitacao\Services;

use App\Domain\Patrimonial\Licitacao\Clients\LicitarDigitalClient;
use App\Domain\Patrimonial\Licitacao\Models\ChavesAcessoApiModel;
use Exception;
use Illuminate\Http\Request;

abstract class LicitarDigitalBaseService
{
    protected $dadosAcesso;
    protected $client;

    /**
     * @param Request $request
     * @return void
     * @throws \Exception
     */
    protected function inicializarAcesso(Request $request): void
    {
        $instit = $request->session()->get('DB_instit');
        $chavesAcesso = ChavesAcessoApiModel::where('ca01_instit', $instit)->first();

        if (!$chavesAcesso || empty(env('LICITAR_URL'))) {
            throw new Exception('Não foi possível validar as configurações da integração. Verifique ' .
                'se a variável de ambiente LICITAR_URL e as chaves de acesso estão corretamente definidas.'
            );
        }

        $this->dadosAcesso = $chavesAcesso;
        $this->client = new LicitarDigitalClient($chavesAcesso->ca01_apikey, $chavesAcesso->ca01_apisecret);
    }

    public function traduzirFase($fase)
    {
        if (!$fase) {
            throw new \Exception('Fase inválida');
        }

        $fasesTraduzidas = [
            'dispute' => 'Disputa',
            'contract' => 'Contrato',
            'decision' => 'Decisão',
            'draft' => 'Fase Interna',
            'receivingProposals' => 'Recebendo Propostas'
        ];

        return $fasesTraduzidas[$fase] ?? $fase;

    }
}
