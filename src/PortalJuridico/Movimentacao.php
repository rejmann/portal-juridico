<?php

namespace PortalJuridico;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\ManyToOne;
use PortalJuridico\Movimentacao\Tipo;

#[ORM\Entity]
class Movimentacao
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) int $id;

    public function __construct(
        #[ManyToOne(targetEntity: Processo::class, inversedBy: 'movimentacoes')]
        #[ORM\JoinColumn(nullable: false)]
        public private(set) Processo $processo,
        #[ORM\Column(type: Types::TEXT)]
        public private(set) string $descricao,
        #[ORM\ManyToOne(targetEntity: Tipo::class)]
        #[ORM\JoinColumn(nullable: false)]
        public private(set) Tipo $tipo,
    ) {
    }
}
