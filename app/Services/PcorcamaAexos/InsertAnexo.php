<?php

namespace App\Services\PcorcamaAexos;

use App\Repositories\Patrimonial\Licitacao\PcorcamanexosRepository;
use App\Repositories\Patrimonial\PcOrcamRepository;
use App\Support\String\StringHelper;

class InsertAnexo {
  private PcorcamanexosRepository $pcorcamanexosRepository;
  private PcOrcamRepository $pcOrcamRepository;

  public function __construct()
  {
    $this->pcorcamanexosRepository = new PcorcamanexosRepository();
    $this->pcOrcamRepository = new PcOrcamRepository();
  }

  public function execute(object $data){
      global $conn;

      if (empty($data->l20_codigo) || empty($data->files['documento'])) {
        return [
          'status' => 500,
          'message' => 'Dados obrigatórios não informados.'
        ];
      }

      $oOrcamento = $this->pcOrcamRepository->getByLicitacao($data->l20_codigo);
      if (empty($oOrcamento)) {
        return [
          'status' => 500,
          'message' => 'É necessário importar o julgamento para anexar o documento da Ata de Julgamento.'
        ];
      }

      try {
        $conteudo = file_get_contents($data->files['documento']['tmp_name']);
        if ($conteudo === false || strlen($conteudo) === 0) {
          throw new \Exception('Erro ao ler o conteúdo do arquivo.');
        }

        pg_query($conn, "BEGIN");

        $oid = pg_lo_create($conn);
        if (!$oid) {
          throw new \Exception('Falha ao criar o OID do arquivo.');
        }

        $this->pcorcamanexosRepository->insert([
          'pc98_nomearquivo' => StringHelper::convertToUtf8($data->files['documento']['name'], 'UTF-8', 'ISO-8859-1'),
          'pc98_codorc' => $oOrcamento->pc20_codorc,
          'pc98_anexo' => $oid
        ]);

        $lo = pg_lo_open($conn, $oid, "w");
        if (!$lo) {
          throw new \Exception('Falha ao abrir o objeto binário para escrita.');
        }

        $bytesWritten = pg_lo_write($lo, $conteudo);
        pg_lo_close($lo);

        if ($bytesWritten !== strlen($conteudo)) {
          throw new \Exception('Erro ao gravar o conteúdo no Large Object.');
        }

        pg_query($conn, "COMMIT");

        return [
          'status' => 200,
          'message' => 'Documento inserido com sucesso!',
          'data' => []
        ];
      } catch(\Throwable $e) {
        pg_query($conn, "ROLLBACK");

        return [
          'status' => 500,
          'message' => $e->getMessage()
        ];
      }
  }

}