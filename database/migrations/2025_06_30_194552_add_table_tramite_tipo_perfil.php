<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTableTramiteTipoPerfil extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compras.tramitetipoperfil', function (Blueprint $table) {
            $table->bigInteger('pc101_codigo')->primary()->default(0);
            $table->string('pc101_desc');
        });

        DB::statement('
            CREATE SEQUENCE IF NOT EXISTS tramitetipoperfil_pc101_codigo_seq
                START WITH 1
                INCREMENT BY 1
                NO MINVALUE
                NO MAXVALUE
                CACHE 1;
        ');

        $data = [
            'Gestor',
            'Comissão de Análise de Viabilidade Orçamentária',
            'Comissão de Controle de Gastos'
        ];

        foreach ($data as $value) {
            $codigo = DB::selectOne("SELECT nextval('tramitetipoperfil_pc101_codigo_seq') as pc101_codigo")->pc101_codigo;

            DB::table('compras.tramitetipoperfil')->insert([
                'pc101_codigo' => $codigo,
                'pc101_desc' => $value,
            ]);
        }

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('compras.tramitetipoperfil');
        DB::statement('DROP SEQUENCE IF EXISTS tramitetipoperfil_pc101_codigo_seq');
    }
}
