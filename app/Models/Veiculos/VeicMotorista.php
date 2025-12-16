<?php

namespace App\Models\Veiculos;

use App\Models\Cgm;
use Illuminate\Database\Eloquent\Model;

class VeicMotorista extends Model
{
    /**
     * Nome completo da tabela (com schema)
     */
    protected $table = 'veiculos.veicmotoristas';

    /**
     * Nome da chave primária
     */
    protected $primaryKey = 've05_codigo';

    /**
     * A chave primária não é auto-incrementável (pois o default é 0)
     */
    public $incrementing = false;

    /**
     * Tipo da chave primária
     */
    protected $keyType = 'int';

    /**
     * Desabilita timestamps (created_at / updated_at)
     */
    public $timestamps = false;

    /**
     * Campos que podem ser atribuídos em massa
     */
    protected $fillable = [
        've05_codigo',
        've05_numcgm',
        've05_habilitacao',
        've05_veiccadcategcnh',
        've05_dtvenc',
        've05_dtprimcnh',
        've05_veiccadmotoristasit',
        've05_instit',
    ];

    /**
     * Campos com tipo de data
     */
    protected $dates = [
        've05_dtvenc',
        've05_dtprimcnh',
    ];

    /**
     * Exemplo de relacionamento com CGM
     */
    public function cgm()
    {
        return $this->belongsTo(Cgm::class, 've05_numcgm', 'z01_numcgm');
    }

}
