<?php

namespace App\DTOs\Patrimonial\Fornecedores;

use Illuminate\Support\Str;

class PcforneconDTO
{
    private const PREFIXO_TABELA = 'pc63_';

    private ?int $pc63_contabanco;
    private ?int $pc63_numcgm;
    private ?string $pc63_banco;
    private ?string $pc63_agencia;
    private ?string $pc63_conta;
    private ?int $pc63_id_usuario;
    private ?string $pc63_cnpjcpf;
    private ?string $pc63_agencia_dig;
    private ?string $pc63_conta_dig;
    private ?string $pc63_dataconf;
    private ?string $pc63_identcli;
    private ?string $pc63_codigooperacao;
    private ?int $pc63_tipoconta;

    public function __construct(
        ?int $contabanco,
        ?int $numcgm,
        ?string $banco,
        ?string $agencia,
        ?string $conta,
        ?int $id_usuario,
        ?string $cnpjcpf,
        ?string $agencia_dig,
        ?string $conta_dig,
        ?string $dataconf,
        ?string $identcli,
        ?string $codigooperacao,
        ?int $tipoconta
    )
    {
        $this->pc63_contabanco     = $contabanco;
        $this->pc63_numcgm         = $numcgm;
        $this->pc63_banco          = $banco;
        $this->pc63_agencia        = $agencia;
        $this->pc63_conta          = $conta;
        $this->pc63_id_usuario     = $id_usuario;
        $this->pc63_cnpjcpf        = $cnpjcpf;
        $this->pc63_agencia_dig    = $agencia_dig;
        $this->pc63_conta_dig      = $conta_dig;
        $this->pc63_dataconf       = $dataconf;
        $this->pc63_identcli       = $identcli;
        $this->pc63_codigooperacao = $codigooperacao;
        $this->pc63_tipoconta      = $tipoconta;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['contabanco'],
            $dados['numcgm'],
            $dados['banco'],
            $dados['agencia'],
            $dados['conta'],
            $dados['id_usuario'],
            $dados['cnpjcpf'],
            $dados['agencia_dig'],
            $dados['conta_dig'],
            $dados['dataconf'],
            $dados['identcli'],
            $dados['codigooperacao'],
            $dados['tipoconta'],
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