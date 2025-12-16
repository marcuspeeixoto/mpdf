<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddL20DatacertameToLiclicitaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('licitacao.liclicita', function (Blueprint $table) {
            $table->date('l20_datacertame')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('licitacao.liclicita', function (Blueprint $table) {
            $table->dropColumn('l20_datacertame');
        });
    }
}
