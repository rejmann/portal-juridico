<?php

namespace PortalJuridico\Processo;

use PortalJuridico\ProcessoRepository;

readonly class BuscarProcessosFeature
{
    public function __construct(
        private ProcessoRepository $processoRepository,
    ) {
    }

    public function execute(BuscarProcessosDTO $dto): ProcessosEncontradosDTO
    {
        return new ProcessosEncontradosDTO(
            processos: $this->processoRepository->buscarFiltrado($dto),
            indicadores: $this->processoRepository->contarPorSituacao($dto),
        );
    }
}
