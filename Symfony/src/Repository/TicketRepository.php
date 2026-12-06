<?php

namespace App\Repository;

use App\Entity\Ticket;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends MuseumRepository<Ticket>
 */
class TicketRepository extends MuseumRepository
{
    protected const FILTER_FIELDS = ['id', 'purchaseDate', 'price', 'ticketType'];
    protected const ASSOCIATION_FILTERS = ['visitorId' => 'visitor', 'exhibitionId' => 'exhibition'];

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Ticket::class);
    }
}
