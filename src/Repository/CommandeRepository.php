<?php

namespace App\Repository;

use App\Entity\Client;
use App\Entity\Commande;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Commande> */
class CommandeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Commande::class);
    }

    /** @return list<Commande> */
    public function findPourClient(Client $client): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.lignes', 'l')->addSelect('l')
            ->andWhere('c.client = :client')
            ->setParameter('client', $client)
            ->orderBy('c.creeLe', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findUnePourClient(Client $client, string $reference): ?Commande
    {
        return $this->findOneBy(['client' => $client, 'reference' => $reference]);
    }
}
