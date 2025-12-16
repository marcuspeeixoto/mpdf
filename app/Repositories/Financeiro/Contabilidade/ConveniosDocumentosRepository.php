<?php

namespace App\Repositories\Financeiro\Contabilidade;

use App\Models\Financeiro\Contabilidade\ConveniosDocumentos;
use Illuminate\Support\Facades\DB;

class ConveniosDocumentosRepository{
  private ConveniosDocumentos $model;

  public function __construct()
  {
    $this->model = new ConveniosDocumentos();
  }

  function getNextVal(){
    return $this->model->getNextval();
  }

  public function getByCode(int $c209_sequencial){
    return $this->model->where('c209_sequencial', $c209_sequencial)->first();
  }

  function save(ConveniosDocumentos $data){
    $data->save();
    return $data;
  }

  public function update(int $c209_sequencial, array $data){
    $oConvenios = $this->model->findOrFail($c209_sequencial);
    $oConvenios->update($data);

    return $oConvenios;
  }
  
  public function delete($c209_sequencial){
    $this->model
        ->where('c209_sequencial', $c209_sequencial)
        ->delete();
  }

  public function getAllByFilters($c209_convenio){
    $query = $this->model->query();

    $query->select(
      'c209_sequencial',
      'c209_convenio',
      'c209_descricao',
      'c209_nomearquivo',
      'c209_arquivo',
    );

    $query->where('c209_convenio', $c209_convenio ?? 1);

    $total = $query->count();

    $data = $query->get();

    return ['total' => $total, 'data' => $data->toArray()];
  }

  public function getName($c209_sequencial){
    $query = $this->model->query();
    $query->select('c209_nomearquivo', 'c209_arquivo');
    $query->where('c209_sequencial', $c209_sequencial);
    $data = $query->first();
    return $data ? [
        'c209_nomearquivo' => $data->c209_nomearquivo,
        'c209_arquivo'     => $data->c209_arquivo
    ] : null;
  }

  public function deleteByConvenios($c209_convenio){
    $this->model
      ->where('c209_convenio', $c209_convenio)
      ->delete();
  }

  /**
   * Salva um documento de convênio com arquivo como Large Object (OID) no PostgreSQL
   */
  public function saveWithLargeObject($convenio, $descricao, $arquivoPath, $nomeArquivo)
  {
    $pdo = DB::connection()->getPdo();
    $pdo->beginTransaction();
    try {
      // Cria o Large Object e obtém o OID
      $lo = $pdo->pgsqlLOBCreate();
      $stream = $pdo->pgsqlLOBOpen($lo, 'w');
      $file = fopen($arquivoPath, 'rb');
      stream_copy_to_stream($file, $stream);
      fclose($file);
      fclose($stream);

      $model = new ConveniosDocumentos();
      $model->c209_convenio = $convenio;
      $model->c209_descricao = $descricao;
      $model->c209_nomearquivo = $nomeArquivo;
      $model->c209_arquivo = $lo; // Salva o OID
      $model->save();

      $pdo->commit();
      return $model;
    } catch (\Exception $e) {
      $pdo->rollBack();
      throw $e;
    }
  }
}