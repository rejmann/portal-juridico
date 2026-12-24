<?php

namespace PortalJuridico;

use DateTimeImmutable;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Processo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) int $id;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    public private(set) DateTimeImmutable $dataDistribuicao;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    public private(set) DateTimeImmutable $dataUltimaMovimentacao;

    /** @var Collection<int,Movimentacao> */
    #[ORM\OneToMany(targetEntity: Movimentacao::class, mappedBy: 'processo')]
    public private(set) Collection $movimentacoes;

    public function __construct(
        #[ORM\Column(length: 30)]
        public private(set) string $numero,
        #[ORM\Column(length: 200)]
        public private(set) string $descricao,
    ) {
        $this->dataDistribuicao = new DateTimeImmutable();
    }
}
