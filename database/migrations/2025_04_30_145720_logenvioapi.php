<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class Logenvioapi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('logenvioapi')) {
            Schema::create('logenvioapi', function (Blueprint $table) {
                $table->bigInteger('l211_codigo')->primary();

                $table->integer('l211_licitacao')->default(0);
                $table->integer('l211_id_usuario')->default(0);
                $table->bigInteger('l211_instit')->nullable();
                $table->dateTime('l211_datahora')->nullable();
                $table->string('l211_plataforma', 10)->default('1');
                $table->string('l211_status', 10)->nullable();
                $table->text('l211_message')->nullable();

                $table->foreign('l211_licitacao')
                    ->references('l20_codigo')
                    ->on('licitacao.liclicita')
                    ->onDelete('cascade');

                $table->foreign('l211_id_usuario')
                    ->references('id_usuario')
                    ->on('configuracoes.db_usuarios')
                    ->onDelete('cascade');
            });

            DB::statement('
                CREATE SEQUENCE IF NOT EXISTS logenvioapi_l211_codigo_seq
                    START WITH 1
                    INCREMENT BY 1
                    NO MINVALUE
                    NO MAXVALUE
                    CACHE 1;
            ');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('logenvioapi')) {
            Schema::drop('logenvioapi');
            DB::statement('DROP SEQUENCE IF EXISTS logenvioapi_l211_codigo_seq');
        }
    }
}
