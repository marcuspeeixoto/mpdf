<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTableTramiteCgm extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compras.tramitecgm', function (Blueprint $table) {
            $table->bigInteger('l103_codigo')->primary()->default(0);
            $table->bigInteger('l103_numcgm')->nullable();
            $table->bigInteger('l103_codtramiteperfil')->nullable();

            $table->foreign('l103_numcgm')
                  ->references('z01_numcgm')
                  ->on('protocolo.cgm')
                  ->onDelete('cascade');

            $table->foreign('l103_codtramiteperfil')
                  ->references('l102_codigo')
                  ->on('compras.tramiteperfil')
                  ->onDelete('cascade');
        });

        DB::statement('
            CREATE SEQUENCE IF NOT EXISTS tramitecgm_l103_codigo_seq
                START WITH 1
                INCREMENT BY 1
                NO MINVALUE
                NO MAXVALUE
                CACHE 1;
        ');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('compras.tramitecgm');
        DB::statement('DROP SEQUENCE IF EXISTS tramiteperfil_l103_codigo_seq');
    }
}
