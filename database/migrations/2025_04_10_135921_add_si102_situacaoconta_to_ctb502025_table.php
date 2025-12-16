<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSi102SituacaocontaToCtb502025Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('ctb502025');
        Schema::create('ctb502025', function (Blueprint $table) {
            $table->bigInteger('si102_sequencial')->default(0);
            $table->bigInteger('si102_tiporegistro')->default(0);
            $table->string('si102_codorgao', 2);
            $table->bigInteger('si102_codctb')->default(0);
            $table->string('si102_situacaoconta', 1);
            $table->date('si102_datasituacao')->nullable();
            $table->bigInteger('si102_mes')->default(0);
            $table->bigInteger('si102_instit')->nullable();
            $table->primary('si102_sequencial');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}
