<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdmintransparenciaDbUsuariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('configuracoes.db_usuarios', function (Blueprint $table) {
            $table->integer('admintransparencia')
                  ->default(0) 
                  ->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('configuracoes.db_usuarios', function (Blueprint $table) {
            $table->dropColumn('admintransparencia');
        });
    }
}
