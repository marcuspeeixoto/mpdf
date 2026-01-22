<?php

namespace App\Services\LicAnexoPncpDocumento;

use App\Models\Patrimonial\Licitacao\LicAnexoPncp;
use App\Models\Patrimonial\Licitacao\LicAnexoPncpDocumento;
use App\Repositories\Patrimonial\Licitacao\LicAnexoPncpDocumentoRepository;
use App\Repositories\Patrimonial\Licitacao\LicAnexoPncpRepository;
use Illuminate\Support\Facades\DB;

class GetLicanexopncpdocumentoService {

    private LicAnexoPncpDocumentoRepository $licAnexoPncpDocumentoRepository;

    public function __construct() {
        $this->licAnexoPncpDocumentoRepository = new LicAnexoPncpDocumentoRepository();
    }

    public function execute(object $data) {

        if (empty($data->l20_codigo)) {
            return [
                'status' => 500,
                'message' => 'Dados obrigatórios não informados.'
            ];
        }

        $oLicanexospncp = $this->licAnexoPncpDocumentoRepository->getByLicitacaoAndTermo($data->l20_codigo, $data->term ?? null);
        if(empty($oLicanexospncp)){
            return [
                'status' => 400,
                'message' => 'Nenhum anexo encontrado.'
            ];
        }

        return [
            'status' => 200,
            'message' => 'Anexos encontrados.',
            'data' => [
                'anexos' => $oLicanexospncp->toArray()
            ]
        ];
    }
}
