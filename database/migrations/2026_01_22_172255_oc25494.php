<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

// class Oc25949 extends Migration
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('orgao102026', function (Blueprint $table) {
            $table->string('si14_fornecedorestrangeiro', 14)->default(null)->nullable();
            $table->string('si14_assessoriaestrangeiro', 120)->default(null)->nullable();
        });

        Schema::table('emp102026', function (Blueprint $table) {
            $table->integer('si106_tipoinstrumento')->default(null)->nullable();
            $table->integer('si106_emendamunicipalimpositiva')->default(null)->nullable();
            $table->string('si106_nrosequencialtermoaditivo', 3)->default(null)->nullable();
            $table->string('si106_especificacaoempenho', 2000)->default(null)->nullable();
        });

        Schema::table('emp122026', function (Blueprint $table) {
            $table->string('si108_credorestrangeiro', 120)->default(null)->nullable();
        });

        Schema::table('emp302026', function (Blueprint $table) {
            $table->boolean('si206_tipoinstrumento')->default(null)->nullable();
            $table->string('si206_nrosequencialtermoaditivo', 3)->default(null)->nullable();
        }); 

        Schema::table('rsp122026', function (Blueprint $table) {
            $table->string('si114_credorestrangeiro', 120)->default(null)->nullable();
        });

        Schema::table('rsp222026', function (Blueprint $table) {
            $table->string('si117_credorestrangeiro', 120)->default(null)->nullable();
        });

        Schema::table('ext302026', function (Blueprint $table) {
            $table->string('si126_credorestrangeiro', 120)->default(null)->nullable();
        });

        Schema::table('ops112026', function (Blueprint $table) {
            $table->string('si133_credorestrangeiro', 120)->default(null)->nullable();
        });

        Schema::table('ntf102026', function (Blueprint $table) {
            $table->string('si143_credorestrangeiro', 120)->default(null)->nullable();
        });

        Schema::table('ntf202026', function (Blueprint $table) {
            $table->string('si145_credorestrangeiro', 120)->default(null)->nullable();
        });

        Schema::table('dclrf102026', function (Blueprint $table) {
            $table->float('si157_vlvariacaodc')->default(null)->nullable();
        });

        Schema::table('dclrf302026', function (Blueprint $table) {
            $table->string('si192_linkpublicrreo', 200)->default(null)->nullable();
        });

        Schema::table('dclrf402026', function (Blueprint $table) {
            $table->string('si193_linkpublicrgf', 200)->default(null)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orgao102026', function (Blueprint $table) {
            $table->dropColumn(['si14_fornecedorestrangeiro', 'si14_assessoriaestrangeiro']);
        });

        Schema::table('emp102026', function (Blueprint $table) {
            $table->dropColumn([
                'si106_tipoinstrumento',
                'si106_emendamunicipalimpositiva',
                'si106_nrosequencialtermoaditivo',
                'si106_especificacaoempenho'
            ]);
        });

        Schema::table('emp122026', function (Blueprint $table) {
            $table->dropColumn('si108_credorestrangeiro');
        });

        Schema::table('emp302026', function (Blueprint $table) {
            $table->dropColumn(['si206_tipoinstrumento', 'si206_nrosequencialtermoaditivo']);
        });

        Schema::table('rsp122026', function (Blueprint $table) {
            $table->dropColumn('si114_credorestrangeiro');
        });

        Schema::table('rsp222026', function (Blueprint $table) {
            $table->dropColumn('si117_credorestrangeiro');
        });

        Schema::table('ext302026', function (Blueprint $table) {
            $table->dropColumn('si126_credorestrangeiro');
        });

        Schema::table('ops112026', function (Blueprint $table) {
            $table->dropColumn('si133_credorestrangeiro');
        });

        Schema::table('ntf102026', function (Blueprint $table) {
            $table->dropColumn('si143_credorestrangeiro');
        });

        Schema::table('ntf202026', function (Blueprint $table) {
            $table->dropColumn('si145_credorestrangeiro');
        });

        Schema::table('dclrf102026', function (Blueprint $table) {
            $table->dropColumn('si157_vlvariacaodc');
        });

        Schema::table('dclrf302026', function (Blueprint $table) {
            $table->dropColumn('si192_linkpublicrreo');
        });

        Schema::table('dclrf402026', function (Blueprint $table) {
            $table->dropColumn('si193_linkpublicrgf');
        });
    }
}
;