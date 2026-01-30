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
    protected $table = 'tfd.tfd_situacaopedidotfd';

    /**
     * Chave primária da tabela.
     */
    protected $primaryKey = 'tf28_i_codigo';
    public $incrementing = true;
    protected $sequence = 'tfd_situacaopedidotfd_tf28_i_codigo_seq';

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

}
