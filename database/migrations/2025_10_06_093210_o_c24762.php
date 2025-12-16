<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class OC24762 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("UPDATE historicomaterial SET db150_unidademedida = NULL;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
