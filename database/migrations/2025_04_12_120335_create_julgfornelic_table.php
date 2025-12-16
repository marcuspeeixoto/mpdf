<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJulgfornelicTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('licitacao.julgfornelic', function (Blueprint $table) {
            $table->id('l38_codigo');
            $table->integer('l38_liclicita');
            $table->integer('l38_orcamforne');
            $table->integer('l38_julgfornelicstatus');
            $table->timestamp('l38_created_at')->useCurrent();
            $table->timestamp('l38_updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('l38_liclicita')->references('l20_codigo')->on('licitacao.liclicita');
            $table->foreign('l38_orcamforne')->references('pc21_orcamforne')->on('compras.pcorcamforne');
            $table->foreign('l38_julgfornelicstatus')->references('l37_codigo')->on('licitacao.julgfornelicstatus');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('licitacao.julgfornelic');
    }
}
