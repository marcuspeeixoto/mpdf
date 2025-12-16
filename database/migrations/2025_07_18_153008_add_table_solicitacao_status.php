<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTableSolicitacaoStatus extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compras.solicitacaostatus', function(Blueprint $table){
            $table->bigInteger('pc98_codigo')->primary()->default(0);
            $table->string('pc98_desc');
        });

        DB::statement('
            CREATE SEQUENCE IF NOT EXISTS solicitacaostatus_pc98_codigo_seq
                START WITH 1
                INCREMENT BY 1
                NO MINVALUE
                NO MAXVALUE
                CACHE 1;
        ');

        $data = [
            'Iniciada',
            'Aguardando Análise do(a) Gestor(a)',
            'Aguardando Análise de Viabilidade Orçamentária',
            'Aguardando Análise de Controle de Gastos',
            'Reprovada Pelo(a) Gestor(a)',
            'Reprovada Pela Viabilidade Orçamentária',
            'Reprovada Pelo Controle de Gastos',
            'Aprovada'
        ];

        foreach($data as $value){
            $codigo = DB::selectOne("SELECT nextval('solicitacaostatus_pc98_codigo_seq') as pc98_codigo")->pc98_codigo;

            DB::table('compras.solicitacaostatus')->insert([
                'pc98_codigo' => $codigo,
                'pc98_desc' => $value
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
        Schema::dropIfExists('compras.solicitacaostatus');
        DB::statement('DROP SEQUENCE IF EXISTS solicitacaostatus_pc98_codigo_seq');
    }
}
