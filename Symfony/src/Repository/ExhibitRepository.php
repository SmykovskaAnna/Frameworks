<?php

namespace App\Repository;

use App\Entity\Exhibit;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends MuseumRepository<Exhibit>
 */
class ExhibitRepository extends MuseumRepository
{
    protected const FILTER_FIELDS = ['id', 'name', 'description', 'author', 'creationDate'];

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Exhibit::class);
    }
}
