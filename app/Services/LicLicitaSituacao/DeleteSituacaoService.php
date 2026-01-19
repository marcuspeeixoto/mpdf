<?php

namespace App\Services\LicLicitaSituacao;

use App\Repositories\Patrimonial\Licitacao\LicLicitaSituacaoRepository;
use App\Services\LicAnexoPncpDocumento\DeleteLicAnexoPncpDocumentoService;

class DeleteSituacaoService{
    private LicLicitaSituacaoRepository $licLicitaSituacaoRepository;
    private DeleteLicAnexoPncpDocumentoService $deleteLicAnexoPncpDocumentoService;

    public function __construct()
    {
        $this->licLicitaSituacaoRepository = new LicLicitaSituacaoRepository();
        $this->deleteLicAnexoPncpDocumentoService = new DeleteLicAnexoPncpDocumentoService();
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
                'message' => 'Nenhuma situação da licitação encontrada.',
                'data'    => []
            ];
        }

        $oAnexos = $this->licLicitaSituacaoRepository->getAnexosBySituacao($oResult->l11_sequencial, $data->term);
        if(!empty($oAnexos)){
            foreach($oAnexos as $anexo){
                $this->deleteLicAnexoPncpDocumentoService->execute((object)[
                    'l216_sequencial' => $anexo->l216_sequencial,
                ]);
            }
        }
        
        $this->licLicitaSituacaoRepository->delete($oResult);

        return [
            'status'  => 200,
            'message' => 'Situação recuperada com sucesso',
            'data'    => [
                'licsituacao' => $oResult
            ]
        ];
    }
}
