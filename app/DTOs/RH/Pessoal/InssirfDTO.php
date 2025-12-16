<?php

namespace App\DTOs\RH\Pessoal;

use Illuminate\Support\Str;

class InssirfDTO
{
    private const PREFIXO_TABELA = 'r33_';

    private ?int $r33_anousu;
    private ?int $r33_mesusu;
    private ?int $r33_codtab;
    private ?float $r33_inic;
    private ?float $r33_fim;
    private ?float $r33_perc;
    private ?float $r33_deduzi;
    private ?string $r33_nome;
    private ?string $r33_tipo;
    private ?string $r33_rubmat;
    private ?float $r33_ppatro;
    private ?string $r33_rubsau;
    private ?string $r33_basfer;
    private ?string $r33_basfet;
    private ?string $r33_rubaci;
    private ?float $r33_tinati;
    private ?int $r33_instit;
    private ?int $r33_codele;
    private ?int $r33_tipoafastamentosicom;
    private ?bool $r33_novocalculo;
    private ?string $r33_rubmat13;
    private ?string $r33_tiporegime;
    private ?float $r33_gilratajust;
    private ?float $r33_aliqsuplprev;
    private ?int $r33_codelesupl;

    public function __construct(
        ?int $anousu,
        ?int $mesusu,
        ?int $codtab,
        ?float $inic,
        ?float $fim,
        ?float $perc,
        ?float $deduzi,
        ?string $nome,
        ?string $tipo,
        ?string $rubmat,
        ?float $ppatro,
        ?string $rubsau,
        ?string $basfer,
        ?string $basfet,
        ?string $rubaci,
        ?float $tinati,
        ?int $instit,
        ?int $codele,
        ?int $tipoafastamentosicom,
        ?bool $novocalculo,
        ?string $rubmat13,
        ?string $tiporegime,
        ?float $gilratajust,
        ?float $aliqsuplprev,
        ?int $codelesupl
    ) {
        $this->r33_anousu = $anousu;
        $this->r33_mesusu = $mesusu;
        $this->r33_codtab = $codtab;
        $this->r33_inic = $inic;
        $this->r33_fim = $fim;
        $this->r33_perc = $perc;
        $this->r33_deduzi = $deduzi;
        $this->r33_nome = $nome;
        $this->r33_tipo = $tipo;
        $this->r33_rubmat = $rubmat;
        $this->r33_ppatro = $ppatro;
        $this->r33_rubsau = $rubsau;
        $this->r33_basfer = $basfer;
        $this->r33_basfet = $basfet;
        $this->r33_rubaci = $rubaci;
        $this->r33_tinati = $tinati;
        $this->r33_instit = $instit;
        $this->r33_codele = $codele;
        $this->r33_tipoafastamentosicom = $tipoafastamentosicom;
        $this->r33_novocalculo = $novocalculo;
        $this->r33_rubmat13 = $rubmat13;
        $this->r33_tiporegime = $tiporegime;
        $this->r33_gilratajust = $gilratajust;
        $this->r33_aliqsuplprev = $aliqsuplprev;
        $this->r33_codelesupl = $codelesupl;
    }

    public static function fromArray(array $dados)
    {
        return new self(
            (isset($dados['anousu']) && $dados['anousu'] !== '') ? (int)$dados['anousu'] : null, 
            (isset($dados['mesusu']) && $dados['mesusu'] !== '') ? (int)$dados['mesusu'] : null, 
            (isset($dados['codtab']) && $dados['codtab'] !== '') ? (int)$dados['codtab'] : null, 
            (isset($dados['inic']) && $dados['inic'] !== '') ? (float)$dados['inic'] : null, 
            (isset($dados['fim']) && $dados['fim'] !== '') ? (float)$dados['fim'] : null, 
            (isset($dados['perc']) && $dados['perc'] !== '') ? (float)$dados['perc'] : null, 
            (isset($dados['deduzi']) && $dados['deduzi'] !== '') ? (float)$dados['deduzi'] : null, 
            $dados['nome'] ?? null, 
            $dados['tipo'] ?? null, 
            $dados['rubmat'] ?? null, 
            (isset($dados['ppatro']) && $dados['ppatro'] !== '') ? (float)$dados['ppatro'] : null, 
            $dados['rubsau'] ?? null, 
            $dados['basfer'] ?? null, 
            $dados['basfet'] ?? null, 
            $dados['rubaci'] ?? null, 
            (isset($dados['tinati']) && $dados['tinati'] !== '') ? (float)$dados['tinati'] : null, 
            (isset($dados['instit']) && $dados['instit'] !== '') ? (int)$dados['instit'] : null, 
            (isset($dados['codele']) && $dados['codele'] !== '') ? (int)$dados['codele'] : null, 
            (isset($dados['tipoafastamentosicom']) && $dados['tipoafastamentosicom'] !== '') ? (int)$dados['tipoafastamentosicom'] : null, 
            $dados['novocalculo'] ?? null, 
            $dados['rubmat13'] ?? null, 
            $dados['tiporegime'] ?? null, 
            (isset($dados['gilratajust']) && $dados['gilratajust'] !== '') ? (float)$dados['gilratajust'] : null, 
            (isset($dados['aliqsuplprev']) && $dados['aliqsuplprev'] !== '') ? (float)$dados['aliqsuplprev'] : null, 
            (isset($dados['codelesupl']) && $dados['codelesupl'] !== '') ? (int)$dados['codelesupl'] : null 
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