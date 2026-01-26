<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Oc25222AddC221LinkpublicacaorgfToPublicacaoeperiodicidadergfTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::table('publicacaoeperiodicidadergf', function (Blueprint $table) {
            $table->string('c221_linkpublicacaorgf', 200)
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
       Schema::table('publicacaoeperiodicidadergf', function (Blueprint $table) {
            $table->dropColumn('c221_linkpublicacaorgf');
        });
    }
}
