<?php
namespace App\Models\Regulacao;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class PassageiroVeiculo extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'tfd.tfd_passageiroveiculo';
    protected $primaryKey = 'tf19_i_codigo';
    public $timestamps = false;

    protected $fillable = [
        'tf19_i_cgsund',
        'tf19_i_veiculodestino',
        'tf19_i_pedidotfd',
        'tf19_i_valido',
        'tf19_i_tipopassageiro',
        'tf19_c_localsaida',
        'tf19_i_colo',
        'tf19_i_fica',
        'tf19_i_acompanhante'
    ];

    public function destino()
    {
        return $this->belongsTo(VeiculoDestino::class, 'tf19_i_veiculodestino', 'tf18_i_codigo');
    }

    public function cgs()
    {
        return $this->belongsTo(CgsUnd::class, 'tf19_i_cgsund', 'z01_i_cgsund');
    }

    public function pedido()
    {
        return $this->belongsTo(TfdPedidoTfd::class, 'tf19_i_pedidotfd', 'tf01_i_codigo');
    }
}
