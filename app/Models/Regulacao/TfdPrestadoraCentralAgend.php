<?php

namespace App\Models\Regulacao;

use App\Models\LegacyModel;
use App\Models\Regulacao\TFDAgendamentoPrestadora;
use App\Traits\LegacyAccount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TfdPrestadoraCentralAgend extends LegacyModel
{
    use LegacyAccount;
    /**
     * Nome da tabela com schema.
     */
    protected $table = 'tfd.tfd_prestadoracentralagend';

    /**
     * Chave primária.
     */
    protected $primaryKey = 'tf10_i_codigo';

    /**
     * A tabela não possui timestamps.
     */
    public $timestamps = false;

    /**
     * Campos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'tf10_i_prestadora',
        'tf10_i_centralagend',
        'tf10_d_validadeini',
        'tf10_d_validadefim',
    ];

    /**
     * Relacionamento: pertence a uma Prestadora.
     */
    public function prestadora(): BelongsTo
    {
        return $this->belongsTo(TfdPrestadora::class, 'tf10_i_prestadora', 'tf25_i_codigo');
    }

    /**
     * Relacionamento: tem vários Agendamentos de Prestadora.
     */
    public function agendamentosPrestadora()
    {
        return $this->hasMany(TFDAgendamentoPrestadora::class, 'tf16_i_prestcentralagend', 'tf10_i_codigo');
    }
}
