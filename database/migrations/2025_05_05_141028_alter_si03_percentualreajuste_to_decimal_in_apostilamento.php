<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AlterSi03PercentualreajusteToDecimalInApostilamento extends Migration
{
    public function up()
    {
        // Atualiza para NULL os valores vazios ou nulos
        DB::statement("
            UPDATE public.apostilamento
            SET si03_percentualreajuste = NULL
            WHERE si03_percentualreajuste IS NULL
            OR si03_percentualreajuste = ''
        ");

        // Agora altere o tipo da coluna para DECIMAL(8,4)
        DB::statement("
            ALTER TABLE public.apostilamento
            ALTER COLUMN si03_percentualreajuste TYPE DECIMAL(8,4)
            USING NULLIF(si03_percentualreajuste, '')::DECIMAL(8,4)
        ");
    }

    public function down()
    {
        // Reverte para VARCHAR(50)
        DB::statement("
            ALTER TABLE public.apostilamento
            ALTER COLUMN si03_percentualreajuste TYPE VARCHAR(50)
            USING si03_percentualreajuste::VARCHAR
        ");
    }
}
