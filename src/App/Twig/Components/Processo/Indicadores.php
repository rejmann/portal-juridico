<?php

namespace App\Twig\Components\Processo;

use PortalJuridico\Situacao;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class Indicadores
{
    /** @return mixed[] */
    public function getIndicadores(): array
    {
        return [
            [
                'label' => 'Processos',
                'tipo' => 'total',
                'icon' => 'bi:folder2',
            ],
            [
                'label' => Situacao::EM_ANDAMENTO,
                'tipo' => 'andamento',
                'icon' => 'bi:arrow-repeat',
            ],
            [
                'label' => Situacao::AGUARDANDO_ATO,
                'tipo' => 'aguardando',
                'icon' => 'bi:hourglass-split',
            ],
            [
                'label' => Situacao::BAIXADOS,
                'tipo' => 'baixado',
                'icon' => 'bi:check-circle',
            ],
        ];
    }
}
