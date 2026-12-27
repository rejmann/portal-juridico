<?php

namespace App\Controller\Processos\Favoritos;

use App\Controller\Processos\Controller as HomeController;
use PortalJuridico\Processo\BuscarProcessosFavoritosFeature;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    path: 'processos/favoritos',
    name: 'processos_favoritos',
    methods: 'GET',
)]
class Controller extends AbstractController
{
    public function __invoke(
        BuscarProcessosFavoritosFeature $feature,
    ): Response {
        return $this->render(HomeController::INDEX_VIEW, [
            'processos' => $feature->execute(),
        ]);
    }
}
