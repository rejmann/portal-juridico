<?php

namespace PortalJuridico;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Classe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) int $id;

    public function __construct(
        #[ORM\Column(length: 100)]
        public private(set) string $descricao,
    ) {
    }
}
