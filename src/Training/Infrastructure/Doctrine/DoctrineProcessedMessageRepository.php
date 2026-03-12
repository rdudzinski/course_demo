<?php

declare(strict_types=1);

namespace App\Training\Infrastructure\Doctrine;

use App\Training\Domain\Entity\ProcessedMessage;
use App\Training\Domain\Repository\ProcessedMessageRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Implementacja Doctrine dla śledzenia przetworzonych wiadomości.
 */
final readonly class DoctrineProcessedMessageRepository implements ProcessedMessageRepositoryInterface
{
    /**
     * @param EntityManagerInterface $entityManager Menedżer encji Doctrine.
     */
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /**
     * @throws \Doctrine\ORM\OptimisticLockException
     * @throws \Doctrine\ORM\Exception\ORMException
     */
    public function hasBeenProcessed(string $consumer, int $messageId): bool
    {
        return null !== $this->entityManager->find(ProcessedMessage::class, [
            'consumer' => $consumer,
            'messageId' => $messageId,
        ]);
    }

    public function markProcessed(string $consumer, int $messageId): void
    {
        $processedMessage = (new ProcessedMessage())
            ->setConsumer($consumer)
            ->setMessageId($messageId)
            ->setProcessedAt(new \DateTimeImmutable());

        $this->entityManager->persist($processedMessage);
        $this->entityManager->flush();
    }
}
