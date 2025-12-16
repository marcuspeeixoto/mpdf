<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldInstitLicataReg extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('licatareg', function (Blueprint $table) {
            $table->bigInteger('l221_instit')->nullable();

            $table->foreign('l221_instit')
                  ->references('codigo')
                  ->on('db_config');
        });

        DB::statement("
          UPDATE
            licatareg AS lreg
          SET
            l221_instit = llic.l20_instit
          FROM
            liclicita AS llic
          WHERE
            lreg.l221_instit IS NULL
            AND lreg.l221_licitacao = llic.l20_codigo
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('licatareg', function (Blueprint $table) {
            $table->dropColumn('l221_instit');
        });
    }
}
