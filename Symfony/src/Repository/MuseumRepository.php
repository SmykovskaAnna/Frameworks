<?php

namespace App\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @template T of object
 * @extends ServiceEntityRepository<T>
 */
abstract class MuseumRepository extends ServiceEntityRepository
{
    /** @var list<string> */
    protected const FILTER_FIELDS = [];

    /** @var array<string, string> */
    protected const ASSOCIATION_FILTERS = [];

    /**
     * @param array<string, mixed> $filters
     * @return array{items: list<T>, total: int}
     */
    public function findPage(array $filters, int $page, int $itemsPerPage): array
    {
        $query = $this->createQueryBuilder('record');

        foreach (static::FILTER_FIELDS as $field) {
            $value = $filters[$field] ?? null;
            if (is_string($value) && $value !== '') {
                $query->andWhere(sprintf('record.%s LIKE :%s', $field, $field))
                    ->setParameter($field, '%'.$value.'%');
            }
        }

        foreach (static::ASSOCIATION_FILTERS as $field => $association) {
            $value = $filters[$field] ?? null;
            if (is_string($value) && $value !== '') {
                $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if ($id === false) {
                    return ['items' => [], 'total' => 0];
                }

                $query->andWhere(sprintf('IDENTITY(record.%s) = :%s', $association, $field))
                    ->setParameter($field, $id);
            }
        }

        $total = (int) (clone $query)->select('COUNT(record.id)')->getQuery()->getSingleScalarResult();
        if ($page > (int) ceil($total / $itemsPerPage)) {
            return ['items' => [], 'total' => $total];
        }

        $items = $query->orderBy('record.id', 'ASC')
            ->setFirstResult(($page - 1) * $itemsPerPage)
            ->setMaxResults($itemsPerPage)
            ->getQuery()
            ->getResult();

        return ['items' => $items, 'total' => $total];
    }

    /** @param T $entity */
    public function save(object $entity): void
    {
        $manager = $this->getEntityManager();
        $manager->persist($entity);
        $manager->flush();
    }

    /** @param T $entity */
    public function delete(object $entity): void
    {
        $manager = $this->getEntityManager();
        $manager->remove($entity);
        $manager->flush();
    }
}
