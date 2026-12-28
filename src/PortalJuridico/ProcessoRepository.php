<?php

namespace PortalJuridico;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;
use PortalJuridico\Common\PaginatorBuilderTrait;
use PortalJuridico\Processo\BuscarProcessosDTO;
use PortalJuridico\Processo\Exceptions\ProcessoNaoEncontradoException;

/** @extends ServiceEntityRepository<Processo> */
class ProcessoRepository extends ServiceEntityRepository
{
    /** @use PaginatorBuilderTrait<Processo> */
    use PaginatorBuilderTrait;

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

    /** @return Paginator<Processo> */
    public function buscarFiltrado(BuscarProcessosDTO $dto): Paginator
    {
        $query = $this->filtrar($dto);

        if ($dto->isOrdenarPorDistribuicao()) {
            $query->orderBy('processo.dataDistribuicao', 'DESC');
        } elseif ($dto->isOrdenarPorNumero()) {
            $query->orderBy('processo.numero', 'ASC');
        } else {
            $query->orderBy('processo.dataUltimaMovimentacao', 'DESC');
        }

        $query->addOrderBy('processo.id', 'ASC');

        return $this->queryPaginator($query, $dto->pagina);
    }

    /** @return array<string,int> */
    public function contarPorSituacao(BuscarProcessosDTO $dto): array
    {
        /** @var array<array{descricao: string, total: int|string}> $contagens */
        $contagens = $this->filtrar($dto)
            ->select('situacao.descricao', 'COUNT(DISTINCT processo.id) AS total')
            ->distinct(false)
            ->groupBy('situacao.descricao')
            ->getQuery()
            ->getArrayResult();

        $totais = array_column($contagens, column_key: 'total', index_key: 'descricao');

        $indicadores = [];

        foreach (Situacao::BADGES as $descricao => $badge) {
            $indicadores[$badge] = (int) ($totais[$descricao] ?? 0);
        }

        return $indicadores;
    }

    private function filtrar(BuscarProcessosDTO $dto): QueryBuilder
    {
        $query = $this->createQueryBuilder('processo')
            ->join('processo.situacao', 'situacao');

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
                ->andWhere('situacao.descricao = :situacao')
                ->setParameter('situacao', $dto->situacao);
        }

        return $query;
    }

    /** @return Paginator<Processo> */
    public function buscarFavoritos(int $pagina): Paginator
    {
        $query = $this->createQueryBuilder('processo')
            ->andWhere('processo.favorito = true')
            ->orderBy('processo.id', 'ASC');

        return $this->queryPaginator($query, $pagina);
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
