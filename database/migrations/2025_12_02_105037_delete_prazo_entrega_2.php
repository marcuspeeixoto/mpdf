<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeletePrazoEntrega2 extends Migration
{

    public function up()
    {
        DB::statement("delete from prazoentrega where pc97_sequencial = 2");
    }
}
