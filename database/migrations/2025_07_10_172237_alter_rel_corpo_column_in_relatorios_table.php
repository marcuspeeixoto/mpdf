<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterRelCorpoColumnInRelatoriosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('public.relatorios', function (Blueprint $table) {
            $table->string('rel_corpo', 20000)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('public.relatorios', function (Blueprint $table) {
            $table->string('rel_corpo', 8000)->change();
        });
    }
}
