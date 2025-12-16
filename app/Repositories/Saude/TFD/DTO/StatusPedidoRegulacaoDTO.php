<?php

namespace App\Repositories\Saude\TFD\DTO;

class StatusPedidoRegulacaoDTO
{
    public int $codigo;
    public string $descr;

    public function __construct(int $codigo, string $descr)
    {
        $this->codigo = $codigo;
        $this->descr = $descr;
    }
}
