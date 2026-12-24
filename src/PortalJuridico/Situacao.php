<?php

namespace PortalJuridico;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Situacao
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) int $id;

    public function __construct(
        #[ORM\Column(length: 50)]
        public private(set) string $descricao,
    ) {
    }
}
