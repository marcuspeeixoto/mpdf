<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateConvdocumentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('
        CREATE SEQUENCE convdocumentos_c209_sequencial_seq
            INCREMENT BY 1
            MINVALUE 1
            MAXVALUE 9223372036854775807
            START 1
        ');

        Schema::create('convdocumentos', function (Blueprint $table) {
            $table->integer('c209_sequencial')->default(DB::raw("nextval('convdocumentos_c209_sequencial_seq')"))->primary();
            $table->integer('c209_convenio')->default(0);
            $table->string('c209_descricao', 100);
            $table->string('c209_nomearquivo', 100)->nullable();
            $table->binary('c209_arquivo')->nullable();
            
            $table->foreign('c209_convenio')
                ->references('c206_sequencial')
                ->on('convconvenios');
        });

        // Adicionando indice
        Schema::table('convdocumentos', function (Blueprint $table) {
            $table->index('c209_convenio', 'convdocumentos_convenio_in');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('convdocumentos');
        DB::statement('DROP SEQUENCE IF EXISTS convdocumentos_c209_sequencial_seq');
    }
}
