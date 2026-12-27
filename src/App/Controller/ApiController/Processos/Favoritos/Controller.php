<?php

namespace App\Controller\ApiController\Processos\Favoritos;

use PortalJuridico\Processo\AtualizarProcessoFavoritoFeature;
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
        AtualizarProcessoFavoritoFeature $feature,
    ): JsonResponse {
        $processo = $feature->execute($numero);

        return $this->json($processo);
    }
}
