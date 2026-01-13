<?php
namespace App\Services\Financeiro\Contabilidade;

use App\Repositories\Financeiro\Contabilidade\EmendasParlamentaresRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EmendasParlamentaresService
{
    /**
     * @var EmendasParlamentaresRepository
     */
    private EmendasParlamentaresRepository $repository;

    public function __construct()
    {
        $this->repository = new EmendasParlamentaresRepository();
    }

    public function salvar($dados)
    {
        return DB::transaction(function () use ($dados) {

            $dados->c04_instit = db_getsession('DB_instit');

            if (!empty($dados->c04_valoralocado)) {
                $dados->c04_valoralocado = str_replace(
                    ['.', ','],
                    ['', '.'],
                    $dados->c04_valoralocado
                );
            }
            $emenda = $this->repository->create($dados);    
            $this->salvarAnexos($dados, $emenda->id);

            return [
                'status' => 200,
                'message' => 'Emenda salva com sucesso',
                'data' => $emenda
            ];
        });
    }

    private function salvarAnexos($dados, $id)
    {
        $mapa = [
            'anexo_planotrabalho'           => 'plano_trabalho',
            'anexo_relatoriogestaorecursos' => 'relatorio_gestao',
        ];

        foreach ($mapa as $campo => $prefixo) {

            if (
                isset($_FILES[$campo]) &&
                $_FILES[$campo]['error'] === UPLOAD_ERR_OK
            ) {

                $extensao = pathinfo($_FILES[$campo]['name'], PATHINFO_EXTENSION);

                $nomeArquivo = sprintf(
                    '%s_%s.%s',
                    $prefixo,
                    time(),
                    $extensao
                );

                $diretorio = storage_path("app/emendas/{$id}");

                if (!is_dir($diretorio)) {
                    mkdir($diretorio, 0755, true);
                }

                move_uploaded_file(
                    $_FILES[$campo]['tmp_name'],
                    "{$diretorio}/{$nomeArquivo}"
                );
            }
        }
    }

    public function listar()
    {
        return $this->repository->all();
    }

}
?>