<?php

namespace App\Services\LicAnexoPncpDocumento;

use App\Helpers\FileHelper;
use App\Repositories\Patrimonial\Licitacao\LicAnexoPncpDocumentoRepository;
use Illuminate\Support\Facades\DB;

class DownloadLicAnexoPncpDocumentoService {

    private LicAnexoPncpDocumentoRepository $licAnexoPncpDocumentoRepository;

    public function __construct() {
        $this->licAnexoPncpDocumentoRepository = new LicAnexoPncpDocumentoRepository();
    }

    public function execute(object $data) {

        if (empty($data->l216_sequencial)) {
            return [
                'status' => 500,
                'message' => 'Dados obrigatórios não informados.'
            ];
        }
        
        $oAnexo = $this->licAnexoPncpDocumentoRepository->find($data->l216_sequencial);
        if(empty($oAnexo)){
            return [
                'status' => 400,
                'message' => 'Nenhum anexo encontrado.'
            ];
        }
        
        $oid = $oAnexo->l216_anexo;
        $sNomeArquivo = str_replace(' ', '_', FileHelper::sanitizeFileName(FileHelper::replaceSpecialChars($oAnexo->l216_nomedocumento)));
        $sNomeTemp = 'tmp/' . $sNomeArquivo;
        
        $pdo = DB::connection()->getPdo();
        $pdo->beginTransaction();

        $stream = $pdo->pgsqlLOBOpen($oid, 'r');

        if (!$stream) {
            $pdo->rollBack();
            throw new \Exception('Erro ao abrir o OID para leitura.');
        }

        $conteudo = stream_get_contents($stream);
        fclose($stream);
        
        $pdo->commit();
        
        file_put_contents($sNomeTemp, $conteudo);

        if (!file_exists($sNomeTemp) || filesize($sNomeTemp) !== strlen($conteudo)) {
            throw new \Exception('Erro ao salvar o arquivo localmente.');
        }

        return [
            'status' => 200,
            'message' => 'Anexos encontrados.',
            'data' => [
                'anexo' => $sNomeTemp,
                'nome_arquivo' => $sNomeArquivo
            ]
        ];
    }
}
