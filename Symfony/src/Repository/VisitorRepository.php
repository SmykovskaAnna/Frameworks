<?php

namespace App\Repository;

use App\Entity\Visitor;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends MuseumRepository<Visitor>
 */
class VisitorRepository extends MuseumRepository
{
    protected const FILTER_FIELDS = ['id', 'firstName', 'lastName', 'email'];

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Visitor::class);
    }
}
