<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class InsertHabilitacaoPendenteIntoStatusenviosicom extends Migration
{
    public function up(): void
    {
        DB::table('statusenviosicom')->insert([
            'l225_sequencial' => 6,
            'l225_status'     => 'Habilitação Pendente',
        ]);
    }

    public function down(): void
    {
        DB::table('statusenviosicom')->where('l225_sequencial', 6)->delete();
    }
}
