<?php

namespace App\Helpers;

class MontarJoins {
    protected array $joins = [];

    public function addJoin(string $table, array $ons, string $type = ''): void
    {
        $this->joins[] = compact('table', 'ons', 'type');
    }

    public function getJoins(): array
    {
        return $this->joins;
    }

    public function cleanJoins(): void
    {
        $this->joins = [];
    }
}
