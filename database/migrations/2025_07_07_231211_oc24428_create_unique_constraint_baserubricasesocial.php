<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Oc24428CreateUniqueConstraintBaserubricasesocial extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Remove duplicatas mantendo apenas uma por grupo
        DB::statement("
            DELETE FROM baserubricasesocial
            WHERE ctid IN (
                SELECT ctid FROM (
                    SELECT ctid,
                        ROW_NUMBER() OVER (
                            PARTITION BY e991_rubricasesocial, e991_rubricas, e991_instit
                            ORDER BY ctid
                        ) AS rn
                    FROM baserubricasesocial
                ) sub
                WHERE sub.rn > 1
            );
        ");

        // Cria a constraint UNIQUE
        Schema::table('baserubricasesocial', function (Blueprint $table) {
            $table->unique(
                ['e991_rubricasesocial', 'e991_rubricas', 'e991_instit'],
                'baserubricasesocial_rubeso_rub_inst_in'
            );
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('baserubricasesocial', function (Blueprint $table) {
            $table->dropUnique('baserubricasesocial_rubeso_rub_inst_in');
        });
    }
}
