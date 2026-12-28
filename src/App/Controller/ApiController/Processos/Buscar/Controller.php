<?php

namespace App\Controller\ApiController\Processos\Buscar;

use PortalJuridico\Infra\ExceptionResponseFormatter;
use PortalJuridico\Processo\BuscarProcessosDTO;
use PortalJuridico\Processo\BuscarProcessosFeature;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    path: 'v1/processos',
    methods: 'GET',
)]
class Controller extends AbstractController
{
    public function __invoke(
        #[MapQueryString]
        BuscarProcessosDTO $dto,
        BuscarProcessosFeature $feature,
        ExceptionResponseFormatter $formatter,
    ): JsonResponse {
        try {
            return $this->json($feature->execute($dto));
        } catch (\Throwable $throwable) {
            return $formatter->toJsonResponse($throwable);
        }
    }
}
