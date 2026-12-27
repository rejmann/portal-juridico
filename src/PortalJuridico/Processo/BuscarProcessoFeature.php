<?php

namespace PortalJuridico\Processo;

use PortalJuridico\Processo;
use PortalJuridico\ProcessoRepository;

readonly class BuscarProcessoFeature
{
    public function __construct(
        private ProcessoRepository $processoRepository,
    ) {
    }

    public function execute(string $numeroProcesso): Processo
    {
        return $this->processoRepository
            ->buscarPorNumeroOuFalhar($numeroProcesso);
    }
}
