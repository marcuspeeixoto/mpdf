<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIssConfigGrupoServico extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $sql = " begin;
SELECT setval(
    'issconfiguracaogruposervico_q136_sequencial_seq',
    COALESCE((SELECT MAX(q136_sequencial) FROM issconfiguracaogruposervico), 0),
    TRUE
);

insert into issconfiguracaogruposervico
SELECT nextval('issconfiguracaogruposervico_q136_sequencial_seq') as codigo,grupo_filho,q136_exercicio,q136_tipotributacao,q136_valor,q136_localpagamento,q136_valor_reduzido
FROM (
    SELECT
        filho.db121_estrutural AS estrutural_filho,
        pai.db121_estrutural AS estrutural_pai,
        filho_gs.q126_sequencial AS grupo_filho,
        pai_gs.q126_sequencial AS grupo_pai
    FROM configuracoes.db_estruturavalor filho
    JOIN configuracoes.db_estruturavalor pai
         ON pai.db121_sequencial = filho.db121_estruturavalorpai
    JOIN issqn.issgruposervico filho_gs
         ON filho_gs.q126_db_estruturavalor = filho.db121_sequencial
    JOIN issqn.issgruposervico pai_gs
         ON pai_gs.q126_db_estruturavalor = pai.db121_sequencial
    WHERE LENGTH(filho.db121_estrutural) = 8
) AS a
INNER JOIN issconfiguracaogruposervico icgs
        ON icgs.q136_issgruposervico = a.grupo_pai;

commit; ";
        DB::unprepared($sql);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $sql = "rollback; ";
        DB::unprepared($sql);
    }
}
