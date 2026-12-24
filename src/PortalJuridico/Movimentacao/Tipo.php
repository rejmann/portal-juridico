<?php

namespace PortalJuridico\Movimentacao;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'movimentacao_tipo')]
class Tipo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) int $id;

    public function __construct(
        #[ORM\Column(length: 200)]
        public private(set) string $descricao,
    ) {
    }
}
