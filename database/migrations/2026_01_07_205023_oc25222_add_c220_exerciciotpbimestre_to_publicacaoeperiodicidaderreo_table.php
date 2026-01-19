<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Oc25222AddC220ExerciciotpbimestreToPublicacaoeperiodicidaderreoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('publicacaoeperiodicidaderreo', function (Blueprint $table) {
            $table->string('c220_linkpublicacaorreo', 200)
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
         Schema::table('publicacaoeperiodicidaderreo', function (Blueprint $table) {
            $table->dropColumn('c220_linkpublicacaorreo');
        });
    }
}
