<?php

namespace PortalJuridico\Processo\Exceptions;

use Doctrine\ORM\EntityNotFoundException;

class ProcessoNaoEncontradoException extends EntityNotFoundException
{
    public function __construct(string $numero)
    {
        parent::__construct(
            message: 'Processo ' . $numero . ' não encontrado',
            code: 404,
        );
    }
}
