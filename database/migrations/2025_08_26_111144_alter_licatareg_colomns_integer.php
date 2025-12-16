<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterLicataregColomnsInteger extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE public.licatareg ALTER COLUMN l221_numata TYPE integer USING l221_numata::integer");

        DB::statement("ALTER TABLE public.licatareg ALTER COLUMN l221_exercicio TYPE integer USING l221_exercicio::integer");

        DB::statement("ALTER TABLE licataregitem ADD COLUMN l222_liclicitem int8;");

        DB::statement("ALTER TABLE licataregitem ADD CONSTRAINT licataregitem_liclicitem_fk FOREIGN KEY (l222_liclicitem) REFERENCES liclicitem (l21_codigo);");
    }

}
