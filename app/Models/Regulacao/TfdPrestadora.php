<?php

namespace App\Models\Regulacao;

use App\Models\LegacyModel;
use App\Traits\LegacyAccount;

class TfdPrestadora extends LegacyModel
{
    use LegacyAccount;
    /**
     * Nome da tabela com schema.
     */
    protected $table = 'tfd.tfd_prestadora';

    /**
     * Chave primária da tabela.
     */
    protected $primaryKey = 'tf25_i_codigo';

    /**
     * A tabela não utiliza timestamps.
     */
    public $timestamps = false;

    /**
     * Campos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'tf25_i_cgm',
        'tf25_c_cnes',
        'tf25_i_destino',
    ];

    /**
     * Relacionamento: Prestadora pertence a um CGM (Cadastro Geral de Municípios).
     */
    public function cgm()
    {
        return $this->belongsTo(\App\Models\Cgm::class, 'tf25_i_cgm', 'z01_numcgm');
    }

    /**
     * Relacionamento: Prestadora pertence a um Destino.
     */
    public function destino()
    {
        return $this->belongsTo(TfdDestino::class, 'tf25_i_destino', 'tf03_i_codigo');
    }

    /**
     * Relacionamento: Prestadora pode ter vários vínculos com centrais de agendamento.
     */
    public function prestadoraCentraisAgendamento()
    {
        return $this->hasMany(TfdPrestadoraCentralAgend::class, 'tf10_i_prestadora', 'tf25_i_codigo');
    }
}
