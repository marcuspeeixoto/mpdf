<?php

namespace App\Services\PcorcamaAexos;

use App\Helpers\FileHelper;
use App\Repositories\Patrimonial\Licitacao\PcorcamanexosRepository;

class DownloadAnexo {
  private PcorcamanexosRepository $pcorcamanexosRepository;

  public function __construct()
  {
    $this->pcorcamanexosRepository = new PcorcamanexosRepository();
  }

  public function execute(object $data)
  {
    global $conn;

    if (empty($data->pc98_sequencial)) {
      return [
        'status' => 500,
        'message' => 'Informe o identificador do documento'
      ];
    }

    try {
      $oid = $this->pcorcamanexosRepository->getOid($data->pc98_sequencial);
      $oidBanco = $oid[0]->pc98_anexo;

      $nomeBanco = $this->pcorcamanexosRepository->getnome($data->pc98_sequencial);
      $nomeArquivo = $nomeBanco[0]->pc98_nomearquivo;

      $sNomeArquivo = 'tmp/' . FileHelper::sanitizeFileName(FileHelper::replaceSpecialChars($nomeArquivo));

      pg_query($conn, 'BEGIN');

      $lo = pg_lo_open($conn, $oidBanco, 'r');
      if (!$lo) {
        throw new \Exception('Erro ao abrir o OID para leitura.');
      }

      $conteudo = '';
      while (true) {
        $chunk = pg_lo_read($lo, 8192); // lê em blocos de 8KB
        if ($chunk === '') {
          break;
        }
        $conteudo .= $chunk;
      }

      pg_lo_close($lo);
      pg_query($conn, 'COMMIT');

      file_put_contents($sNomeArquivo, $conteudo);

      if (!file_exists($sNomeArquivo) || filesize($sNomeArquivo) !== strlen($conteudo)) {
        throw new \Exception('Erro ao salvar o arquivo localmente.');
      }

      return [
        'status' => 200,
        'message' => 'Documento exportado com sucesso!',
        'data' => [
          'nome' => $sNomeArquivo
        ]
      ];
    } catch (\Throwable $e) {
      pg_query($conn, 'ROLLBACK');
      return [
        'status' => 500,
        'message' => $e->getMessage()
      ];
    }
  }
}