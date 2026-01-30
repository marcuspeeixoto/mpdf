<?php

namespace App\Models\Regulacao;

use App\Models\LegacyModel;
use App\Models\Regulacao\VeiculoDestino;
use App\Traits\LegacyAccount;
use Illuminate\Database\Eloquent\Model;

class TFDSituacaoPedidoTFD extends LegacyModel
{
    use LegacyAccount;
    /**
     * Nome da tabela com schema PostgreSQL.
     */
    protected $table = 'tfd.tfd_situacaotfd';

    /**
     * Chave primária da tabela.
     */
    protected $primaryKey = 'tf26_i_codigo';

    /**
     * A tabela não possui timestamps (created_at / updated_at).
     */
    public $timestamps = false;

    /**
     * Campos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'tf28_i_situacao',
        'tf28_i_pedidotfd',
        'tf28_d_datasistema',
        'tf28_c_horasistema',
        'tf28_c_obs',
        'tf28_i_login'
    ];

    /**
     * Relacionamento: Destino pode ter várias Prestadoras vinculadas.
     */
    public function prestadoras()
    {
        return $this->hasMany(TfdPrestadora::class, 'tf25_i_destino', 'tf03_i_codigo');
    }

    /**
     * Relacionamento: Destino pode estar vinculado a várias viagens de veículo.
     */
    public function veiculosDestino()
    {
        return $this->hasMany(VeiculoDestino::class, 'tf18_i_destino', 'tf03_i_codigo');
    }
}
