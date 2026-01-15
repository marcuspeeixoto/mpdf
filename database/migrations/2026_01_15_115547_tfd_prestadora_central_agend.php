<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TfdPrestadoraCentralAgend extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tfd.tfd_agendamentoprestadora', function (Blueprint $table) {
            $table->string('tf16_c_nomeprestadora')->nullable()->after('tf10_d_validadefim');
            $table->integer('tf16_i_prestcentralagend')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tfd.tfd_agendamentoprestadora', function (Blueprint $table) {
            $table->dropColumn('tf16_c_nomeprestadora');
            $table->integer('tf16_i_prestcentralagend')->nullable(false)->change();
        });
    }
}
