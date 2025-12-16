<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OC23859 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('balancete292025', function (Blueprint $table) {
            $table->string('si241_nrocontratodivida', 30)->nullable();
            $table->date('si241_dtassinatura')->nullable();
            $table->string('si241_nroleiautorizacao', 6)->nullable();
            $table->date('si241_dtleiautorizacao')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('balancete292025', function (Blueprint $table) {
            $table->dropColumn([
                'si241_nrocontratodivida',
                'si241_dtassinatura',
                'si241_nroleiautorizacao',
                'si241_dtleiautorizacao'
            ]);
        });
    }
}
