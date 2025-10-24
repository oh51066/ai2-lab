<?php

namespace App\Repository;

use App\Entity\Location;
use App\Entity\Measurement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class MeasurementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Measurement::class);
    }

    /**
     * @return Measurement[] Returns an array of Measurement objects
     */
    public function findByLocation(Location $location): array
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.location = :location')
            ->setParameter('location', $location)
            ->orderBy('m.date', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
