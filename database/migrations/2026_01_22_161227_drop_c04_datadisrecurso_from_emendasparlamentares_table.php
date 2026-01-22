<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropC04DatadisrecursoFromEmendasparlamentaresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('public.emendasparlamentares', function (Blueprint $table) {
            if (Schema::hasColumn('emendasparlamentares', 'c04_datadisrecurso')) {
                $table->dropColumn('c04_datadisrecurso');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('public.emendasparlamentares', function (Blueprint $table) {
            $table->date('c04_datadisrecurso')->nullable();
        });
    }
}
