<?php

namespace PortalJuridico;

use DateTimeImmutable;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinColumn;
use Doctrine\ORM\Mapping\ManyToOne;
use Override;

#[ORM\Entity]
class Processo implements \JsonSerializable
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
    #[ORM\OrderBy(['dataMovimentacao' => 'DESC'])]
    public private(set) Collection $movimentacoes;

    /** @var Collection<int,ProcessoParte> */
    #[ORM\OneToMany(targetEntity: ProcessoParte::class, mappedBy: 'processo', cascade: ['persist'])]
    #[ORM\OrderBy(['id' => 'ASC'])]
    public private(set) Collection $processoPartes;

    #[ORM\Column(options: ['default' => false])]
    public private(set) bool $favorito = false;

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

    /** @return Collection<int,Parte> */
    public function partes(): Collection
    {
        return $this->processoPartes
            ->map(fn (ProcessoParte $processoParte) => $processoParte->parte);
    }

    public function nomesPartes(): string
    {
        return implode(
            separator: ' × ',
            array: $this->partes()->map(fn (Parte $parte) => $parte->nome)->toArray(),
        );
    }

    public function ultimaMovimentacao(): ?Movimentacao
    {
        return $this->movimentacoes->findFirst(fn (int $_, Movimentacao $movimentacao) => (
            $this->dataUltimaMovimentacao == $movimentacao->dataMovimentacao
        ));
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

    public function vincularPartes(
        Parte $autor,
        Polo $poloAutor,
        Parte $reu,
        Polo $poloReu,
    ): self {
        $this->addProcessoParte(new ProcessoParte(
            processo: $this,
            parte: $autor,
            polo: $poloAutor,
        ));

        return $this->addProcessoParte(new ProcessoParte(
            processo: $this,
            parte: $reu,
            polo: $poloReu,
        ));
    }

    private function addProcessoParte(ProcessoParte $processoParte): self
    {
        if (! $this->processoPartes->contains($processoParte)) {
            $this->processoPartes->add($processoParte);
        }

        return $this;
    }

    public function favoritar(): self
    {
        $this->favorito = true;

        return $this;
    }

    public function desfavoritar(): self
    {
        $this->favorito = false;

        return $this;
    }

    /** @return mixed[] */
    #[Override]
    public function jsonSerialize(): array
    {
        return [
            'numero' => $this->numero,
            'favorito' => $this->favorito,
            'classe' => $this->classe,
            'partes' => $this->nomesPartes(),
            'situacao' => $this->situacao,
            'dataDistribuicao' => $this->dataDistribuicao->format(DateTimeInterface::ATOM),
            'movimentacoes' => $this->movimentacoes->toArray(),
        ];
    }
}
