<?php

use App\Support\Database\InsertMenu;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Oc24311 extends Migration
{
    use InsertMenu;

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('orcparametro', function (Blueprint $table) {
            $table->boolean('o50_arredondavaloresppa')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orcparametro', function (Blueprint $table) {
            $table->dropColumn('o50_arredondavaloresppa');
        });
    }
}
