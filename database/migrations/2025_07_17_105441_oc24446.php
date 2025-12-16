<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OC24446 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //rhfuncao
        Schema::table('rhfuncao', function (Blueprint $table) {
            $table->double('rh37_salario', 7, 2)->default(0);
            $table->integer('rh37_carghorarm')->default(0);
            $table->integer('rh37_carghorars')->default(0);
        });

        DB::statement("INSERT INTO db_syscampo (codcam, nomecam, conteudo, descricao, rotulo, tamanho, nulo, maiusculo, autocompl, aceitatipo, tipoobj, rotulorel) 
                              VALUES ((SELECT max(codcam) + 1 FROM db_syscampo), 'rh37_salario', 'float8', 'Salario', 'Salario', 7, false, false, false, 0, 'text', 'Salario');");

        DB::statement("INSERT INTO db_syscampo (codcam, nomecam, conteudo, descricao, rotulo, tamanho, nulo, maiusculo, autocompl, aceitatipo, tipoobj, rotulorel) 
                              VALUES ((SELECT max(codcam) + 1 FROM db_syscampo), 'rh37_carghorarm', 'int4', 'Carga Horaria Mensal', 'Carga Horaria Mensal', 7, false, false, false, 0, 'text', 'Carga Horaria Mensal');");

        DB::statement("INSERT INTO db_syscampo (codcam, nomecam, conteudo, descricao, rotulo, tamanho, nulo, maiusculo, autocompl, aceitatipo, tipoobj, rotulorel) 
                              VALUES ((SELECT max(codcam) + 1 FROM db_syscampo), 'rh37_carghorars', 'int4', 'Carga Horaria Semanal', 'Carga Horaria Semanal', 7, false, false, false, 0, 'text', 'Carga Horaria Semanal');");

        DB::statement("INSERT INTO db_sysarqcamp (codarq, codcam, seqarq, codsequencia) 
                              VALUES ((SELECT codarq FROM db_sysarquivo WHERE nomearq = 'rhfuncao'), (SELECT codcam FROM db_syscampo WHERE nomecam = 'rh37_salario'), 10, 0);");
        
        DB::statement("INSERT INTO db_sysarqcamp (codarq, codcam, seqarq, codsequencia) 
                              VALUES ((SELECT codarq FROM db_sysarquivo WHERE nomearq = 'rhfuncao'), (SELECT codcam FROM db_syscampo WHERE nomecam = 'rh37_carghorarm'), 11, 0);");

        DB::statement("INSERT INTO db_sysarqcamp (codarq, codcam, seqarq, codsequencia) 
                              VALUES ((SELECT codarq FROM db_sysarquivo WHERE nomearq = 'rhfuncao'), (SELECT codcam FROM db_syscampo WHERE nomecam = 'rh37_carghorars'), 12, 0);");

        DB::statement("WITH params as (
                select r11_anousu, r11_mesusu from cfpess order by r11_anousu desc, r11_mesusu desc limit 1
            ), salarios_rank as (
                select
                    rh02_funcao, 
                    rh02_salari, 
                    rh02_hrssem, 
                    rh02_hrsmen,
                    count(*) as qtd,
                    row_number() over (
                        partition by rh02_funcao
                        order by count(*) desc
                    ) as pos
                from rhpessoalmov
                left join rhpesrescisao on rhpesrescisao.rh05_seqpes = rhpessoalmov.rh02_seqpes 
                cross join params p
                where rh02_anousu = p.r11_anousu and rh02_mesusu = p.r11_mesusu and rh02_instit = 1
                and (rh05_seqpes is null OR exists (select r14_regist from gerfsal where (r14_anousu,r14_mesusu,r14_regist) = (p.r11_anousu,p.r11_mesusu,rh02_regist)))
                group by rh02_funcao, rh02_salari, rh02_hrssem, rh02_hrsmen
            )

            UPDATE rhfuncao
            SET 
                rh37_salario   = s.rh02_salari,
                rh37_carghorarm = s.rh02_hrsmen,
                rh37_carghorars = s.rh02_hrssem
            FROM (
                SELECT rh02_funcao, rh02_salari, rh02_hrssem, rh02_hrsmen
                FROM salarios_rank
                WHERE pos = 1
            ) s
            WHERE rhfuncao.rh37_funcao = s.rh02_funcao;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rhfuncao', function (Blueprint $table) {
            $table->dropColumn(['rh37_salario', 'rh37_carghorarm', 'rh37_carghorars']);
        });
        DB::statement("DELETE FROM db_sysarqcamp WHERE codarq = (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'rhfuncao') AND codcam = (SELECT codcam FROM db_syscampo WHERE nomecam = 'rh37_salario');");
        DB::statement("DELETE FROM db_sysarqcamp WHERE codarq = (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'rhfuncao') AND codcam = (SELECT codcam FROM db_syscampo WHERE nomecam = 'rh37_carghorarm');");
        DB::statement("DELETE FROM db_sysarqcamp WHERE codarq = (SELECT codarq FROM db_sysarquivo WHERE nomearq = 'rhfuncao') AND codcam = (SELECT codcam FROM db_syscampo WHERE nomecam = 'rh37_carghorars');");
        DB::statement("DELETE FROM db_syscampo WHERE nomecam = 'rh37_salario';");
        DB::statement("DELETE FROM db_syscampo WHERE nomecam = 'rh37_carghorarm';");
        DB::statement("DELETE FROM db_syscampo WHERE nomecam = 'rh37_carghorars';");
    }
}
