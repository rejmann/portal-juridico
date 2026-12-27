<?php

namespace App\Controller\Home;

use PortalJuridico\Processo\BuscarProcessosFeature;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/', name: 'app_home', methods: 'GET')]
class Controller extends AbstractController
{
    public function __invoke(
        BuscarProcessosFeature $feature,
    ): Response {
        return $this->render('home/index.html.twig', [
            'processos' => $feature->execute(),
        ]);
    }
}
