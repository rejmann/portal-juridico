<?php

namespace App\Twig\Components;

use PortalJuridico\Situacao;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class SituacaoSelect
{
    public string $id = 'situacao';

    public ?string $valor = null;

    /** @return string[] */
    public function getSituacoes(): array
    {
        return Situacao::SITUACOES;
    }
}
