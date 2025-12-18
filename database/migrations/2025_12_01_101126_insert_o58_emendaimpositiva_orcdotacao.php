<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InsertO58EmendaimpositivaOrcdotacao extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up(): void
    {
        Schema::table('orcdotacao', function (Blueprint $table) {
            $table->boolean('o58_emendaimpositiva')
                ->default(0);
        });
    }

   public function down(): void
    {
        Schema::table('orcdotacao', function (Blueprint $table) {
            $table->dropColumn('o58_emendaimpositiva');
        });
    }
}
