<?php

namespace App\Services\LicAnexoPncpDocumento;

use App\Models\Patrimonial\Licitacao\LicAnexoPncp;
use App\Models\Patrimonial\Licitacao\LicAnexoPncpDocumento;
use App\Repositories\Patrimonial\Licitacao\LicAnexoPncpDocumentoRepository;
use App\Repositories\Patrimonial\Licitacao\LicAnexoPncpRepository;
use Illuminate\Support\Facades\DB;

class InsertLicanexopncpdocumentoService {

    private LicAnexoPncpDocumentoRepository $licAnexoPncpDocumentoRepository;
    private LicAnexoPncpRepository $licAnexoPncpRepository;

    public function __construct() {
        $this->licAnexoPncpDocumentoRepository = new LicAnexoPncpDocumentoRepository();
        $this->licAnexoPncpRepository = new LicAnexoPncpRepository();
    }

    public function execute(object $data) {

        if (empty($data->l20_codigo) || empty($data->file)) {
            return [
                'status' => 500,
                'message' => 'Dados obrigatórios não informados.'
            ];
        }

        try {
            $conteudo = file_get_contents($data->file['tmp_name']);

            if ($conteudo === false || strlen($conteudo) === 0) {
                throw new \Exception('Erro ao ler o conteúdo do arquivo.');
            }

            // Uma única conexão para tudo
            $pdo = DB::connection()->getPdo();
            $pdo->beginTransaction();

            // 1. Insere registro principal
            $anexo = new LicAnexoPncp([
                'l215_liclicita'  => $data->l20_codigo,
                'l215_dataanexo'  => date('Y-m-d'),
                'l215_id_usuario' => $data->id_usuario,
                'l215_hora'       => date('H:i'),
                'l215_instit'     => $data->instit,
            ]);

            $oLicAnexo = $this->licAnexoPncpRepository->save($anexo);

            if (empty($oLicAnexo->l215_sequencial)) {
                throw new \Exception('Erro ao inserir o anexo.');
            }

            // 2. Criar OID e gravar arquivo dentro do banco
            $oid = $pdo->pgsqlLOBCreate();

            if (!$oid) {
                throw new \Exception('Falha ao criar o OID.');
            }

            $stream = $pdo->pgsqlLOBOpen($oid, 'w');

            if (!$stream) {
                throw new \Exception("Falha ao abrir LO para escrita.");
            }

            fwrite($stream, $conteudo);
            fclose($stream);

            // 3. Inserir documento vinculado
            $doc = new LicAnexoPncpDocumento([
                'l216_licanexospncp'  => $oLicAnexo->l215_sequencial, // nome do campo corrigido
                'l216_documento'     => $data->file['name'],
                'l216_nomedocumento' => $data->file['name'],
                'l216_tipoanexo'     => $data->tipo_documento,
                'l216_anexo'         => $oid,
            ]);

            $oResult = $this->licAnexoPncpDocumentoRepository->save($doc);

            if (empty($oResult->l216_sequencial)) {
                throw new \Exception('Erro ao inserir o documento do anexo.');
            }

            // 4. Encerra a transação
            $pdo->commit();

            return [
                'status' => 200,
                'message' => 'Sucesso',
                'data' => [
                    'anexo' => $oLicAnexo,
                    'documento' => $oResult,
                    'oid' => $oid
                ]
            ];

        } catch (\Exception $e) {

            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }

            return [
                'status'  => 500,
                'message' => 'Erro ao inserir o anexo: ' . $e->getMessage()
            ];
        }
    }
}
