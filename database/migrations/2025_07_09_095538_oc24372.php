<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Oc24372 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("drop table if exists configuracoes.db_tipodocumentos");

        DB::statement("CREATE TABLE configuracoes.db_tipodocumentos (
                db151_sequencial SERIAL PRIMARY KEY,
                db151_descricao TEXT NOT NULL
            )");

        DB::statement("drop table if exists configuracoes.db_histandamentosolicitacao");

        $sql3 = "
            CREATE TABLE configuracoes.db_histandamentosolicitacao (
                db150_sequencial SERIAL PRIMARY KEY,
                db150_documento INTEGER NOT NULL,
                db150_tipodocumento INTEGER NOT NULL,
                db150_descricao TEXT,
                db150_usuario INTEGER NOT NULL,
                db150_data DATE NOT NULL,
                db150_hora TIME NOT NULL,
                db150_departamento INTEGER NOT NULL,
                db150_solicitacaoorigem INTEGER NOT NULL,
                db150_ultimoandamento TEXT,
                CONSTRAINT fk_documento
                    FOREIGN KEY (db150_tipodocumento)
                    REFERENCES configuracoes.db_tipodocumentos (db151_sequencial)
                    ON UPDATE CASCADE
                    ON DELETE RESTRICT
            );";

        DB::statement($sql3);

        DB::statement("insert into configuracoes.db_tipodocumentos values(1,'Solicitacao')");
        DB::statement("insert into configuracoes.db_tipodocumentos values(2,'Processo de Compras')");
        DB::statement("insert into configuracoes.db_tipodocumentos values(3,'Preco de Referencia')");
        DB::statement("insert into configuracoes.db_tipodocumentos values(4,'Licitacao')");
        DB::statement("insert into configuracoes.db_tipodocumentos values(5,'Adesao de Registro de Precos')");
        DB::statement("insert into configuracoes.db_tipodocumentos values(6,'Parecer')");
        DB::statement("insert into configuracoes.db_tipodocumentos values(7,'Termo de Ratificacao')");
        DB::statement("insert into configuracoes.db_tipodocumentos values(8,'Homologacao')");
        DB::statement("insert into configuracoes.db_tipodocumentos values(9,'Contrato')");
        DB::statement("insert into configuracoes.db_tipodocumentos values(10,'Rescindido')");
        DB::statement("ALTER TABLE pcparam ADD COLUMN pc30_registrarandamento bool");
        DB::statement("UPDATE pcparam SET pc30_registrarandamento='f'");
    }

}
