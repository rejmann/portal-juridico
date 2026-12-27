<?php

namespace App\Controller\ApiController\Processos\Favoritos;

use PortalJuridico\Processo\AtualizarProcessoFavoritoFeature;
use PortalJuridico\Processo\Exceptions\ProcessoNaoEncontradoException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    path: 'v1/processos/{id}/favoritos',
    methods: 'PUT',
)]
class Controller extends AbstractController
{
    public function __invoke(
        int $id,
        AtualizarProcessoFavoritoFeature $feature,
    ): JsonResponse {
        if ($id <= 0) {
            throw ProcessoNaoEncontradoException::forZero();
        }

        $processo = $feature->execute($id);

        return $this->json($processo);
    }
}
