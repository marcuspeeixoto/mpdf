<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPrazoEntrega extends Migration
{

    public function up()
    {
        DB::statement("insert into prazoentrega values (2,'ENTREGA CADASTRADA','t')");
        DB::statement("insert into prazoentrega values (3,'ATE 30 DIAS','t')");
        DB::statement("insert into prazoentrega values (4,'IMEDIATO','t')");
        DB::statement("insert into prazoentrega values (5,'ATE 90 DIAS APOS PAGAMENTO','t')");
    }

}
