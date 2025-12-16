<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateSicomcodcontrolesequence extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
            CREATE SEQUENCE sicomcodcontrole
            START 1
            INCREMENT 1
            NO MINVALUE
            NO MAXVALUE
            CACHE 1;
        ");

        DB::statement("
            ALTER TABLE public.historicomaterial
            ADD COLUMN db150_codcontrole int NULL;
        ");

        DB::statement("
            ALTER TABLE sicom.historicocgmenviosicom
            ADD COLUMN z18_codcontrole int NULL;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP SEQUENCE IF EXISTS sicomcodcontrole CASCADE;");

        DB::statement("
            ALTER TABLE public.historicomaterial
            DROP COLUMN IF EXISTS db150_codcontrole;
        ");

        DB::statement("
            ALTER TABLE sicom.historicocgmenviosicom
            DROP COLUMN IF EXISTS z18_codcontrole;
        ");
    }
}
