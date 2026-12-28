<?php

namespace App\Twig\Components;

use PortalJuridico\Situacao;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class Badge
{
    public string $situacao;

    public function getVariante(): string
    {
        return match ($this->situacao) {
            Situacao::EM_ANDAMENTO => 'andamento',
            Situacao::AGUARDANDO_ATO => 'aguardando',
            Situacao::BAIXADOS => 'baixado',
            default => throw new \DomainException('Situação sem badge definido: ' . $this->situacao),
        };
    }
}
