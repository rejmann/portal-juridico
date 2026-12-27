<?php

namespace PortalJuridico;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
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
    public function buscarTodos(): array
    {
        return $this->findAll();
    }

    /** @return Processo[] */
    public function buscarFavoritos(): array
    {
        return $this->findBy(['favorito' => true]);
    }

    public function buscarPorId(int $id): ?Processo
    {
        return $this->find($id);
    }

    public function buscarPorIdOuFalhar(int $id): Processo
    {
        return $this->buscarPorId($id)
            ?? throw ProcessoNaoEncontradoException::forId($id);
    }
}
