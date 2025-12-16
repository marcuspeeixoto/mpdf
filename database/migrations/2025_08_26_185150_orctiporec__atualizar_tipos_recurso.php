<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class OrctiporecAtualizarTiposRecurso extends Migration
{

   /**
     * Lista de códigos específicos para tipo 1
     */
    private $codigosTipo1 = [
        15000000, 15000001, 15000002, 15010000, 15020000, 15020001, 15020002,
        25000000, 25000001, 25000002, 25010000, 25020000, 25020001, 25020002
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Atualizar para tipo 1 - códigos específicos
        DB::table('orcamento.orctiporec')
            ->whereIn('o15_codigo', $this->codigosTipo1)
            ->whereNull('o15_datalimite')
            ->update(['o15_tipo' => 1]);

        // Atualizar para tipo 2 - todos os outros códigos
        DB::table('orcamento.orctiporec')
            ->whereNotIn('o15_codigo', $this->codigosTipo1)
            ->whereNull('o15_datalimite')
            ->update(['o15_tipo' => 2]);
    }

 
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
