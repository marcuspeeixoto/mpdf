<?php

namespace App\Models\Regulacao;

use App\Models\LegacyModel;
use App\Models\Regulacao\VeiculoDestino;
use App\Traits\LegacyAccount;
use Illuminate\Database\Eloquent\Model;

class TfdDestino extends LegacyModel
{
    use LegacyAccount;
    /**
     * Nome da tabela com schema PostgreSQL.
     */
    protected $table = 'tfd.tfd_destino';

    /**
     * Chave primária da tabela.
     */
    protected $primaryKey = 'tf03_i_codigo';

    /**
     * A tabela não possui timestamps (created_at / updated_at).
     */
    public $timestamps = false;

    /**
     * Campos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'tf03_c_descr',
        'tf03_i_tipodistancia',
        'tf03_f_distancia',
        'tf03_d_validadeini',
        'tf03_d_validadefim',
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
