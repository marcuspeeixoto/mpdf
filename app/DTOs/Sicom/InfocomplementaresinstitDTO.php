<?php

namespace App\DTOs\Sicom;

use Illuminate\Support\Str;

class InfocomplementaresinstitDTO
{
    private const PREFIXO_TABELA = 'si19_';

        private ?int $si09_tipoinstit;
        private ?int $si09_codorgaotce;
        private ?int $si09_opcaosemestralidade;
        private ?int $si09_gestor;
        private ?int $si09_cnpjprefeitura;
        private ?int $si09_instit;
        private ?int $si09_assessoriacontabil;
        private ?int $si09_cgmassessoriacontabil;
        private ?string $si09_codunidadesubunidade;
        private ?string $si09_instsiconfi;
        private ?int $si09_nroleicute;
        private ?string $si09_dataleicute;
        private ?int $si09_contaunicatesoumunicipal;
        private ?string $si09_codfundotcemg;

    public function __construct(
        ?int $tipoinstit,
        ?int $codorgaotce,
        ?int $opcaosemestralidade,
        ?int $gestor,
        ?int $cnpjprefeitura,
        ?int $instit,
        ?int $assessoriacontabil,
        ?int $cgmassessoriacontabil,
        ?string $codunidadesubunidade,
        ?string $instsiconfi,
        ?int $nroleicute,
        ?string $dataleicute,
        ?int $contaunicatesoumunicipal,
        ?string $codfundotcemg
    )
    {
        $this->si09_tipoinstit = $tipoinstit;
        $this->si09_codorgaotce = $codorgaotce;
        $this->si09_opcaosemestralidade = $opcaosemestralidade;
        $this->si09_gestor = $gestor;
        $this->si09_cnpjprefeitura = $cnpjprefeitura;
        $this->si09_instit = $instit;
        $this->si09_assessoriacontabil = $assessoriacontabil;
        $this->si09_cgmassessoriacontabil = $cgmassessoriacontabil;
        $this->si09_codunidadesubunidade = $codunidadesubunidade;
        $this->si09_instsiconfi = $instsiconfi;
        $this->si09_nroleicute = $nroleicute;
        $this->si09_dataleicute = $dataleicute;
        $this->si09_contaunicatesoumunicipal = $contaunicatesoumunicipal;
        $this->si09_codfundotcemg = $codfundotcemg;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['tipoinstit '],
            $dados['codorgaotce '],
            $dados['opcaosemestralidade '],
            $dados['gestor '],
            $dados['cnpjprefeitura '],
            $dados['instit '],
            $dados['assessoriacontabil '],
            $dados['cgmassessoriacontabil '],
            $dados['codunidadesubunidade '],
            $dados['instsiconfi '],
            $dados['nroleicute '],
            $dados['dataleicute '],
            $dados['contaunicatesoumunicipal '],
            $dados['codfundotcemg '],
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