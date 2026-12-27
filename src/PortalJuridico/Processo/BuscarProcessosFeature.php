<?php

namespace PortalJuridico\Processo;

use PortalJuridico\Processo;
use PortalJuridico\ProcessoRepository;

readonly class BuscarProcessosFeature
{
    public function __construct(
        private ProcessoRepository $processoRepository,
    ) {
    }

    /** @return Processo[] */
    public function execute(BuscarProcessosDTO $dto = new BuscarProcessosDTO()): array
    {
        return $this->processoRepository->buscarFiltrado($dto);
    }
}
