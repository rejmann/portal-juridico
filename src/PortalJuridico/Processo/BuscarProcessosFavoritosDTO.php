<?php

namespace PortalJuridico\Processo;

use Symfony\Component\Validator\Constraints\Positive;

readonly class BuscarProcessosFavoritosDTO
{
    public function __construct(
        #[Positive(message: 'A página deve ser maior que zero.')]
        public int $pagina = 1,
    ) {
    }
}
