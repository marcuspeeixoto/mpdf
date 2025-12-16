<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolicitacaocompraslog extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compras.solicitacaocompraslog', function (Blueprint $table) {
            $table->bigInteger('pc99_codigo')->primary()->default(0);
            $table->bigInteger('pc99_usuario')->nullable();
            $table->dateTime('pc99_datahora')->nullable();
            $table->bigInteger('pc99_solicita')->nullable();
            $table->bigInteger('pc99_solicitacaostatus_anterior')->nullable();
            $table->bigInteger('pc99_solicitacaostatus_atual')->nullable();
            $table->bigInteger('pc99_instit')->nullable();
            $table->bigInteger('pc99_depto')->nullable();

            $table->foreign('pc99_usuario')
                ->references('id_usuario')
                ->on('db_usuarios')
                ->onDelete('cascade');

            $table->foreign('pc99_solicita')
                ->references('pc10_numero')
                ->on('solicita')
                ->onDelete('cascade');

            $table->foreign('pc99_solicitacaostatus_anterior')
                ->references('pc98_codigo')
                ->on('solicitacaostatus')
                ->onDelete('cascade');

            $table->foreign('pc99_solicitacaostatus_atual')
                ->references('pc98_codigo')
                ->on('solicitacaostatus')
                ->onDelete('cascade');

            $table->foreign('pc99_instit')
                ->references('codigo')
                ->on('configuracoes.db_config')
                ->onDelete('cascade');

            $table->foreign('pc99_depto')
                ->references('coddepto')
                ->on('configuracoes.db_depart')
                ->onDelete('cascade');
        });

        DB::statement('
            CREATE SEQUENCE IF NOT EXISTS solicitacaocompraslog_pc99_codigo_seq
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
        Schema::dropIfExists('solicitacaocompraslog');
        DB::statement('DROP SEQUENCE IF EXISTS solicitacaocompraslog_pc99_codigo_seq');
    }
}
