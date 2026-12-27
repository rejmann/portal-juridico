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

    public function execute(string $numero): Processo
    {
        $processo = $this->processoRepository->buscarPorNumeroOuFalhar($numero);

        if ($processo->favorito) {
            $processo->desfavoritar();
        } else {
            $processo->favoritar();
        }

        return $this->processoRepository->salvar($processo);
    }
}
