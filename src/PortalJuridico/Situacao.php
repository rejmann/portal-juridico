<?php

namespace PortalJuridico;

use Doctrine\ORM\Mapping as ORM;
use Override;

#[ORM\Entity]
class Situacao implements \JsonSerializable, \Stringable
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

    /** @return mixed[] */
    #[Override]
    public function jsonSerialize(): array
    {
        return [
            'descricao' => $this->descricao,
            'badge' => $this->badge(),
        ];
    }

    #[Override]
    public function __toString(): string
    {
        return $this->descricao;
    }

    public function badge(): string
    {
        return match ($this->descricao) {
            'Em andamento' => 'andamento',
            'Aguardando ato' => 'aguardando',
            'Baixado' => 'baixado',
            'Suspenso' => 'suspenso',
            default => throw new \DomainException(
                'Situação sem badge definido: ' . $this->descricao,
            ),
        };
    }
}
