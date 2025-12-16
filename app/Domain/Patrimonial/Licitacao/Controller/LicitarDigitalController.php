<?php

namespace App\Domain\Patrimonial\Licitacao\Controller;

use App\Domain\Patrimonial\Licitacao\Services\LicitarDigitalEnvioService;
use App\Domain\Patrimonial\Licitacao\Services\LicitarDigitalRecebimentoService;
use App\Http\Controllers\Controller;
use App\Models\Patrimonial\Licitacao\LicLicitaParam;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Mockery\Exception;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class LicitarDigitalController extends Controller
{
    /**
     * @var LicitarDigitalEnvioService
     */
    private LicitarDigitalEnvioService $licitarEnvioService;
    /**
     * @var LicitarDigitalRecebimentoService
     */
    private LicitarDigitalRecebimentoService $licitarRecebimentoService;

    /**
     * @param LicitarDigitalEnvioService $licitarEnvioService
     */
    public function __construct(
        LicitarDigitalEnvioService       $licitarEnvioService,
        LicitarDigitalRecebimentoService $licitarRecebimentoService)
    {
        $this->licitarEnvioService = $licitarEnvioService;
        $this->licitarRecebimentoService = $licitarRecebimentoService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws \Exception
     */
    public function envioLicitar(Request $request): JsonResponse
    {
        $response = $this->licitarEnvioService->envioLicitar($request);
        return response()->json($response, 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws \Exception
     */
    public function resultadoLicitar(Request $request): JsonResponse
    {
        $response = $this->licitarRecebimentoService->resultadoLicitar($request);
        return response()->json($response, 200);
    }

    /**
     * @return int|mixed|null
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    /**
     * Obtém o parâmetro de plataforma eletrônica da instituição
     *
     * @return int|null
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws \Exception
     */
    public function getParam(): ?int
    {
        $instit = session()->get('DB_instit');

        $param = LicLicitaParam::where('l12_instit', $instit)->first();

        if (!$param) {
            throw new Exception('Parâmetros não encontrados para a instituição');
        }

        return $param->l12_plataformaeletronica;
    }
}
