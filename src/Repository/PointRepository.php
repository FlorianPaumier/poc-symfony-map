<?php

namespace App\Repository;

use App\Entity\Point;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Point>
 */
class PointRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Point::class);
    }

    /**
     * Returns one page of points as GeoJSON geometries.
     *
     * @return list<array{id: int, geometry: string}>
     */
    public function findPageAsGeoJson(int $limit, int $offset): array
    {
        $table = $this->getClassMetadata()->getTableName();

        $sql = sprintf(
            'SELECT id, ST_AsGeoJSON(geometry) AS geometry FROM %s ORDER BY id LIMIT :limit OFFSET :offset',
            $table
        );

        $connection = $this->getEntityManager()->getConnection();

        return $connection->fetchAllAssociative($sql, [
            'limit' => $limit,
            'offset' => $offset,
        ], [
            'limit' => \Doctrine\DBAL\ParameterType::INTEGER,
            'offset' => \Doctrine\DBAL\ParameterType::INTEGER,
        ]);
    }
}
