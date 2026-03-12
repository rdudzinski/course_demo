<?php

declare(strict_types=1);

namespace App\Training\Infrastructure\Doctrine;

use App\Training\Domain\Entity\Training;
use App\Training\Domain\Repository\TrainingRepositoryInterface;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Implementacja Doctrine dla repozytorium szkoleń.
 */
final readonly class DoctrineTrainingRepository implements TrainingRepositoryInterface
{
    /**
     * @param EntityManagerInterface $entityManager Menedżer encji Doctrine.
     */
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /**
     * @throws \Doctrine\ORM\Exception\ORMException
     */
    public function getById(int $id): ?Training
    {
        return $this->entityManager->find(Training::class, $id);
    }

    /**
     * @throws \Doctrine\ORM\Exception\ORMException
     */
    public function getByIdForInsert(int $id): ?Training
    {
        return $this->entityManager->createQueryBuilder()
            ->select('t')
            ->from(Training::class, 't')
            ->andWhere('t.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->setLockMode(LockMode::PESSIMISTIC_WRITE)
            ->getOneOrNullResult();
    }

    public function save(Training $training): void
    {
        $this->entityManager->persist($training);
        $this->entityManager->flush();
    }
}
