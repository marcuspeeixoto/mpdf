<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTableTramitePerfil extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compras.tramiteperfil', function (Blueprint $table) {
            $table->bigInteger('l102_codigo')->primary()->default(0);
            $table->bigInteger('l102_codtramitetipoperfil')->nullable();
            $table->text('l102_desc')->nullable();
            $table->integer('l102_instit')->nullable();

            $table->foreign('l102_codtramitetipoperfil')
                  ->references('pc101_codigo')
                  ->on('compras.tramitetipoperfil')
                  ->onDelete('cascade');

            $table->foreign('l102_instit')
                  ->references('codigo')
                  ->on('configuracoes.db_config')
                  ->onDelete('cascade');
        });

        DB::statement('
            CREATE SEQUENCE IF NOT EXISTS tramiteperfil_l102_codigo_seq
                START WITH 1
                INCREMENT BY 1
                NO MINVALUE
                NO MAXVALUE
                CACHE 1;
        ');

        $data = [
            ['descricao' => 'Permissão de Gestor',                         'perfil' => 'Gestor'],
            ['descricao' => 'Permissão de Comissão de Viabilidade na LOA', 'perfil' => 'Comissão de Análise de Viabilidade de Orçamentária'],
            ['descricao' => 'Permissão de Comissão de Controle de Gastos', 'perfil' => 'Comissão de Controle de Gastos']
        ];

        $intits = DB::select("SELECT codigo FROM configuracoes.db_config");

        foreach($intits as $instit){
            foreach ($data as $value) {
                $codigo = DB::selectOne("SELECT nextval('tramiteperfil_l102_codigo_seq') as pc101_codigo")->pc101_codigo;
                $perfil = DB::selectOne("SELECT pc101_codigo as pc101_codigo FROM compras.tramitetipoperfil WHERE pc101_desc = '{$value['perfil']}'")->pc101_codigo;

                DB::table('compras.tramiteperfil')->insert([
                    'l102_codigo' => $codigo,
                    'l102_codtramitetipoperfil' => $perfil,
                    'l102_desc' => $value['descricao'],
                    'l102_instit' => $instit->codigo
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('compras.tramiteperfil');
        DB::statement('DROP SEQUENCE IF EXISTS tramiteperfil_l102_codigo_seq');
    }
}
