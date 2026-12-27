<?php

namespace PortalJuridico\Processo;

use PortalJuridico\Processo;
use PortalJuridico\ProcessoRepository;

readonly class BuscarProcessosFavoritosFeature
{
    public function __construct(
        private ProcessoRepository $processoRepository,
    ) {
    }

    /** @return Processo[] */
    public function execute(): array
    {
        return $this->processoRepository->buscarFavoritos();
    }
}
