<?php

namespace App\Controller\Processos;

use PortalJuridico\Situacao;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/processos', name: 'processos', methods: 'GET')]
#[Route(path: '/processos/favoritos', name: 'processos_favoritos', methods: 'GET')]
class Controller extends AbstractController
{
    public function __invoke(): Response
    {
        return $this->render('home/index.html.twig', [
            'situacoes' => Situacao::SITUACOES,
            'badges' => Situacao::BADGES,
        ]);
    }
}
