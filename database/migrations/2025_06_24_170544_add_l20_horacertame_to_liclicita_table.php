<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddL20HoracertameToLiclicitaTable extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE licitacao.liclicita ADD COLUMN l20_horacertame VARCHAR(5);");
    }

    public function down()
    {
        DB::statement("ALTER TABLE licitacao.liclicita DROP COLUMN l20_horacertame;");
    }
}
