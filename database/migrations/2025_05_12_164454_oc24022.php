<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OC24022 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //pontofx
        Schema::table('pontofx', function (Blueprint $table) {
            $table->string('r90_banco', 3)->nullable();
            $table->string('r90_numcontrat', 15)->nullable();
        });

        DB::statement("INSERT INTO db_syscampo (codcam, nomecam, conteudo, descricao, rotulo, tamanho, nulo, maiusculo, autocompl, aceitatipo, tipoobj, rotulorel) 
                              VALUES ((SELECT max(codcam) + 1 FROM db_syscampo), 'r90_banco', 'varchar(3)', 'Instituicao Bancaria', 'Instituicao Bancaria', 3, false, false, false, 0, 'text', 'Instituicao Bancaria');");
        DB::statement("INSERT INTO db_syscampo (codcam, nomecam, conteudo, descricao, rotulo, tamanho, nulo, maiusculo, autocompl, aceitatipo, tipoobj, rotulorel) 
                              VALUES ((SELECT max(codcam) + 1 FROM db_syscampo), 'r90_numcontrat', 'varchar(15)', 'Numero Contrato', 'Numero Contrato', 15, false, false, false, 0, 'text', 'Numero Contrato');");
        DB::statement("INSERT INTO db_sysarqcamp (codarq, codcam, seqarq, codsequencia) 
                              VALUES ((SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontofx'), (SELECT codcam FROM db_syscampo WHERE nomecam = 'r90_banco'), 10, 0);");
        DB::statement("INSERT INTO db_sysarqcamp (codarq, codcam, seqarq, codsequencia) 
                              VALUES ((SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontofx'), (SELECT codcam FROM db_syscampo WHERE nomecam = 'r90_numcontrat'), 11, 0);");

        //pontocom
        Schema::table('pontocom', function (Blueprint $table) {
            $table->string('r47_banco', 3)->nullable();
            $table->string('r47_numcontrat', 15)->nullable();
        });
        
        DB::statement("INSERT INTO db_syscampo (codcam, nomecam, conteudo, descricao, rotulo, tamanho, nulo, maiusculo, autocompl, aceitatipo, tipoobj, rotulorel) 
                              VALUES ((SELECT max(codcam) + 1 FROM db_syscampo), 'r47_banco', 'varchar(3)', 'Instituicao Bancaria', 'Instituicao Bancaria', 3, false, false, false, 0, 'text', 'Instituicao Bancaria');");
        DB::statement("INSERT INTO db_syscampo (codcam, nomecam, conteudo, descricao, rotulo, tamanho, nulo, maiusculo, autocompl, aceitatipo, tipoobj, rotulorel) 
                              VALUES ((SELECT max(codcam) + 1 FROM db_syscampo), 'r47_numcontrat', 'varchar(15)', 'Numero Contrato', 'Numero Contrato', 15, false, false, false, 0, 'text', 'Numero Contrato');");
        DB::statement("INSERT INTO db_sysarqcamp (codarq, codcam, seqarq, codsequencia) 
                              VALUES ((SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontocom'), (SELECT codcam FROM db_syscampo WHERE nomecam = 'r47_banco'), 9, 0);");
        DB::statement("INSERT INTO db_sysarqcamp (codarq, codcam, seqarq, codsequencia) 
                              VALUES ((SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontocom'), (SELECT codcam FROM db_syscampo WHERE nomecam = 'r47_numcontrat'), 10, 0);");

        //pontofs
        Schema::table('pontofs', function (Blueprint $table) {
            $table->string('r10_banco', 3)->nullable();
            $table->string('r10_numcontrat', 15)->nullable();
        });

        DB::statement("INSERT INTO db_syscampo (codcam, nomecam, conteudo, descricao, rotulo, tamanho, nulo, maiusculo, autocompl, aceitatipo, tipoobj, rotulorel) 
                              VALUES ((SELECT max(codcam) + 1 FROM db_syscampo), 'r10_banco', 'varchar(3)', 'Instituicao Bancaria', 'Instituicao Bancaria', 3, false, false, false, 0, 'text', 'Instituicao Bancaria');");
        DB::statement("INSERT INTO db_syscampo (codcam, nomecam, conteudo, descricao, rotulo, tamanho, nulo, maiusculo, autocompl, aceitatipo, tipoobj, rotulorel) 
                              VALUES ((SELECT max(codcam) + 1 FROM db_syscampo), 'r10_numcontrat', 'varchar(15)', 'Numero Contrato', 'Numero Contrato', 15, false, false, false, 0, 'text', 'Numero Contrato');");
        DB::statement("INSERT INTO db_sysarqcamp (codarq, codcam, seqarq, codsequencia) 
                              VALUES ((SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontofs'), (SELECT codcam FROM db_syscampo WHERE nomecam = 'r10_banco'), 10, 0);");
        DB::statement("INSERT INTO db_sysarqcamp (codarq, codcam, seqarq, codsequencia) 
                              VALUES ((SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontofs'), (SELECT codcam FROM db_syscampo WHERE nomecam = 'r10_numcontrat'), 11, 0);");

        //pontofr
        Schema::table('pontofr', function (Blueprint $table) {
            $table->string('r19_banco', 3)->nullable();
            $table->string('r19_numcontrat', 15)->nullable();
        });

        DB::statement("INSERT INTO db_syscampo (codcam, nomecam, conteudo, descricao, rotulo, tamanho, nulo, maiusculo, autocompl, aceitatipo, tipoobj, rotulorel) 
                              VALUES ((SELECT max(codcam) + 1 FROM db_syscampo), 'r19_banco', 'varchar(3)', 'Instituicao Bancaria', 'Instituicao Bancaria', 3, false, false, false, 0, 'text', 'Instituicao Bancaria');");
        DB::statement("INSERT INTO db_syscampo (codcam, nomecam, conteudo, descricao, rotulo, tamanho, nulo, maiusculo, autocompl, aceitatipo, tipoobj, rotulorel) 
                              VALUES ((SELECT max(codcam) + 1 FROM db_syscampo), 'r19_numcontrat', 'varchar(15)', 'Numero Contrato', 'Numero Contrato', 15, false, false, false, 0, 'text', 'Numero Contrato');");
        DB::statement("INSERT INTO db_sysarqcamp (codarq, codcam, seqarq, codsequencia) 
                              VALUES ((SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontofr'), (SELECT codcam FROM db_syscampo WHERE nomecam = 'r19_banco'), 10, 0);");
        DB::statement("INSERT INTO db_sysarqcamp (codarq, codcam, seqarq, codsequencia) 
                              VALUES ((SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontofr'), (SELECT codcam FROM db_syscampo WHERE nomecam = 'r19_numcontrat'), 11, 0);");

        //insere opcao select "indidencia para o fgts" no cadastro de rubricas
        DB::statement("INSERT INTO avaliacaoperguntaopcao VALUES ((SELECT max(db104_sequencial) + 1 FROM avaliacaoperguntaopcao), 3000949, '31 - Desconto eConsignado', false, '31-desconto-econsignado', 0, '31', 'codIncFGTS_31');");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //pontofx
        Schema::table('pontofx', function (Blueprint $table) {
            $table->dropColumn(['r90_banco', 'r90_numcontrat']);
        });
        DB::statement("DELETE FROM db_sysarqcamp WHERE codarq = (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontofx') AND codcam = (SELECT codcam FROM db_syscampo WHERE nomecam = 'r90_banco');");
        DB::statement("DELETE FROM db_sysarqcamp WHERE codarq = (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontofx') AND codcam = (SELECT codcam FROM db_syscampo WHERE nomecam = 'r90_numcontrat');");
        DB::statement("DELETE FROM db_syscampo WHERE nomecam = 'r90_banco';");
        DB::statement("DELETE FROM db_syscampo WHERE nomecam = 'r90_numcontrat';");

        //pontocom
        Schema::table('pontocom', function (Blueprint $table) {
            $table->dropColumn(['r47_banco', 'r47_numcontrat']);
        });
        DB::statement("DELETE FROM db_sysarqcamp WHERE codarq = (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontocom') AND codcam = (SELECT codcam FROM db_syscampo WHERE nomecam = 'r47_banco');");
        DB::statement("DELETE FROM db_sysarqcamp WHERE codarq = (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontocom') AND codcam = (SELECT codcam FROM db_syscampo WHERE nomecam = 'r47_numcontrat');");
        DB::statement("DELETE FROM db_syscampo WHERE nomecam = 'r47_banco';");
        DB::statement("DELETE FROM db_syscampo WHERE nomecam = 'r47_numcontrat';");

        //pontofs
        Schema::table('pontofs', function (Blueprint $table) {
            $table->dropColumn(['r10_banco', 'r10_numcontrat']);
        });
        DB::statement("DELETE FROM db_sysarqcamp WHERE codarq = (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontofs') AND codcam = (SELECT codcam FROM db_syscampo WHERE nomecam = 'r10_banco');");
        DB::statement("DELETE FROM db_sysarqcamp WHERE codarq = (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontofs') AND codcam = (SELECT codcam FROM db_syscampo WHERE nomecam = 'r10_numcontrat');");
        DB::statement("DELETE FROM db_syscampo WHERE nomecam = 'r10_banco';");
        DB::statement("DELETE FROM db_syscampo WHERE nomecam = 'r10_numcontrat';");

        //pontofr
        Schema::table('pontofr', function (Blueprint $table) {
            $table->dropColumn(['r19_banco', 'r19_numcontrat']);
        });
        DB::statement("DELETE FROM db_sysarqcamp WHERE codarq = (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontofr') AND codcam = (SELECT codcam FROM db_syscampo WHERE nomecam = 'r19_banco');");
        DB::statement("DELETE FROM db_sysarqcamp WHERE codarq = (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'pontofr') AND codcam = (SELECT codcam FROM db_syscampo WHERE nomecam = 'r19_numcontrat');");
        DB::statement("DELETE FROM db_syscampo WHERE nomecam = 'r19_banco';");
        DB::statement("DELETE FROM db_syscampo WHERE nomecam = 'r19_numcontrat';");

        //opcao do select
        DB::statement("DELETE FROM avaliacaoperguntaopcao WHERE db104_avaliacaopergunta = 3000949 and db104_sequencial = (SELECT max(db104_sequencial) FROM avaliacaoperguntaopcao);");
    }
}
