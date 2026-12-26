<?php

namespace PortalJuridico;

use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinColumn;
use Doctrine\ORM\Mapping\ManyToOne;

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
    #[ORM\OneToMany(targetEntity: Movimentacao::class, mappedBy: 'processo', cascade: ['persist'])]
    public private(set) Collection $movimentacoes;

    /** @var Collection<int,ProcessoParte> */
    #[ORM\OneToMany(targetEntity: ProcessoParte::class, mappedBy: 'processo', cascade: ['persist'])]
    public private(set) Collection $processoPartes;

    public function __construct(
        #[ORM\Column(length: 30)]
        public private(set) string $numero,
        #[ORM\Column(type: Types::TEXT)]
        public private(set) string $descricao,
        #[ManyToOne(targetEntity: Classe::class)]
        #[JoinColumn(nullable: false)]
        public private(set) Classe $classe,
        #[ManyToOne(targetEntity: Assunto::class)]
        #[JoinColumn(nullable: false)]
        public private(set) Assunto $assunto,
        #[ManyToOne(targetEntity: Situacao::class)]
        #[JoinColumn(nullable: false)]
        public private(set) Situacao $situacao,
    ) {
        $this->dataDistribuicao = new DateTimeImmutable();
        $this->movimentacoes = new ArrayCollection();
        $this->processoPartes = new ArrayCollection();
    }

    public function addMovimentacao(Movimentacao $movimentacao): self
    {
        if (! $this->movimentacoes->contains($movimentacao)) {
            $this->movimentacoes->add($movimentacao);

            $this->setUltimaMovimentacao($movimentacao);
        }

        return $this;
    }

    private function setUltimaMovimentacao(Movimentacao $movimentacao): self
    {
        $this->dataUltimaMovimentacao = $movimentacao->dataMovimentacao;

        return $this;
    }

    public function vincularParte(Parte $parte, Polo $polo): self
    {
        return $this->addProcessoParte(new ProcessoParte(
            processo: $this,
            parte: $parte,
            polo: $polo,
        ));
    }

    private function addProcessoParte(ProcessoParte $processoParte): self
    {
        if (! $this->processoPartes->contains($processoParte)) {
            $this->processoPartes->add($processoParte);
        }

        return $this;
    }

    public function getUltimaMovimentacao(): ?Movimentacao
    {
        return $this->movimentacoes->last() ?: null;
    }

    public function getSituacaoBadge(): string
    {
        return match ($this->situacao->descricao) {
            'Em andamento' => 'andamento',
            'Aguardando ato' => 'aguardando',
            'Baixado' => 'baixado',
            'Suspenso' => 'suspenso',
            default => throw new \DomainException(
                'Situação sem badge definido: ' . $this->situacao->descricao,
            ),
        };
    }
}
