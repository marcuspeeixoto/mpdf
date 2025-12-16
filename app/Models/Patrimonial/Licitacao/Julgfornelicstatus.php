<?php

namespace App\Models\Patrimonial\Licitacao;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Julgfornelicstatus extends Model
{
    use HasFactory;

    protected $table = 'licitacao.julgfornelicstatus';
    protected $primaryKey = 'l37_codigo';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'l37_label',
        'l37_desc',
    ];

    public function julgfornelic()
    {
        return $this->hasMany(Julgfornelic::class, 'l36_julgfornelicstatus', 'l37_codigo');
    }
}