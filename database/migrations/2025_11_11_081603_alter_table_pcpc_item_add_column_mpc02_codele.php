<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTablePcpcItemAddColumnMpc02Codele extends Migration
{
   public function up(): void
    {
        Schema::table('pcpcitem', function (Blueprint $table) {
            if (!Schema::hasColumn('pcpcitem', 'mpc02_codele')) {
                $table->unsignedBigInteger('mpc02_codele')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pcpcitem', function (Blueprint $table) {
            if (Schema::hasColumn('pcpcitem', 'mpc02_codele')) {
                $table->dropColumn('mpc02_codele');
            }
        });
    }
}
