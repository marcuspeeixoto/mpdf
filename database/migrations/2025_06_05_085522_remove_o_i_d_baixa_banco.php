<?php

use App\Support\Database\MigrationBase;
use App\Support\Database\AsFunction;

class RemoveOIDBaixaBanco extends MigrationBase
{
    use AsFunction;

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $this->createFunction('public.fc_baixabanco', '2025-06-05');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $this->dropFunction('public.fc_baixabanco', '2025-01-01');
    }
}
