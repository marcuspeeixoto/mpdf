<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Oc25067 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('consideracoes', function (Blueprint $table) {
            $table->integer('si171_instit')->nullable()->after('si171_anousu');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('consideracoes', function (Blueprint $table) {
            $table->dropColumn('si171_instit');
        });
    }
}
