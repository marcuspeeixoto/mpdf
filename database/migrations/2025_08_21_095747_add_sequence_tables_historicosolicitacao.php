<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSequenceTablesHistoricosolicitacao extends Migration
{

    public function up()
    {
        DB::statement("DROP SEQUENCE IF EXISTS configuracoes.db_tipodocumentos_db151_sequencial_seq CASCADE");

        DB::statement("CREATE SEQUENCE configuracoes.db_tipodocumentos_db151_sequencial_seq
                        INCREMENT 1
                        MINVALUE 1
                        MAXVALUE 9223372036854775807
                        START 1
                        CACHE 1");

        DB::statement("DROP SEQUENCE IF EXISTS configuracoes.db_histandamentosolicitacao_db150_sequencial_seq CASCADE;");

        DB::statement("CREATE SEQUENCE configuracoes.db_histandamentosolicitacao_db150_sequencial_seq
            INCREMENT 1
            MINVALUE 1
            MAXVALUE 9223372036854775807
            START 1
            CACHE 1;");
    }


}
