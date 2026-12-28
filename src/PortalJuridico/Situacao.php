<?php

namespace PortalJuridico;

use Doctrine\ORM\Mapping as ORM;
use Override;

#[ORM\Entity]
class Situacao implements \JsonSerializable, \Stringable
{
    public const string EM_ANDAMENTO = 'Em andamento';
    public const string AGUARDANDO_ATO = 'Aguardando ato';
    public const string BAIXADOS = 'Baixados';

    public const array SITUACOES = [
        self::EM_ANDAMENTO,
        self::AGUARDANDO_ATO,
        self::BAIXADOS,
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
        ];
    }

    #[Override]
    public function __toString(): string
    {
        return $this->descricao;
    }
}
