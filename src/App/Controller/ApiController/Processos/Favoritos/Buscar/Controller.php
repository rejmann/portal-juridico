<?php

namespace App\Controller\ApiController\Processos\Favoritos\Buscar;

use PortalJuridico\Processo\BuscarProcessosFavoritosFeature;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    path: 'v1/processos/favoritos',
    methods: 'GET',
)]
class Controller extends AbstractController
{
    public function __invoke(
        BuscarProcessosFavoritosFeature $feature,
    ): JsonResponse {
        return $this->json($feature->execute());
    }
}
