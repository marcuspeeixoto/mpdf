<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcordoResponsavel extends Model
{
    protected $table = 'acordos.acordoresponsavel';
    protected $primaryKey = 'ar101_codigo';
    protected $keyType = 'int';
    
    protected $fillable = [
        'ar101_codigo',
        'ar101_acordo',
        'ar101_responsavel',
        'ar101_tipo',
        'ar101_datainicial',
        'ar101_datafinal',
    ];
    
    public $incrementing = false;
    public $timestamps = false;

    public function acordo()
    {
        return $this->belongsTo(
            Acordo::class,
            'ar101_acordo',
            'ac16_sequencial'
        );
    }

    public function responsavel()
    {
        return $this->belongsTo(
            CGM::class,
            'ar101_responsavel',
            'z01_numcgm'
        );
    }
}
