<?php

namespace App\Models\Patrimonial\Licitacao;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Julgfornelic extends Model
{
    use HasFactory;

    protected $table = 'licitacao.julgfornelic';
    protected $primaryKey = 'l38_codigo';
    public $incrementing = true;
    protected $keyType = 'int';
    
    const CREATED_AT = 'l38_created_at';
    const UPDATED_AT = 'l38_updated_at';

    protected $fillable = [
        'l38_liclicita',
        'l38_orcamforne',
        'l38_julgfornelicstatus',
        'l38_motivo'
    ];

    public function liclicita()
    {
        return $this->belongsTo(LicLicita::class, 'l38_liclicita', 'l20_codigo');
    }

    public function julgfornelicstatus()
    {
        return $this->belongsTo(JulgforneLicstatus::class, 'l38_julgfornelicstatus', 'l37_codigo');
    }
    
    public function orcamforne()
    {
        return $this->belongsTo(Pcorcamforne::class, 'l38_orcamforne', 'pc21_orcamforne');
    }
}