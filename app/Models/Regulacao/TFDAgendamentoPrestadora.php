<?php

namespace App\Models\Regulacao;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class TFDAgendamentoPrestadora extends LegacyModel
{
    use LegacyAccount;
    protected $table = 'tfd.tfd_agendamentoprestadora';
    protected $primaryKey = 'tf16_i_codigo';
    protected $sequence = 'tfd.tfd_agendamentoprestadora_tf16_i_codigo_seq';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'tf16_i_codigo',
        'tf16_i_prestcentralagend',
        'tf16_i_pedidotfd',
        'tf16_c_protocolo',
        'tf16_d_dataagendamento',
        'tf16_c_horaagendamento',
        'tf16_c_local',
        'tf16_i_login',
        'tf16_c_medico',
        'tf16_c_crmmedico',
        'tf16_c_cnsmedico',
        'tf16_d_datasistema',
        'tf16_c_horasistema',
        'tf16_sala',
        'tf16_sequencia',
        'tf16_c_nomeprestadora'
    ];

    public function prestadoraCentralAgend()
    {
        return $this->belongsTo(TfdPrestadoraCentralAgend::class, 'tf16_i_prestcentralagend', 'tf10_i_codigo');
    }
}
