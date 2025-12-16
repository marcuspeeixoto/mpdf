<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenuSuspenderLicitacao extends Migration
{
    public function up()
    {
        DB::statement("INSERT INTO configuracoes.db_itensmenu VALUES ((select max(id_item)+1 from configuracoes.db_itensmenu), 'Suspender Licitação', 'Suspender Licitação', ' ', 1, 1, 'Suspender Licitação', 't')");
        DB::statement("INSERT INTO configuracoes.db_menu VALUES(4680,(select max(id_item) from configuracoes.db_itensmenu),11,381)");

        DB::statement("INSERT INTO configuracoes.db_itensmenu VALUES ((select max(id_item)+1 from configuracoes.db_itensmenu), 'Inclusão', 'Inclusão', 'lic4_situacaolicitacao001.php?iCodigoTipoSituacao=14&iOpcao=1', 1, 1, 'Inclusão', 't')");
        DB::statement("INSERT INTO configuracoes.db_menu VALUES((select id_item from db_itensmenu where descricao='Suspender Licitação'),(select max(id_item) from configuracoes.db_itensmenu),11,381)");

        DB::statement("INSERT INTO configuracoes.db_itensmenu VALUES ((select max(id_item)+1 from configuracoes.db_itensmenu), 'Alteração', 'Alteração', 'lic4_situacaolicitacao001.php?iCodigoTipoSituacao=14&iOpcao=2', 1, 1, 'Alteração', 't')");
        DB::statement("INSERT INTO configuracoes.db_menu VALUES((select id_item from db_itensmenu where descricao='Suspender Licitação'),(select max(id_item) from configuracoes.db_itensmenu),11,381)");

        DB::statement("INSERT INTO configuracoes.db_itensmenu VALUES ((select max(id_item)+1 from configuracoes.db_itensmenu), 'Exclusão', 'Exclusão', 'lic4_situacaolicitacao001.php?iCodigoTipoSituacao=14&iOpcao=3', 1, 1, 'Exclusão', 't')");
        DB::statement("INSERT INTO configuracoes.db_menu VALUES((select id_item from db_itensmenu where descricao='Suspender Licitação'),(select max(id_item) from configuracoes.db_itensmenu),11,381)");
        DB::statement("INSERT INTO licsituacao VALUES(14,'Suspensa','f')");
    }

}
