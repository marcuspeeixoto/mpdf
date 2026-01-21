<?php

namespace App\Services\LicLicitaSituacao;

use App\Repositories\Patrimonial\Licitacao\LicLicitaSituacaoRepository;

class GetLastSituacaoService{
    private LicLicitaSituacaoRepository $licLicitaSituacaoRepository;

    public function __construct()
    {
        $this->licLicitaSituacaoRepository = new LicLicitaSituacaoRepository();
    }

    public function execute(object $data){
        if(empty($data->l11_licsituacao)){
            return [
                'status'  => 400,
                'message' => 'Por favor, informe a situação da licitação.',
                'data'    => []
            ];
        }

        $oResult = $this->licLicitaSituacaoRepository->getLastSituacao($data->l20_codigo,$data->l11_licsituacao);

        return [
            'status'  => 200,
            'message' => 'Situação recuperada com sucesso',
            'data'    => [
                'licsituacao' => $oResult
            ]
        ];
    }
}
