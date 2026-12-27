<?php

namespace App\Controller\Processos;

use PortalJuridico\Processo\BuscarProcessosFeature;
use PortalJuridico\Situacao;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/processos', name: 'processos', methods: 'GET')]
class Controller extends AbstractController
{
    public const string INDEX_VIEW = 'home/index.html.twig';

    public function __invoke(
        BuscarProcessosFeature $feature,
    ): Response {
        return $this->render(self::INDEX_VIEW, [
            'processos' => $feature->execute(),
            'situacoes' => Situacao::SITUACOES,
        ]);
    }
}
