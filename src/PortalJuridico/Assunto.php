<?php

namespace PortalJuridico;

use Doctrine\ORM\Mapping as ORM;
use Override;

#[ORM\Entity]
class Assunto implements \JsonSerializable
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

    /** @return mixed[] */
    #[Override]
    public function jsonSerialize(): array
    {
        return [
            'descricao' => $this->descricao,
        ];
    }
}
