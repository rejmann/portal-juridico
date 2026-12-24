<?php

namespace PortalJuridico;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinColumn;

#[ORM\Entity]
#[ORM\UniqueConstraint(columns: ['processo_id', 'parte_id', 'polo_id'])]
class ProcessoParte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) int $id;

    public function __construct(
        #[ORM\ManyToOne(targetEntity: Processo::class)]
        #[JoinColumn(nullable: false)]
        public private(set) Processo $processo,
        #[ORM\ManyToOne(targetEntity: Parte::class)]
        #[JoinColumn(nullable: false)]
        public private(set) Parte $parte,
        #[ORM\ManyToOne(targetEntity: Polo::class)]
        #[JoinColumn(nullable: false)]
        public private(set) Polo $polo,
    ) {
    }
}
