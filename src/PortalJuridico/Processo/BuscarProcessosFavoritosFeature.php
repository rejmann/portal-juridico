<?php

namespace PortalJuridico\Processo;

use Doctrine\ORM\Tools\Pagination\Paginator;
use PortalJuridico\Processo;
use PortalJuridico\ProcessoRepository;

readonly class BuscarProcessosFavoritosFeature
{
    public function __construct(
        private ProcessoRepository $processoRepository,
    ) {
    }

    /** @return Paginator<Processo> */
    public function execute(BuscarProcessosFavoritosDTO $dto): Paginator
    {
        return $this->processoRepository->buscarFavoritos($dto->pagina);
    }
}
