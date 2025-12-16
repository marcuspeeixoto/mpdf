<?php
namespace App\Models\Regulacao;

use App\Models\LegacyModel;
use App\Models\Veiculos\VeicMotorista;
use App\Traits\LegacyAccount;

class VeiculoDestino extends LegacyModel
{
    use LegacyAccount;

    protected $table = 'tfd.tfd_veiculodestino';
    protected $primaryKey = 'tf18_i_codigo';
    public $timestamps = false;

    protected $fillable = [
        'tf18_i_veiculo',
        'tf18_i_destino',
        'tf18_i_motorista',
        'tf18_d_datasaida',
        'tf18_c_horasaida',
        'tf18_d_dataretorno',
        'tf18_c_horaretorno',
    ];

    public function passageiros()
    {
        return $this->hasMany(PassageiroVeiculo::class, 'tf19_i_veiculodestino', 'tf18_i_codigo');
    }

    public function destino()
    {
        return $this->belongsTo(RegulacaoDestino::class, 'tf18_i_destino', 'tf03_i_codigo');
    }

    public function motorista()
    {
        return $this->belongsTo(VeicMotorista::class, 'tf18_i_motorista', 've05_codigo');
    }
}
