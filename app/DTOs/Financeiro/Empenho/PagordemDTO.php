<?php

namespace App\DTOs\Financeiro\Empenho;

use Illuminate\Support\Str;

class PagordemDTO
{
    private const PREFIXO_TABELA = 'e50_';

    private ?int $e50_numemp;
    private ?string $e50_data;
    private ?string $e50_obs;
    private ?int $e50_id_usuario;
    private ?string $e50_hora;
    private ?int $e50_anousu;
    private ?string $e50_compdesp;
    private ?int $e50_contapag;
    private ?int $e50_cattrabalhador;
    private ?int $e50_empresadesconto;
    private ?string $e50_contribuicaoprev;
    private ?float $e50_valorremuneracao;
    private ?float $e50_valordesconto;
    private ?string $e50_datacompetencia;
    private ?int $e50_cattrabalhadorremurenacao;
    private ?bool $e50_retencaoir;
    private ?int $e50_naturezabemservico;
    private ?string $e50_dtvencimento;
    private ?int $e50_numliquidacao;
    private ?int $e50_numcgmordenador;
    private ?int $e50_contafornecedor;

    public function __construct(
        ?int $numemp,
        ?string $data,
        ?string $obs,
        ?int $id_usuario,
        ?string $hora,
        ?int $anousu,
        ?string $compdesp,
        ?int $contapag,
        ?int $cattrabalhador,
        ?int $empresadesconto,
        ?string $contribuicaoprev,
        ?float $valorremuneracao,
        ?float $valordesconto,
        ?string $datacompetencia,
        ?int $cattrabalhadorremurenacao,
        ?bool $retencaoir,
        ?int $naturezabemservico,
        ?string $dtvencimento,
        ?int $numliquidacao,
        ?int $numcgmordenador,
        ?int $contafornecedor
    )
    {
        $this->e50_numemp = $numemp;
        $this->e50_data = $data;
        $this->e50_obs = $obs;
        $this->e50_id_usuario = $id_usuario;
        $this->e50_hora = $hora;
        $this->e50_anousu = $anousu;
        $this->e50_compdesp = $compdesp;
        $this->e50_contapag = $contapag;
        $this->e50_cattrabalhador = $cattrabalhador;
        $this->e50_empresadesconto = $empresadesconto;
        $this->e50_contribuicaoprev = $contribuicaoprev;
        $this->e50_valorremuneracao = $valorremuneracao;
        $this->e50_valordesconto = $valordesconto;
        $this->e50_datacompetencia = $datacompetencia;
        $this->e50_cattrabalhadorremurenacao = $cattrabalhadorremurenacao;
        $this->e50_retencaoir = $retencaoir;
        $this->e50_naturezabemservico = $naturezabemservico;
        $this->e50_dtvencimento = $dtvencimento;
        $this->e50_numliquidacao = $numliquidacao;
        $this->e50_numcgmordenador = $numcgmordenador;
        $this->e50_contafornecedor = $contafornecedor;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['codord'],
            $dados['numemp'],
            $dados['data'],
            $dados['obs'],
            $dados['id_usuario'],
            $dados['hora'],
            $dados['anousu'],
            $dados['compdesp'],
            $dados['contapag'],
            $dados['cattrabalhador'],
            $dados['empresadesconto'],
            $dados['contribuicaoprev'],
            $dados['valorremuneracao'],
            $dados['valordesconto'],
            $dados['datacompetencia'],
            $dados['cattrabalhadorremurenacao'],
            $dados['retencaoir'],
            $dados['naturezabemservico'],
            $dados['dtvencimento'],
            $dados['numliquidacao'],
            $dados['numcgmordenador'],
            $dados['contafornecedor'],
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