<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AlterAc26PercentualreajusteToDecimalInAcordoposicao extends Migration
{
    public function up()
    {
        // Atualiza para NULL os valores vazios ou nulos
        DB::statement("
            UPDATE acordoposicao
            SET ac26_percentualreajuste = NULL
            WHERE ac26_percentualreajuste IS NULL
            OR ac26_percentualreajuste = ''
        ");

        // Agora altere o tipo da coluna para DECIMAL(8,4)
        DB::statement("
            ALTER TABLE acordoposicao
            ALTER COLUMN ac26_percentualreajuste TYPE DECIMAL(8,4)
            USING NULLIF(ac26_percentualreajuste, '')::DECIMAL(8,4)
        ");
    }

    public function down()
    {
        // Reverte para VARCHAR(50)
        DB::statement("
            ALTER TABLE acordoposicao
            ALTER COLUMN ac26_percentualreajuste TYPE VARCHAR(50)
            USING ac26_percentualreajuste::VARCHAR
        ");
    }
}
