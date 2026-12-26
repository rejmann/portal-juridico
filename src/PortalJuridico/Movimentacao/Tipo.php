<?php

namespace PortalJuridico\Movimentacao;

use Doctrine\ORM\Mapping as ORM;
use Override;

#[ORM\Entity]
#[ORM\Table(name: 'movimentacao_tipo')]
class Tipo implements \JsonSerializable, \Stringable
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

    #[Override]
    public function __toString(): string
    {
        return $this->descricao;
    }
}
