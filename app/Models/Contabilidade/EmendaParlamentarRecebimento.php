<?php 

namespace App\Models\Contabilidade;

use App\Models\LegacyModel;

class EmendaParlamentarRecebimento extends LegacyModel
{
    protected $table = 'public.emendasparlamentaresrecebimentos';
    protected $primaryKey = 'c05_codigo';

    public $timestamps = true;

    protected $fillable = [
        'c05_codigoemenda',
        'c05_valorrecebido',
        'c05_datadisponibilizacao',
        'c05_instit',
    ];

    protected $casts = [
        'c05_valorrecebido'        => 'decimal:2',
        'c05_datadisponibilizacao' => 'date',
    ];

    /**
     * Relação com Emenda Parlamentar
     */
    public function emenda()
    {
        return $this->belongsTo(
            EmendaParlamentar::class,
            'c05_codigoemenda',
            'c04_codigo'
        );
    }

    public function recebimentos()
    {
        return $this->hasMany(
            EmendaParlamentarRecebimento::class,
            'c05_codigoemenda',
            'c04_codigo'
        );
    }

}
?>
