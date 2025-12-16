<?php

use ECidade\Suporte\Phinx\PostgresMigration;

class Oc20610 extends PostgresMigration
{
    public function up()
    {
        $querySQL = "
            ALTER TABLE acordos.acordo
            ADD COLUMN ac16_tipopagamento INT NOT NULL DEFAULT 0,
            ADD COLUMN ac16_numparcela INT DEFAULT NULL,
            ADD COLUMN ac16_vlrparcela DECIMAL(15,2) DEFAULT NULL,
            ADD COLUMN ac16_identificadorcipi VARCHAR(512) DEFAULT NULL,
            ADD COLUMN ac16_urlcipi VARCHAR(255) DEFAULT NULL,
            ADD COLUMN ac16_infcomplementares TEXT DEFAULT NULL,
            ADD COLUMN ac16_justificativapncp TEXT DEFAULT NULL;
        ";

        // $this->execute($querySQL);
    }

    public function down()
    {
        $querySQL = "
            ALTER TABLE acordos.acordo
            DROP COLUMN ac16_tipopagamento,
            DROP COLUMN ac16_numparcela,
            DROP COLUMN ac16_vlrparcela,
            DROP COLUMN ac16_identificadorcipi,
            DROP COLUMN ac16_urlcipi,
            DROP COLUMN ac16_infcomplementares,
            DROP COLUMN ac16_justificativapncp;
        ";

        // $this->execute($querySQL);
    }
}
