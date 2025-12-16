<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJulgfornelichistTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('licitacao.julgfornelichist', function (Blueprint $table) {
            $table->id('l39_codigo');
            $table->integer('l39_julgfornelic');
            $table->integer('l39_julgfornelicstatus');
            $table->text('l39_motivo');
            $table->timestamp('l39_created_at')->useCurrent();
            $table->timestamp('l39_updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('l39_julgfornelic')->references('l38_codigo')->on('licitacao.julgfornelic');
            $table->foreign('l39_julgfornelicstatus')->references('l37_codigo')->on('licitacao.julgfornelicstatus');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('licitacao.julgfornelichist');
    }
}
