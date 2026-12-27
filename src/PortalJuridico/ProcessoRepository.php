<?php

namespace PortalJuridico;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use PortalJuridico\Processo\BuscarProcessosDTO;
use PortalJuridico\Processo\Exceptions\ProcessoNaoEncontradoException;

/** @extends ServiceEntityRepository<Processo> */
class ProcessoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Processo::class);
    }

    public function salvar(Processo $processo, bool $flush = true): Processo
    {
        $this->getEntityManager()->persist($processo);
        if ($flush) {
            $this->flush();
        }

        return $processo;
    }

    public function flush(): void
    {
        $this->getEntityManager()->flush();
    }

    /** @return Processo[] */
    public function buscarFiltrado(BuscarProcessosDTO $dto): array
    {
        $query = $this->createQueryBuilder('processo');

        if ($dto->isOrdenarPorDistribuicao()) {
            $query->orderBy('processo.dataDistribuicao', 'DESC');
        } elseif ($dto->isOrdenarPorNumero()) {
            $query->orderBy('processo.numero', 'ASC');
        } else {
            $query->orderBy('processo.dataUltimaMovimentacao', 'DESC');
        }

        $query->addOrderBy('processo.id', 'ASC');

        if (null !== $dto->numeroProcesso) {
            $query
                ->andWhere('processo.numero LIKE :numeroProcesso')
                ->setParameter('numeroProcesso', '%' . $dto->numeroProcesso . '%');
        }

        if (null !== $dto->nomeParte) {
            $query
                ->distinct()
                ->join('processo.processoPartes', 'processoParte')
                ->join('processoParte.parte', 'parte')
                ->andWhere('parte.nome LIKE :nomeParte')
                ->setParameter('nomeParte', '%' . $dto->nomeParte . '%');
        }

        if (null !== $dto->situacao) {
            $query
                ->join('processo.situacao', 'situacao')
                ->andWhere('situacao.descricao = :situacao')
                ->setParameter('situacao', $dto->situacao);
        }

        /** @var Processo[] */
        return $query->getQuery()->getResult();
    }

    /** @return Processo[] */
    public function buscarFavoritos(): array
    {
        return $this->findBy(['favorito' => true]);
    }

    public function buscarPorNumero(string $numero): ?Processo
    {
        return $this->findOneBy(['numero' => $numero]);
    }

    public function buscarPorNumeroOuFalhar(string $numero): Processo
    {
        return $this->buscarPorNumero($numero)
            ?? throw new ProcessoNaoEncontradoException($numero);
    }
}
