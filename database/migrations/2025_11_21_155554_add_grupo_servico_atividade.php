<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGrupoServicoAtividade extends Migration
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
    'issgruposervicoativid_q127_sequencial_seq',
    COALESCE((SELECT MAX(q127_sequencial) FROM issgruposervicoativid), 1),
    TRUE
);

insert into issgruposervicoativid
select nextval('issgruposervicoativid_q127_sequencial_seq'),grupo_filho,q127_ativid,null from (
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
) as x
inner join issqn.issgruposervicoativid on q127_issgruposerviso =grupo_pai;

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
