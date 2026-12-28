<?php

namespace App\Controller\ApiController\Processos\Buscar\Detalhes;

use App\Serializar\Normalizer\Processo\ProcessoNormalizer;
use PortalJuridico\Infra\ExceptionResponseFormatter;
use PortalJuridico\Processo\BuscarProcessoFeature;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    path: 'v1/processos/{numeroProcesso}/detalhes',
    methods: 'GET',
)]
class Controller extends AbstractController
{
    public function __invoke(
        string $numeroProcesso,
        BuscarProcessoFeature $feature,
        ExceptionResponseFormatter $formatter,
    ): JsonResponse {
        try {
            return $this->json(
                $feature->execute($numeroProcesso),
                context: [
                    ProcessoNormalizer::CONTEXT_DETALHADO => true,
                ],
            );
        } catch (\Throwable $thorwable) {
            return $formatter->toJsonResponse($thorwable);
        }
    }
}
