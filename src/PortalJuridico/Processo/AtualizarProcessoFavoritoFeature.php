<?php

namespace PortalJuridico\Processo;

use PortalJuridico\Processo;
use PortalJuridico\ProcessoRepository;

readonly class AtualizarProcessoFavoritoFeature
{
    public function __construct(
        private ProcessoRepository $processoRepository,
    ) {
    }

    public function execute(int $processoId): Processo
    {
        $processo = $this->processoRepository->buscarPorIdOuFalhar($processoId);

        if ($processo->favorito) {
            $processo->desfavoritar();
        } else {
            $processo->favoritar();
        }

        return $this->processoRepository->salvar($processo);
    }
}
