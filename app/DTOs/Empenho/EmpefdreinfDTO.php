<?php

namespace App\DTOs\Empenho;

use Illuminate\Support\Str;

class EmpefdreinfDTO
{
    private const PREFIXO_TABELA = 'efd60_';

    private ?int $efd60_numemp;
    private ?string $efd60_codemp;
    private ?int $efd60_anousu;
    private ?int $efd60_cessaomaoobra;
    private ?int $efd60_aquisicaoprodrural;
    private ?int $efd60_instit;
    private ?int $efd60_possuicno;
    private ?string $efd60_numcno;
    private ?int $efd60_indprestservico;
    private ?int $efd60_prescontricprb;
    private ?int $efd60_tiposervico;
    private ?int $efd60_prodoptacp;

    public function __construct(
        ?int $numemp,
        ?string $codemp,
        ?int $anousu,
        ?int $cessaomaoobra,
        ?int $aquisicaoprodrural,
        ?int $instit,
        ?int $possuicno,
        ?string $numcno,
        ?int $indprestservico,
        ?int $prescontricprb,
        ?int $tiposervico,
        ?int $prodoptacp
    )
    {
        $this->efd60_numemp             = $numemp;
        $this->efd60_codemp             = $codemp;
        $this->efd60_anousu             = $anousu;
        $this->efd60_cessaomaoobra      = $cessaomaoobra;
        $this->efd60_aquisicaoprodrural = $aquisicaoprodrural;
        $this->efd60_instit             = $instit;
        $this->efd60_possuicno          = $possuicno;
        $this->efd60_numcno             = $numcno;
        $this->efd60_indprestservico    = $indprestservico;
        $this->efd60_prescontricprb     = $prescontricprb;
        $this->efd60_tiposervico        = $tiposervico;
        $this->efd60_prodoptacp         = $prodoptacp;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            $dados['numemp'],
            $dados['codemp'],
            $dados['anousu'],
            $dados['cessaomaoobra'],
            $dados['aquisicaoprodrural'],
            $dados['instit'],
            $dados['possuicno'],
            $dados['numcno'],
            $dados['indprestservico'],
            $dados['prescontricprb'],
            $dados['tiposervico'],
            $dados['prodoptacp'],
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