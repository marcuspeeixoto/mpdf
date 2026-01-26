<?php
namespace App\Services\Financeiro\Contabilidade;

use App\Repositories\Financeiro\Contabilidade\EmendasParlamentaresRepository;
use App\Repositories\Financeiro\Contabilidade\EmendasParlamentaresRecebimentosRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EmendasParlamentaresService
{
    /**
     * @var EmendasParlamentaresRepository
     */
    private EmendasParlamentaresRepository $repository;

    /**
     * @var EmendasParlamentaresRecebimentosRepository
     */
    private EmendasParlamentaresRecebimentosRepository $recebimentosRepository;

    public function __construct()
    {
        $this->repository = new EmendasParlamentaresRepository();
         $this->recebimentosRepository = new EmendasParlamentaresRecebimentosRepository();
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

            if (!empty($_FILES['c04_planotrabalho'] && $_FILES['c04_planotrabalho']['error'] === UPLOAD_ERR_OK)) {

                $oid = $this->salvarOidArquivo($_FILES['c04_planotrabalho']);

                $dados->c04_planotrabalho = $oid;
                $dados->c04_planotrabalho_nome = $_FILES['c04_planotrabalho']['name'];
            }

            if (!empty($_FILES['c04_relatoriogestaorecursos']) && $_FILES['c04_relatoriogestaorecursos']['error'] === UPLOAD_ERR_OK) {

                $oid = $this->salvarOidArquivo($_FILES['c04_relatoriogestaorecursos']);

                $dados->c04_relatoriogestaorecursos = $oid;
                $dados->c04_relatoriogestaorecursos_nome = $_FILES['c04_relatoriogestaorecursos']['name'];
            }

            $emenda = $this->repository->create($dados);    

            $c04_codigo = $emenda->getOriginalContent()[0]['c04_codigo'];
            if ($dados->recebimentos) {
                 $this->recebimentosRepository->salvarOuAtualizar(
                    $c04_codigo,
                    $dados->recebimentos,
                    db_getsession('DB_instit')
                );
            }
            $recebimentos = $this->recebimentosRepository->buscarPorEmenda($c04_codigo);

            return [
                'status' => 200,
                'message' => 'Emenda salva com sucesso',
                'data' => $emenda,
                'recebimentos' => $recebimentos
            ];
        });
    }

    public function atualizar($dados)
    {
    
        return DB::transaction(function () use ($dados) {

            if (!empty($_FILES['c04_planotrabalho'])&& $_FILES['c04_planotrabalho']['error'] === UPLOAD_ERR_OK) {
                 
                $oid = $this->salvarOidArquivo($_FILES['c04_planotrabalho']);

                $dados->c04_planotrabalho = $oid;
                $dados->c04_planotrabalho_nome = $_FILES['c04_planotrabalho']['name'];
                $dados->remover_plano = 0;
            }

            if (!empty($_FILES['c04_relatoriogestaorecursos']) && $_FILES['c04_relatoriogestaorecursos']['error'] === UPLOAD_ERR_OK) {

                $oid = $this->salvarOidArquivo($_FILES['c04_relatoriogestaorecursos']);

                $dados->c04_relatoriogestaorecursos = $oid;
                $dados->c04_relatoriogestaorecursos_nome = $_FILES['c04_relatoriogestaorecursos']['name'];
                $dados->remover_relatorio = 0;
            }
            
            $emenda = $this->repository->update($dados);
            
            if ($dados->recebimentos) {
                 $this->recebimentosRepository->salvarOuAtualizar(
                    $dados->codigo,
                    $dados->recebimentos,
                    db_getsession('DB_instit')
                );
            }

            $recebimentos = $this->recebimentosRepository->buscarPorEmenda($dados->codigo);
            
            return [
                'status' => 200,
                'message' => 'Emenda salva com sucesso',
                'data' => $emenda,
                'recebimentos' => $recebimentos
            ];
        });
    }

    public function delete($codigo) {
        $this->recebimentosRepository->excluirPorEmenda($codigo); 

        return $this->repository->delete($codigo);
    }

    public function formatarValorFormulario($valor)
    {
        if ($valor === null || $valor === '') {
            return '';
        }

        return number_format((float) $valor, 2, ',', '.');
    }

    private function salvarOidArquivo(array $file)
    {
        $conn = DB::connection()->getPdo();

        // cria o large object
        $oid = $conn->pgsqlLOBCreate();

        // abre para escrita
        $stream = $conn->pgsqlLOBOpen($oid, 'w');

        fwrite($stream, file_get_contents($file['tmp_name']));
        fclose($stream);

        return $oid;
    }

    public function listar($search = null,array $orderable = [],int $limit = 30,int $offset = 1,$codigo = null,$esfera = null,$tipoemenda = null,$parlamentar = null,$identificacao = null) 
    {
        return $this->repository->listar(
            $search,
            $orderable,
            $limit,
            $offset,
            $codigo,
            $esfera,
            $tipoemenda,
            $parlamentar,
            $identificacao
        );
    }

    public function buscar($codigo = null) 
    {
        return $this->repository->buscar($codigo);
    }

    public function buscarPorEmenda($codigo = null) 
    {
        return $this->recebimentosRepository->buscarPorEmenda($codigo);
    }

    public function getMimeByExtension($filename)
    {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        switch ($ext) {
            case 'pdf':
                return 'application/pdf';

            case 'doc':
                return 'application/msword';

            case 'docx':
                return 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';

            case 'xls':
                return 'application/vnd.ms-excel';

            case 'xlsx':
                return 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

            default:
                return 'application/octet-stream';
        }
    }



}
?>