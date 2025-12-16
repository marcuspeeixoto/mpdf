<?php

namespace App\DTOs\Financeiro\Empenho;

use Illuminate\Support\Str;

class EmpordDTO
{
    private const PREFIXO_TABELA = 'e82_';

    private ?int $e82_codmov;
    private ?int $e82_codord;
    private ?string $e82_id_documento_assinado;
    private ?string $e82_node_id_libresing;

    public function __construct(
        ?int $codmov,
        ?int $codord,
        ?string $id_documento_assinado,
        ?string $node_id_libresing
    )
    {
        $this->e82_codmov                = $codmov;
        $this->e82_codord                = $codord;
        $this->e82_node_id_libresing     = $node_id_libresing;
        $this->e82_id_documento_assinado = $id_documento_assinado;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['codmov'],
            $dados['codord'],
            $dados['id_documento_assinado'],
            $dados['node_id_libresing'],
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn($valor) => $valor !== null);
    }

    public static function retorno(array $aRetorno): object
    {
        return (object) array_reduce(array_keys($aRetorno), function ($arrayRetorno, $chave) use ($aRetorno) {
            $sChaveRetorno = Str::replaceFirst(self::PREFIXO_TABELA, '', $chave);
            $arrayRetorno[$sChaveRetorno] = $aRetorno[$chave];
            return $arrayRetorno;
        },[]);
    }
}
?>