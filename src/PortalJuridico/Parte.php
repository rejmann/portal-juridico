<?php

namespace PortalJuridico;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use PortalJuridico\Common\Booleano;
use PortalJuridico\Parte\CpfCnpj;

#[ORM\Entity]
class Parte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) int $id;

    public function __construct(
        #[ORM\Column]
        public private(set) string $nome,
        #[ORM\Embedded(class: CpfCnpj::class, columnPrefix: false)]
        public private(set) CpfCnpj $cpfCnpj,
        #[ORM\Column(enumType: Booleano::class, type: Types::INTEGER)]
        public private(set) Booleano $advogado,
    ) {
    }
}
