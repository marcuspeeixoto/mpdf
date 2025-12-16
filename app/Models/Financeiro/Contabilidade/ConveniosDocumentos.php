<?php

namespace App\Models\Financeiro\Contabilidade;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class ConveniosDocumentos extends LegacyModel
{
  use LegacyAccount;

  public $timestamps = false;

  protected $table = 'convdocumentos';

  protected $primaryKey = 'c209_sequencial';

  public $incrementing = false;

  protected string $sequenceName = 'convdocumentos_c209_sequencial_seq';

  protected $fillable = [
            'c209_sequencial',
            'c209_convenio',
            'c209_descricao',
            'c209_nomearquivo',
            'c209_arquivo'
  ];

}
