<?php

namespace PortalJuridico;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Processo> */
class ProcessoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Processo::class);
    }

    /** @return Processo[] */
    public function buscarTodos(): array
    {
        return $this->findAll();
    }

    /** @return Processo[] */
    public function buscarFavoritos(): array
    {
        return $this->findBy(['favorito' => true]);
    }
}
