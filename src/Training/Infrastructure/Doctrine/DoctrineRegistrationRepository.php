<?php

declare(strict_types=1);

namespace App\Training\Infrastructure\Doctrine;

use App\Training\Domain\Entity\TrainingRegistration;
use App\Training\Domain\Repository\RegistrationRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Implementacja Doctrine dla zapisów na szkolenia.
 */
final readonly class DoctrineRegistrationRepository implements RegistrationRepositoryInterface
{
    /**
     * @param EntityManagerInterface $entityManager Menedżer encji Doctrine.
     */
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function existsForUserAndTraining(int $userId, int $trainingId): bool
    {
        $count = (int) $this->entityManager->createQueryBuilder()
            ->select('COUNT(r.id)')
            ->from(TrainingRegistration::class, 'r')
            ->andWhere('IDENTITY(r.training) = :trainingId')
            ->andWhere('r.userId = :userId')
            ->setParameter('trainingId', $trainingId)
            ->setParameter('userId', $userId)
            ->getQuery()
            ->getSingleScalarResult();

        return $count > 0;
    }

    public function save(TrainingRegistration $registration): void
    {
        $this->entityManager->persist($registration);
        $this->entityManager->flush();
    }
}
