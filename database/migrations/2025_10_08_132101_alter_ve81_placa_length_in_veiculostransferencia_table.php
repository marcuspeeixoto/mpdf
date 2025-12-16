<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterVe81PlacaLengthInVeiculostransferenciaTable extends Migration
{
    public function up()
    {
        Schema::table('veiculostransferencia', function (Blueprint $table) {
            // altera o campo ve81_placa para ter 8 caracteres
            $table->string('ve81_placa', 8)->change();
        });
    }

    public function down()
    {
        Schema::table('veiculostransferencia', function (Blueprint $table) {
            // volta para o tamanho anterior (ajuste o número conforme estava antes)
            $table->string('ve81_placa', 7)->change();
        });
    }
}
