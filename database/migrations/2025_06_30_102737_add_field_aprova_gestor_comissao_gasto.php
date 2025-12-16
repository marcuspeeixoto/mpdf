<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldAprovaGestorComissaoGasto extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pcparam', function (Blueprint $table) {
            $table->boolean('pc30_aprovagestorcomissaogasto')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pcparam', function (Blueprint $table) {
            $table->dropColumn('pc30_aprovagestorcomissaogasto');
        });
    }
}
