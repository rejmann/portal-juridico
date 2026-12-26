<?php

namespace PortalJuridico;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Override;
use PortalJuridico\Common\Booleano;
use PortalJuridico\Parte\CpfCnpj;

#[ORM\Entity]
class Parte implements \JsonSerializable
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

    /** @return mixed[] */
    #[Override]
    public function jsonSerialize(): array
    {
        return [
            'nome' => $this->nome,
        ];
    }
}
