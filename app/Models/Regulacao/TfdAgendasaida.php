<?php


namespace App\Models\Regulacao;

use Illuminate\Database\Eloquent\Model;

class TfdAgendasaida extends Model
{
    protected $table = 'tfd.tfd_agendasaida';
    protected $primaryKey = 'tf17_i_codigo';
    public $timestamps = false;

    protected $fillable = [
        'tf17_i_pedidotfd',
        'tf17_d_datasaida',
        'tf17_c_horasaida',
        'tf17_c_localsaida',
        'tf17_i_login',
        'tf17_d_datasistema',
        'tf17_c_horasistema',
    ];

    /**
     *  Pedido TFD (tfd_pedidotfd)
     */
    public function pedido()
    {
        return $this->belongsTo(TfdPedidotfd::class, 'tf17_i_pedidotfd', 'tf01_i_codigo');
    }

    /**
     * Usuário do sistema (db_usuarios.id_usuario)
     */
    public function usuario()
    {
        return $this->belongsTo(\App\Models\DbUsuarios::class, 'tf17_i_login', 'id_usuario');
    }
}
