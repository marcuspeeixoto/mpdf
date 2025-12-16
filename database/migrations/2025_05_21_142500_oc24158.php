<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class Oc24158 extends Migration
{

    private $campos = ['c233_valorliquidado', 'c233_valorpago'];
    public function up()
    {
        DB::table('db_syscampo')
        ->where('nomecam', 'c233_fonte')
        ->update([
            'nulo' => false,
            'tamanho' => 8
        ]);

        DB::table('db_syscampo')
        ->whereIn('nomecam', $this->campos)
        ->update([
            'nulo' => false
        ]);
    }

    public function down()
    {
        DB::table('db_syscampo')
        ->where('nomecam', 'c233_fonte')
        ->update([
            'nulo' => true,
            'tamanho' => 3
        ]);

        DB::table('db_syscampo')
        ->whereIn('nomecam', $this->campos)
        ->update([
            'nulo' => true
        ]);
    }
}
