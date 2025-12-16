<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Criando índice para a tabela pcorcamforne no schema compras
        DB::statement('CREATE INDEX idx_pcorcamforne_codorc ON compras.pcorcamforne (pc21_codorc)');

        // Criando índice para a tabela julgfornelic no schema licitacao
        DB::statement('CREATE INDEX idx_julgfornelic_liclicita_orcamforne_status 
            ON licitacao.julgfornelic (l38_liclicita, l38_orcamforne, l38_julgfornelicstatus)');

        // Criando índice para a tabela julgforne no schema licitacao
        DB::statement('CREATE INDEX idx_julgforne_orcamforne_lote 
            ON licitacao.julgforne (l34_orcamforne, l34_numerolote)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Removendo os índices criados
        DB::statement('DROP INDEX IF EXISTS compras.idx_pcorcamforne_codorc');
        DB::statement('DROP INDEX IF EXISTS licitacao.idx_julgfornelic_liclicita_orcamforne_status');
        DB::statement('DROP INDEX IF EXISTS licitacao.idx_julgforne_orcamforne_lote');
    }
};