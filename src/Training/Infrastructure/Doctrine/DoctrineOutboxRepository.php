<?php

declare(strict_types=1);

namespace App\Training\Infrastructure\Doctrine;

use App\Training\Domain\Entity\OutboxMessage;
use App\Training\Domain\Repository\OutboxRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Implementacja Doctrine dla repozytorium outbox.
 */
final readonly class DoctrineOutboxRepository implements OutboxRepositoryInterface
{
    /**
     * @param EntityManagerInterface $entityManager Menedżer encji Doctrine.
     */
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function save(OutboxMessage $message): void
    {
        $this->entityManager->persist($message);
        $this->entityManager->flush();
    }

    public function findUnpublishedBatch(int $limit = 100): array
    {
        return $this->entityManager->createQueryBuilder()
            ->select('m')
            ->from(OutboxMessage::class, 'm')
            ->andWhere('m.publishedAt IS NULL')
            ->orderBy('m.occurredAt', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function markPublished(OutboxMessage $message): void
    {
        $message->setPublishedAt(new \DateTimeImmutable());
        $this->entityManager->flush();
    }
}
