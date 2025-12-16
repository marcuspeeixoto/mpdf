<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class Oc23854 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bfdcasp102024', function (Blueprint $table) {
            $table->float('si206_vlrecnaovinc')->default(0)->nullable(false);
            $table->float('si206_vldemaisvincdectrans')->default(0)->nullable(false);
            $table->float('si206_vldemaisvinclegais')->default(0)->nullable(false);
            $table->float('si206_vloutrasvinc')->default(0)->nullable(false);
            $table->float('si206_vlrecvincrppsfundcap')->default(0)->nullable(false);
            $table->float('si206_vlrecvincrppsfundrepart')->default(0)->nullable(false);
            $table->float('si206_vlrecvincrppstaxadm')->default(0)->nullable(false);
            $table->float('si206_vlresginvestaplfinanc')->default(0)->nullable(false);
            $table->float('si206_vldesbloqvalcaixa')->default(0)->nullable(false);
            $table->float('si206_vlcaixaequicaixaexcrpps')->default(0)->nullable(false);
            $table->float('si206_vlcaixaequicaixarpps')->default(0)->nullable(false);
        });

        Schema::table('bfdcasp102025', function (Blueprint $table) {
            $table->float('si206_vlrecnaovinc')->default(0)->nullable(false);
            $table->float('si206_vldemaisvincdectrans')->default(0)->nullable(false);
            $table->float('si206_vldemaisvinclegais')->default(0)->nullable(false);
            $table->float('si206_vloutrasvinc')->default(0)->nullable(false);
            $table->float('si206_vlrecvincrppsfundcap')->default(0)->nullable(false);
            $table->float('si206_vlrecvincrppsfundrepart')->default(0)->nullable(false);
            $table->float('si206_vlrecvincrppstaxadm')->default(0)->nullable(false);
            $table->float('si206_vlresginvestaplfinanc')->default(0)->nullable(false);
            $table->float('si206_vldesbloqvalcaixa')->default(0)->nullable(false);
            $table->float('si206_vlcaixaequicaixaexcrpps')->default(0)->nullable(false);
            $table->float('si206_vlcaixaequicaixarpps')->default(0)->nullable(false);
        });

        Schema::table('bfdcasp202024', function (Blueprint $table) {
            $table->float('si207_vlrecnaovinc')->default(0)->nullable(false);
            $table->float('si207_vldemaisvincdectrans')->default(0)->nullable(false);
            $table->float('si207_vldemaisvinclegais')->default(0)->nullable(false);
            $table->float('si207_vloutrasvinc')->default(0)->nullable(false);
            $table->float('si207_vlrecvincrppsfundcap')->default(0)->nullable(false);
            $table->float('si207_vlrecvincrppsfundrepart')->default(0)->nullable(false);
            $table->float('si207_vlrecvincrppstaxadm')->default(0)->nullable(false);
            $table->float('si207_vlresginvestaplfinanc')->default(0)->nullable(false);
            $table->float('si207_vldesbloqvalcaixa')->default(0)->nullable(false);
            $table->float('si207_vlcaixaequicaixaexcrpps')->default(0)->nullable(false);
            $table->float('si207_vlcaixaequicaixarpps')->default(0)->nullable(false);
        });

        Schema::table('bfdcasp202025', function (Blueprint $table) {
            $table->float('si207_vlrecnaovinc')->default(0)->nullable(false);
            $table->float('si207_vldemaisvincdectrans')->default(0)->nullable(false);
            $table->float('si207_vldemaisvinclegais')->default(0)->nullable(false);
            $table->float('si207_vloutrasvinc')->default(0)->nullable(false);
            $table->float('si207_vlrecvincrppsfundcap')->default(0)->nullable(false);
            $table->float('si207_vlrecvincrppsfundrepart')->default(0)->nullable(false);
            $table->float('si207_vlrecvincrppstaxadm')->default(0)->nullable(false);
            $table->float('si207_vlresginvestaplfinanc')->default(0)->nullable(false);
            $table->float('si207_vldesbloqvalcaixa')->default(0)->nullable(false);
            $table->float('si207_vlcaixaequicaixaexcrpps')->default(0)->nullable(false);
            $table->float('si207_vlcaixaequicaixarpps')->default(0)->nullable(false);
        });

        DB::table('orcparamseq')
        ->where('o69_codseq', 55)
        ->update(['o69_descr' => 'Pagamentos Extraorcamentarios (X)']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bfdcasp102024', function (Blueprint $table) {
            $table->dropColumn('si206_vlrecnaovinc');
            $table->dropColumn('si206_vldemaisvincdectrans');
            $table->dropColumn('si206_vldemaisvinclegais');
            $table->dropColumn('si206_vloutrasvinc');
            $table->dropColumn('si206_vlrecvincrppsfundcap');
            $table->dropColumn('si206_vlrecvincrppsfundrepart');
            $table->dropColumn('si206_vlrecvincrppstaxadm');
            $table->dropColumn('si206_vlresginvestaplfinanc');
            $table->dropColumn('si206_vldesbloqvalcaixa');
            $table->dropColumn('si206_vlcaixaequicaixaexcrpps');
            $table->dropColumn('si206_vlcaixaequicaixarpps');
        });

        Schema::table('bfdcasp102025', function (Blueprint $table) {
            $table->dropColumn('si206_vlrecnaovinc');
            $table->dropColumn('si206_vldemaisvincdectrans');
            $table->dropColumn('si206_vldemaisvinclegais');
            $table->dropColumn('si206_vloutrasvinc');
            $table->dropColumn('si206_vlrecvincrppsfundcap');
            $table->dropColumn('si206_vlrecvincrppsfundrepart');
            $table->dropColumn('si206_vlrecvincrppstaxadm');
            $table->dropColumn('si206_vlresginvestaplfinanc');
            $table->dropColumn('si206_vldesbloqvalcaixa');
            $table->dropColumn('si206_vlcaixaequicaixaexcrpps');
            $table->dropColumn('si206_vlcaixaequicaixarpps');
        });

        Schema::table('bfdcasp202024', function (Blueprint $table) {
            $table->dropColumn('si207_vlrecnaovinc');
            $table->dropColumn('si207_vldemaisvincdectrans');
            $table->dropColumn('si207_vldemaisvinclegais');
            $table->dropColumn('si207_vloutrasvinc');
            $table->dropColumn('si207_vlrecvincrppsfundcap');
            $table->dropColumn('si207_vlrecvincrppsfundrepart');
            $table->dropColumn('si207_vlrecvincrppstaxadm');
            $table->dropColumn('si207_vlresginvestaplfinanc');
            $table->dropColumn('si207_vldesbloqvalcaixa');
            $table->dropColumn('si207_vlcaixaequicaixaexcrpps');
            $table->dropColumn('si207_vlcaixaequicaixarpps');
        });

        Schema::table('bfdcasp202025', function (Blueprint $table) {
            $table->dropColumn('si207_vlrecnaovinc');
            $table->dropColumn('si207_vldemaisvincdectrans');
            $table->dropColumn('si207_vldemaisvinclegais');
            $table->dropColumn('si207_vloutrasvinc');
            $table->dropColumn('si207_vlrecvincrppsfundcap');
            $table->dropColumn('si207_vlrecvincrppsfundrepart');
            $table->dropColumn('si207_vlrecvincrppstaxadm');
            $table->dropColumn('si207_vlresginvestaplfinanc');
            $table->dropColumn('si207_vldesbloqvalcaixa');
            $table->dropColumn('si207_vlcaixaequicaixaexcrpps');
            $table->dropColumn('si207_vlcaixaequicaixarpps');
        });

        DB::table('orcparamseq')
        ->where('o69_codseq', 55)
        ->update(['o69_descr' => 'Recebimentos Extraorcamentarios (X)']);
    }
}
