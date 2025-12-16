<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class OC24857 extends Migration
{
    public function up()
    {
        Schema::table('inssirf', function (Blueprint $table) {
            $table->integer('r33_codelesupl')->nullable();
            $table->float('r33_aliqsuplprev')->nullable();
            $table->float('r33_gilratajust')->nullable();
        });

        DB::statement("
            INSERT INTO db_syscampo (
                codcam, nomecam, conteudo, descricao, valorinicial, rotulo, tamanho, nulo, maiusculo, autocompl, aceitatipo, tipoobj, rotulorel
            ) VALUES (
                (SELECT max(codcam)+1 FROM db_syscampo),
                'r33_codelesupl', 'int4', 'Código do Desdobramento Suplementar', '0', 'Código do Desdobramento Suplementar', 10, 'true', 'false', 'false', 1, 'text', 'Código do Desdobramento Suplementar'
            );
        ");
        DB::statement("
            INSERT INTO db_sysarqcamp (
                codarq, codcam, seqarq, codsequencia
            ) VALUES (
                (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'inssirf'),
                (SELECT codcam FROM db_syscampo WHERE nomecam = 'r33_codelesupl'),
                (SELECT COALESCE(max(seqarq),0)+1 FROM db_sysarqcamp WHERE codarq = (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'inssirf')),
                0
            );
        ");

        DB::statement("
            INSERT INTO db_syscampo (
                codcam, nomecam, conteudo, descricao, valorinicial, rotulo, tamanho, nulo, maiusculo, autocompl, aceitatipo, tipoobj, rotulorel
            ) VALUES (
                (SELECT max(codcam)+1 FROM db_syscampo),
                'r33_aliqsuplprev', 'float8', 'Alíquota Suplementar Previdenciária', '', 'Alíquota Suplementar Previdenciária', 15, 'true', 'false', 'false', 4, 'text', 'Alíquota Suplementar Previdenciária'
            );
        ");
        DB::statement("
            INSERT INTO db_sysarqcamp (
                codarq, codcam, seqarq, codsequencia
            ) VALUES (
                (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'inssirf'),
                (SELECT codcam FROM db_syscampo WHERE nomecam = 'r33_aliqsuplprev'),
                (SELECT COALESCE(max(seqarq),0)+1 FROM db_sysarqcamp WHERE codarq = (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'inssirf')),
                0
            );
        ");

        DB::statement("
            INSERT INTO db_syscampo (
                codcam, nomecam, conteudo, descricao, valorinicial, rotulo, tamanho, nulo, maiusculo, autocompl, aceitatipo, tipoobj, rotulorel
            ) VALUES (
                (SELECT max(codcam)+1 FROM db_syscampo),
                'r33_gilratajust', 'float8', 'Gilrat Ajustado', '', 'Gilrat Ajustado', 15, 'true', 'false', 'false', 4, 'text', 'Gilrat Ajustado'
            );
        ");
        DB::statement("
            INSERT INTO db_sysarqcamp (
                codarq, codcam, seqarq, codsequencia
            ) VALUES (
                (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'inssirf'),
                (SELECT codcam FROM db_syscampo WHERE nomecam = 'r33_gilratajust'),
                (SELECT COALESCE(max(seqarq),0)+1 FROM db_sysarqcamp WHERE codarq = (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'inssirf')),
                0
            );
        ");
    }

    public function down()
    {
        Schema::table('inssirf', function (Blueprint $table) {
            $table->dropColumn(['r33_codelesupl', 'r33_aliqsuplprev', 'r33_gilratajust']);
        });

        DB::statement("DELETE FROM db_sysarqcamp WHERE codcam IN (SELECT codcam FROM db_syscampo WHERE nomecam IN ('r33_codelesupl','r33_aliqsuplprev','r33_gilratajust'));");
        DB::statement("DELETE FROM db_syscampo WHERE nomecam IN ('r33_codelesupl','r33_aliqsuplprev','r33_gilratajust');");
    }
}