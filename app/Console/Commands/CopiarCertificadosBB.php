<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CopiarCertificadosBB extends Command
{
    protected $signature = 'certificados:copiar-bb';
    protected $description = 'Garante que os certificados da API do BB estejam atualizados com base na validade';

    public function handle(): int
    {
        $certificados = [
            'api_bb_com_br',
            'oauth_bb_com_br',
        ];

        $sourceDir = resource_path('certificados/bb');
        $targetDir = storage_path('app/certificados/bb');

        File::ensureDirectoryExists($targetDir);

        foreach ($certificados as $nome) {
            $destino = "{$targetDir}/{$nome}.pem";

            $origem = $this->encontrarOrigem($sourceDir, $nome);
            if (!$origem) {
                $this->error("❌ Certificado '{$nome}' não encontrado em {$sourceDir}");
                continue;
            }

            $origemValidade = $this->getCertExpiryDate($origem);
            if (!$origemValidade) {
                $this->error("❌ Não foi possível ler a validade de {$origem}");
                continue;
            }

            if (File::exists($destino)) {
                $destinoValidade = $this->getCertExpiryDate($destino);
                if (!$destinoValidade || $destinoValidade < $origemValidade) {
                    $this->warn("↪️ Atualizando {$nome}: nova validade detectada.");
                    File::copy($origem, $destino);
                } else {
                    $this->info("✅ {$nome}.pem já está atualizado.");
                    continue;
                }
            } else {
                $this->info("📄 Copiando novo certificado: {$nome}");
                File::copy($origem, $destino);
            }

            $this->info("✅ {$nome}.pem atualizado em: storage/app/certificados/");
        }

        return Command::SUCCESS;
    }

    private function encontrarOrigem(string $dir, string $nome): ?string
    {
        $exts = ['pem', 'crt', 'cer'];
        foreach ($exts as $ext) {
            $path = "{$dir}/{$nome}.{$ext}";
            if (File::exists($path)) {
                return $path;
            }
        }
        return null;
    }

    private function getCertExpiryDate(string $path): ?\DateTime
    {
        $output = shell_exec("openssl x509 -enddate -noout -in {$path} 2>/dev/null");

        if (!$output || !str_contains($output, 'notAfter=')) {
            return null;
        }

        $data = trim(str_replace('notAfter=', '', $output));

        return \DateTime::createFromFormat('M d H:i:s Y T', $data) ?: null;
    }
}
