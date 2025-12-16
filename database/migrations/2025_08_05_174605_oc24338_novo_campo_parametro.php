<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class Oc24338NovoCampoParametro extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('licitacao.licitaparam', function (Blueprint $table) {
            $table->integer('l12_plataformaeletronica')
                ->default(0)
                ->nullable();
        });

        // Atualiza os dados existentes conforme a logica desejada
        DB::table('licitacao.licitaparam')->update([
            'l12_plataformaeletronica' => DB::raw("CASE WHEN l12_acessoapipcp = 'True' AND l12_keyapipcp <> '' THEN 1 ELSE 0 END")
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('licitacao.licitaparam', function (Blueprint $table) {
            $table->dropColumn('l12_plataformaeletronica');
        });
    }
}
