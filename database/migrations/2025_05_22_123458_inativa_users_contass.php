<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InativaUsersContass extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $sql = "
            update db_usuarios set usuarioativo=0 where login in ('helio.contass','ywsq.contass');
        ";
        DB::unprepared($sql);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $sql = "
            update db_usuarios set usuarioativo=1 where login in ('helio.contass','ywsq.contass');
        ";
        DB::unprepared($sql);
    }
}
