<?php

namespace App\Repository;

use App\Entity\ExhibitionExhibit;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends MuseumRepository<ExhibitionExhibit>
 */
class ExhibitionExhibitRepository extends MuseumRepository
{
    protected const FILTER_FIELDS = ['id', 'displayOrder'];
    protected const ASSOCIATION_FILTERS = ['exhibitionId' => 'exhibition', 'exhibitId' => 'exhibit'];

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ExhibitionExhibit::class);
    }
}
