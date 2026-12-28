<?php

namespace PortalJuridico\Common;

use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Tools\Pagination\Paginator;

/** @template T of object */
trait PaginatorBuilderTrait
{
    private const int ITENS_POR_PAGINA = 10;

    /** @return Paginator<T> */
    private function queryPaginator(QueryBuilder $query, int $pagina): Paginator
    {
        /** @var Paginator<T> $paginator */
        $paginator = new Paginator($query, fetchJoinCollection: false);

        $totalPaginas = max(1, (int) ceil(count($paginator) / self::ITENS_POR_PAGINA));
        $pagina = max(1, min($pagina, $totalPaginas));

        $paginator->getQuery()
            ->setFirstResult(($pagina - 1) * self::ITENS_POR_PAGINA)
            ->setMaxResults(self::ITENS_POR_PAGINA);

        return $paginator;
    }
}
