<?php

namespace PortalJuridico\Processo;

use Doctrine\ORM\Tools\Pagination\Paginator;
use PortalJuridico\Processo;

readonly class ProcessosEncontradosDTO
{
    /**
     * @param Paginator<Processo> $processos
     * @param array<string,int> $indicadores
     */
    public function __construct(
        public Paginator $processos,
        public array $indicadores,
    ) {
    }
}
