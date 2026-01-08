<?php

namespace App\Repository;

use App\Entity\Meubles;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class MeublesRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Meubles::class);
    }

    public function recherche($critere)
    {
        return $this->createQueryBuilder('m')
            ->where('m.nom LIKE :critere')
            ->orWhere('m.description LIKE :critere')
            ->setParameter('critere', '%'.$critere.'%')
            ->getQuery()
            ->getResult();
    }
}