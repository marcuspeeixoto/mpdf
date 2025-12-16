<?php

namespace App\Models\Patrimonial\Licitacao;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class LogEnvioApi extends LegacyModel
{
  use LegacyAccount;

  public $timestamps = false;

  protected $table = 'logenvioapi';

  protected $primaryKey = 'l211_codigo';

  public $incrementing = false;

  protected string $sequenceName = 'logenvioapi_l211_codigo_seq';

  protected $fillable = [
    'l211_codigo',
    'l211_licitacao',
    'l211_id_usuario',
    'l211_instit',
    'l211_datahora',
    'l211_plataforma',
    'l211_status',
    'l211_message'
  ];
}
