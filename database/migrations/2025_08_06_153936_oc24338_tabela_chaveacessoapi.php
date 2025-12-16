<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class Oc24338TabelaChaveacessoapi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('licitacao.chavesacessoapi', function (Blueprint $table) {
            $table->bigInteger('ca01_codigo')->primary();
            $table->integer('ca01_instit');
            $table->string('ca01_plataforma', 255)->nullable();
            $table->string('ca01_apikey', 255)->nullable();
            $table->string('ca01_apisecret', 255)->nullable();
            $table->string('ca01_unitid', 255)->nullable();
            $table->date('ca01_datacadastro')->default(DB::raw('CURRENT_DATE'));

            $table->foreign('ca01_instit')->references('l12_instit')->on('licitacao.licitaparam');
        });

        DB::statement('
                CREATE SEQUENCE IF NOT EXISTS chavesacessoapi_ca01_codigo_seq
                    START WITH 1
                    INCREMENT BY 1
                    NO MINVALUE
                    NO MAXVALUE
                    CACHE 1;
            ');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('licitacao.chavesacessoapi');
    }
}
