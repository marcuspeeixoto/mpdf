<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLicRespAndLicLicitaResp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('licitacao.licresp', function (Blueprint $table) {
            $table->bigInteger('l228_codigo')->primary()->default(0);
            $table->bigInteger('l228_numcgm')->nullable();
            $table->integer('l228_tipo')->nullable();
            $table->dateTime('l228_datainicio')->nullable();
            $table->dateTime('l228_datafim')->nullable();
            $table->integer('l228_instit')->nullable();

            $table->foreign('l228_numcgm')
                  ->references('z01_numcgm')
                  ->on('protocolo.cgm')
                  ->onDelete('cascade');

            $table->foreign('l228_instit')
                  ->references('codigo')
                  ->on('configuracoes.db_config')
                  ->onDelete('cascade');
        });

        DB::statement('
            CREATE SEQUENCE IF NOT EXISTS licresp_l228_codigo_seq
                START WITH 1
                INCREMENT BY 1
                NO MINVALUE
                NO MAXVALUE
                CACHE 1;
        ');

        Schema::create('licitacao.liclicitaresp', function (Blueprint $table) {
            $table->bigInteger('l229_codigo')->primary()->default(0);
            $table->bigInteger('l229_numcgm')->nullable();
            $table->bigInteger('l229_liclicita')->nullable();

            $table->foreign('l229_numcgm')
                  ->references('z01_numcgm')
                  ->on('protocolo.cgm')
                  ->onDelete('cascade');

            $table->foreign('l229_liclicita')
                  ->references('l20_codigo')
                  ->on('licitacao.liclicita')
                  ->onDelete('cascade');
        });

        DB::statement('
            CREATE SEQUENCE IF NOT EXISTS liclicitaresp_l229_codigo_seq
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
        Schema::dropIfExists('licitacao.licresp');
        DB::statement('DROP SEQUENCE IF EXISTS licresp_l228_codigo_seq');

        Schema::dropIfExists('licitacao.liclicitaresp');
        DB::statement('DROP SEQUENCE IF EXISTS liclicitaresp_l229_codigo_seq');
    }
}
