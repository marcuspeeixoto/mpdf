<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSi01PrazodeentregaPrecoreferencia extends Migration
{

    public function up()
    {

        DB::statement("ALTER TABLE precoreferencia add column si01_prazodeentrega int4");
        DB::statement("ALTER TABLE acordo add column ac16_prazoentrega int4");

    }

    public function down()
    {
        DB::statement("ALTER TABLE precoreferencia DROP COLUMN si01_prazodeentrega");
        DB::statement("ALTER TABLE acordo DROP COLUMN ac16_prazoentrega");
    }
}
