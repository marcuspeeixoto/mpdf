<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class OC24982 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        DB::statement('
            CREATE TABLE acordos.acordoleistipo (
                ac55_sequencial BIGINT PRIMARY KEY,
                ac55_descricao CHAR(100)
            )
        ');

        DB::table('acordos.acordoleistipo')->insert([
            ['ac55_sequencial' => 1, 'ac55_descricao' => 'Acordo'],
            ['ac55_sequencial' => 2, 'ac55_descricao' => 'Aditamento'],
            ['ac55_sequencial' => 3, 'ac55_descricao' => 'Apostilamento'],
        ]);

        Schema::table('acordos.acordoleis', function (Blueprint $table) {
            if (!Schema::hasColumn('acordos.acordoleis', 'ac54_tipo')) {
                $table->integer('ac54_tipo')->nullable();
            }
        });

        Schema::table('acordos.acordoposicaoaditamento', function (Blueprint $table) {
            if (!Schema::hasColumn('acordos.acordoposicaoaditamento', 'ac35_legislacaoaplicada')) {
                $table->integer('ac35_legislacaoaplicada')->nullable();
            }
        });

        DB::statement('
            ALTER TABLE acordos.acordoleis
            ADD CONSTRAINT fk_acordoleis_tipo_ref
            FOREIGN KEY (ac54_tipo)
            REFERENCES acordos.acordoleistipo (ac55_sequencial)
        ');

        DB::table('acordos.acordoleis')->insert([
            ['ac54_sequencial' => 103, 'ac54_descricao' => 'Art. 134 e 135', 'ac54_ativa' => 't', 'ac54_tipo' => 2],
            ['ac54_sequencial' => 104, 'ac54_descricao' => 'Art. 134, §1º', 'ac54_ativa' => 't', 'ac54_tipo' => 2],
            ['ac54_sequencial' => 105, 'ac54_descricao' => 'Art. 124, II e §2º', 'ac54_ativa' => 't', 'ac54_tipo' => 2],
            ['ac54_sequencial' => 106, 'ac54_descricao' => 'Art. 124, caput e 125', 'ac54_ativa' => 't', 'ac54_tipo' => 2],
            ['ac54_sequencial' => 107, 'ac54_descricao' => 'Art. 124, I', 'ac54_ativa' => 't', 'ac54_tipo' => 2],
            ['ac54_sequencial' => 108, 'ac54_descricao' => 'Art. 125, I', 'ac54_ativa' => 't', 'ac54_tipo' => 2],
            ['ac54_sequencial' => 109, 'ac54_descricao' => 'Art. 125, II', 'ac54_ativa' => 't', 'ac54_tipo' => 2],
            ['ac54_sequencial' => 110, 'ac54_descricao' => 'Art. 125, I e II', 'ac54_ativa' => 't', 'ac54_tipo' => 2],
            ['ac54_sequencial' => 111, 'ac54_descricao' => 'Art. 124, I e 125, I', 'ac54_ativa' => 't', 'ac54_tipo' => 2],
            ['ac54_sequencial' => 112, 'ac54_descricao' => 'Art. 124, I e II', 'ac54_ativa' => 't', 'ac54_tipo' => 2],
            ['ac54_sequencial' => 113, 'ac54_descricao' => 'Art. 124 e 125', 'ac54_ativa' => 't', 'ac54_tipo' => 2],
            ['ac54_sequencial' => 114, 'ac54_descricao' => 'Art. 134 e 135', 'ac54_ativa' => 't', 'ac54_tipo' => 3],
            ['ac54_sequencial' => 115, 'ac54_descricao' => 'Art. 136, 137 e 138', 'ac54_ativa' => 't', 'ac54_tipo' => 3],
            ['ac54_sequencial' => 116, 'ac54_descricao' => 'Art. 7º, §2º, I e Art. 116', 'ac54_ativa' => 't', 'ac54_tipo' => 3],
            ['ac54_sequencial' => 117, 'ac54_descricao' => 'Art. 121, §2º', 'ac54_ativa' => 't', 'ac54_tipo' => 3],
            ['ac54_sequencial' => 118, 'ac54_descricao' => 'Art. 124, I e §3º', 'ac54_ativa' => 't', 'ac54_tipo' => 3],
            ['ac54_sequencial' => 119, 'ac54_descricao' => 'Art. 124 a 138', 'ac54_ativa' => 't', 'ac54_tipo' => 3],
        ]);

        DB::statement('UPDATE acordos.acordoleis SET ac54_tipo = 1 WHERE ac54_tipo IS NULL');

        Schema::table('public.apostilamento', function (Blueprint $table) {
        if (!Schema::hasColumn('public.apostilamento', 'si03_legislacaoaplicada')) {
            $table->integer('si03_legislacaoaplicada')->nullable();
        }
    });
        DB::statement('
        ALTER TABLE acordos.acordoposicaoaditamento
        ADD CONSTRAINT acordoposicaoaditamento_acordoleis_fk
        FOREIGN KEY (ac35_legislacaoaplicada)
        REFERENCES acordos.acordoleis (ac54_sequencial)
        ');

        DB::statement('
            ALTER TABLE public.apostilamento
            ADD CONSTRAINT apostilamento_acordoleis_fk
            FOREIGN KEY (si03_legislacaoaplicada)
            REFERENCES acordos.acordoleis (ac54_sequencial)
        ');


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('acordos.acordoleis', function (Blueprint $table) {
        if (Schema::hasColumn('acordos.acordoleis', 'ac54_tipo')) {
            $table->dropForeign('fk_acordoleis_tipo_ref');
            $table->dropColumn('ac54_tipo');
        }
    });


        Schema::table('acordos.acordoposicaoaditamento', function (Blueprint $table) {
            if (Schema::hasColumn('acordos.acordoposicaoaditamento', 'ac35_legislacaoaplicada')) {
                $table->dropColumn('ac35_legislacaoaplicada');
            }
        });

        DB::statement('DROP TABLE IF EXISTS acordos.acordoleistipo CASCADE');

        Schema::table('public.apostilamento', function (Blueprint $table) {
            if (Schema::hasColumn('public.apostilamento', 'si03_legislacaoaplicada')) {
                $table->dropColumn('si03_legislacaoaplicada');
            }
        });

        DB::statement('ALTER TABLE acordos.acordoposicaoaditamento DROP CONSTRAINT IF EXISTS acordoposicaoaditamento_acordoleis_fk');
        DB::statement('ALTER TABLE public.apostilamento DROP CONSTRAINT IF EXISTS apostilamento_acordoleis_fk');

    }
}
