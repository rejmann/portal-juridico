<?php

namespace PortalJuridico;

use DateTimeImmutable;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\ManyToOne;
use Override;
use PortalJuridico\Movimentacao\Tipo;

#[ORM\Entity]
class Movimentacao implements \JsonSerializable
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) int $id;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    public private(set) DateTimeImmutable $dataMovimentacao;

    public function __construct(
        #[ManyToOne(targetEntity: Processo::class, inversedBy: 'movimentacoes')]
        #[ORM\JoinColumn(nullable: false)]
        public private(set) Processo $processo,
        #[ORM\Column(type: Types::TEXT)]
        public private(set) string $descricao,
        #[ORM\ManyToOne(targetEntity: Tipo::class)]
        #[ORM\JoinColumn(nullable: false)]
        public private(set) Tipo $tipo,
    ) {
        $this->dataMovimentacao = new DateTimeImmutable();
    }

    /** @return mixed[] */
    #[Override]
    public function jsonSerialize(): array
    {
        return [
            'descricao' => $this->descricao,
            'tipo' => $this->tipo,
            'dataMovimentacao' => $this->dataMovimentacao->format(DateTimeInterface::ATOM),
        ];
    }
}
