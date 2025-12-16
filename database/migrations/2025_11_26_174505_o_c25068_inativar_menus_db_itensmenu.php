<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class OC25068InativarMenusDbItensmenu extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('db_itensmenu')
        ->whereIn('funcao', [
            'emp2_emiteordem001.php',
            'con2_anexoIIIfundeb001.php',
            'con2_anexoIeduc001.php',
            'con2_anexoIIeduc001.php',
            'con2_anexo2despesaensino001.php',
            'con2_anexo8fundeb001.php'
        ])
        ->update([
            'itemativo'   => 0,
            'libcliente'  => false
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('db_itensmenu')
            ->whereIn('funcao', [
                'emp2_emiteordem001.php',
                'con2_anexoIIIfundeb001.php',
                'con2_anexoIeduc001.php',
                'con2_anexoIIeduc001.php',
                'con2_anexo2despesaensino001.php',
                'con2_anexo8fundeb001.php'
            ])
            ->update([
                'itemativo'   => 1,
                'libcliente'  => true
            ]);
    }
}
