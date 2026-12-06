<?php

namespace App\Repository;

use App\Entity\Exhibition;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends MuseumRepository<Exhibition>
 */
class ExhibitionRepository extends MuseumRepository
{
    protected const FILTER_FIELDS = ['id', 'name', 'description', 'startDate', 'endDate'];

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Exhibition::class);
    }
}
