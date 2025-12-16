<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Oc24446Dados extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("WITH params as (
                                    select r11_anousu, r11_mesusu from cfpess order by r11_anousu desc, r11_mesusu desc limit 1
                                ), salarios_rank as (
                                    select
                                        rh02_instit,
                                        rh02_funcao, 
                                        rh02_salari, 
                                        rh02_hrssem, 
                                        rh02_hrsmen,
                                        count(*) as qtd,
                                        row_number() over (
                                            partition by rh02_instit, rh02_funcao
                                            order by count(*) desc
                                        ) as pos
                                    from rhpessoalmov
                                    left join rhpesrescisao on rhpesrescisao.rh05_seqpes = rhpessoalmov.rh02_seqpes 
                                    cross join params p
                                    where rh02_anousu = p.r11_anousu and rh02_mesusu = p.r11_mesusu
                                    and (rh05_seqpes is null OR exists (select r14_regist from gerfsal where (r14_anousu,r14_mesusu,r14_regist) = (p.r11_anousu,p.r11_mesusu,rh02_regist)))
                                    group by rh02_instit, rh02_funcao, rh02_salari, rh02_hrssem, rh02_hrsmen
                                )

                        UPDATE rhfuncao AS r
                        SET 
                            rh37_salario   = ROUND(s.rh02_salari, 2),
                            rh37_carghorarm = s.rh02_hrsmen,
                            rh37_carghorars = s.rh02_hrssem
                        FROM (
                            SELECT rh02_instit, rh02_funcao, rh02_salari, rh02_hrssem, rh02_hrsmen
                            FROM salarios_rank
                            WHERE pos = 1
                        ) s
                        WHERE r.rh37_funcao = s.rh02_funcao and r.rh37_instit = s.rh02_instit;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
