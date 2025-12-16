<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Oc24946 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('afasta', function (Blueprint $table) {
            $table->string('r45_medico', 50)->nullable()->after('r45_mesmadoenca');
            $table->integer('r45_crm')->nullable()->after('r45_medico');
            $table->string('r45_cid', 3)->nullable()->after('r45_crm');
        });

        /* cria campo médico*/
        DB::table('db_syscampo')->insert([
            'codcam' => DB::raw("nextval('db_syscampo_codcam_seq')"),
            'nomecam'      => 'r45_medico',
            'conteudo'     => 'text',
            'descricao'    => 'Medico Responsavel',
            'valorinicial' => 0,
            'rotulo'       => utf8_encode('Médico Responsável'),
            'tamanho'      => 50,
            'nulo'         => 't',
            'maiusculo'    => 't',
            'autocompl'    => 'f',
            'aceitatipo'   => 0,
            'tipoobj'      => '',
            'rotulorel'    => utf8_encode('Médico'),
        ]);

        DB::table('db_syscampo')->insert([
            'codcam' => DB::raw("nextval('db_syscampo_codcam_seq')"),
            'nomecam'      => 'r45_crm',
            'conteudo'     => 'int4',
            'descricao'    => 'CRM do Medico Responsavel',
            'valorinicial' => 0,
            'rotulo'       => 'CRM',
            'tamanho'      => 6,
            'nulo'         => 't',
            'maiusculo'    => 'f',
            'autocompl'    => 'f',
            'aceitatipo'   => 1,
            'tipoobj'      => 'text',
            'rotulorel'    => 'CRM',
        ]);

        /* cria campo crm*/
        $iNextCodcam = DB::table('db_syscampo')->max('codcam') + 1;

        DB::table('db_syscampo')->insert([
            'codcam' => DB::raw("nextval('db_syscampo_codcam_seq')"),
            'nomecam'      => 'r45_cid',
            'conteudo'     => 'varchar(3)',
            'descricao'    => 'CID do Afastamento',
            'valorinicial' => 0,
            'rotulo'       => 'CID',
            'tamanho'      => 3,
            'nulo'         => 't',
            'maiusculo'    => 'f',
            'autocompl'    => 'f',
            'aceitatipo'   => 0,
            'tipoobj'      => '',
            'rotulorel'    => 'CID',
        ]);

        /* cria campo cid*/
        $iNextCodcam = DB::table('db_syscampo')->max('codcam') + 1;
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('afasta', function (Blueprint $table) {
            $table->dropColumn(['r45_medico', 'r45_crm', 'r45_cid']);
        });

        DB::table('db_syscampo')
            ->whereIn('nomecam', ['r45_medico', 'r45_crm', 'r45_cid'])
            ->delete();
    }
}
