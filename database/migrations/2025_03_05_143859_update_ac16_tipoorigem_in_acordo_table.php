<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


class UpdateAc16TipoorigemInAcordoTable extends Migration
{
    public function up()
    {
        DB::statement("UPDATE acordo
            SET ac16_tipoorigem = 1
            FROM liclicita
            WHERE acordo.ac16_licitacao = liclicita.l20_codigo
            AND liclicita.l20_dispensaporvalor = 't'
            AND (acordo.ac16_anousu = 2025 OR acordo.ac16_datareferencia > '2024-12-31')");
    }

    public function down()
    {
        DB::statement("UPDATE acordo
            SET ac16_tipoorigem = NULL
            FROM liclicita
            WHERE acordo.ac16_licitacao = liclicita.l20_codigo
            AND liclicita.l20_dispensaporvalor = 't'
            AND (acordo.ac16_anousu = 2025 OR acordo.ac16_datareferencia > '2024-12-31')");
    }
}
