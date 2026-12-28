<?php

namespace PortalJuridico;

use Doctrine\ORM\Mapping as ORM;
use Override;

#[ORM\Entity]
class Situacao implements \JsonSerializable, \Stringable
{
    public const string EM_ANDAMENTO = 'Em andamento';
    public const string AGUARDANDO_ATO = 'Aguardando ato';
    public const string BAIXADO = 'Baixados';

    public const array SITUACOES = [
        self::EM_ANDAMENTO,
        self::AGUARDANDO_ATO,
        self::BAIXADO,
    ];

    public const array BADGES = [
        self::EM_ANDAMENTO => 'andamento',
        self::AGUARDANDO_ATO => 'aguardando',
        self::BAIXADO => 'baixado',
    ];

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
        return self::BADGES[$this->descricao]
            ?? throw new \DomainException(
                'Situação sem badge definido: ' . $this->descricao,
            );
    }
}
