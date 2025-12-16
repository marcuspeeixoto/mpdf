<?php

namespace App\Models\Patrimonial\Licitacao;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JulgForneLicHist extends Model
{
    use HasFactory;

    protected $table = 'licitacao.julgfornelichist';
    protected $primaryKey = 'l39_codigo';
    public $incrementing = true;
    protected $keyType = 'int';
    
    const CREATED_AT = 'l39_created_at';
    const UPDATED_AT = 'l39_updated_at';

    protected $fillable = [
        'l39_julgfornelic',
        'l39_julgfornelicstatus',
        'l39_motivo',
    ];

    public function julgfornelic()
    {
        return $this->belongsTo(Julgfornelic::class, 'l39_julgfornelic', 'l38_codigo');
    }

    public function julgfornelicstatus()
    {
        return $this->belongsTo(JulgForneLicStatus::class, 'l39_julgfornelicstatus', 'l37_codigo');
    }
}