<?php

namespace App\Controller\ApiController\Processos\Favoritos\Buscar;

use PortalJuridico\Processo\BuscarProcessosFavoritosDTO;
use PortalJuridico\Processo\BuscarProcessosFavoritosFeature;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    path: 'v1/processos/favoritos',
    methods: 'GET',
)]
class Controller extends AbstractController
{
    public function __invoke(
        #[MapQueryString]
        BuscarProcessosFavoritosDTO $dto,
        BuscarProcessosFavoritosFeature $feature,
    ): JsonResponse {
        return $this->json($feature->execute($dto));
    }
}
