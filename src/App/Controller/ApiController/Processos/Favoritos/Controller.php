<?php

namespace App\Controller\ApiController\Processos\Favoritos;

use PortalJuridico\Infra\ExceptionResponseFormatter;
use PortalJuridico\Processo\FavoritarProcessoFeature;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    path: 'v1/processos/{numero}/favoritos',
    methods: 'PUT',
)]
class Controller extends AbstractController
{
    public function __invoke(
        string $numero,
        FavoritarProcessoFeature $feature,
        ExceptionResponseFormatter $formatter,
    ): JsonResponse {
        try {
            return $this->json($feature->execute($numero));
        } catch (\Throwable $exception) {
            return $formatter->toJsonResponse($exception);
        }
    }
}
