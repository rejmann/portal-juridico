<?php

namespace PortalJuridico\Processo\Exceptions;

use Doctrine\ORM\EntityNotFoundException;

class ProcessoNaoEncontradoException extends EntityNotFoundException
{
    public static function forId(int $processoId): self
    {
        return new self(
            message: 'Processo #' . $processoId . ' não encontrado',
            code: 404,
        );
    }

    public static function forZero(): self
    {
        return new self(
            message: 'Processo não encontrado',
            code: 404,
        );
    }
}
