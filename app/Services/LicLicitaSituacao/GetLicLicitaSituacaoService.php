<?php

namespace App\Services\LicLicitaSituacao;

use App\Repositories\Patrimonial\Licitacao\LicLicitaSituacaoRepository;

class GetLicLicitaSituacaoService{
    private LicLicitaSituacaoRepository $licLicitaSituacaoRepository;

    public function __construct()
    {
        $this->licLicitaSituacaoRepository = new LicLicitaSituacaoRepository();
    }

    public function execute(object $data){
        if(empty($data->l11_sequencial)){
            return [
                'status'  => 400,
                'message' => 'Por favor, informe a situação da licitação.',
                'data'    => []
            ];
        }

        $oResult = $this->licLicitaSituacaoRepository->getBySequencial($data->l11_sequencial);
        if(empty($oResult)){
            return [
                'status'  => 400,
                'message' => 'Não foi possivel inserir a situação, tente novamente',
                'data'    => []
            ];
        }

        return [
            'status'  => 200,
            'message' => 'Situação salva com sucesso',
            'data'    => [
                'licsituacao' => $oResult
            ]
        ];
    }
}
