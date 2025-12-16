<?php


namespace App\Models\Regulacao;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TfdPedidoTfd extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'tfd.tfd_pedidotfd';
    protected $primaryKey = 'tf01_i_codigo';
    public $incrementing = true;
    public $timestamps = false;
    protected $sequence = 'tfd.tfd_pedidotfd_tf01_i_codigo_seq';

    protected $fillable = [
        'tf01_i_codigo',
        'tf01_i_cgsund',
        'tf01_i_tipotransporte',
        'tf01_i_rhcbo',
        'tf01_d_datapedido',
        'tf01_d_datapreferencia',
        'tf01_i_depto',
        'tf01_i_situacao',
        'tf01_i_tipotratamento',
        'tf01_i_emergencia',
        'tf01_c_passagemplaca',
        'tf01_d_datasistema',
        'tf01_c_horasistema',
        'tf01_i_login',
        'tf01_t_obs',
        'tf01_i_profissionalsolic',
        'tf01_complespec',
        'tf01_rhcbosolicitante',
    ];

    public function agendamentoPrestadora()
    {
        return $this->hasOne(TFDAgendamentoPrestadora::class, 'tf16_i_pedidotfd', 'tf01_i_codigo');
    }

    public function acompanhante()
    {
        return $this->hasOne(TFDAcompanhante::class, 'tf13_i_pedidotfd', 'tf01_i_codigo');
    }
}
