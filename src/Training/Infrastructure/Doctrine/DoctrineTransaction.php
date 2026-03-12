<?php

declare(strict_types=1);

namespace App\Training\Infrastructure\Doctrine;

use App\Training\Application\Port\TransactionPortInterface;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Implementacja Doctrine dla obsługi transakcji.
 */
final readonly class DoctrineTransaction implements TransactionPortInterface
{
    /**
     * @param EntityManagerInterface $entityManager Menedżer encji Doctrine.
     */
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function begin(): void
    {
        $this->entityManager->beginTransaction();
    }

    public function commit(): void
    {
        $connection = $this->entityManager->getConnection();
        if (!$connection->isTransactionActive()) {
            return;
        }

        $this->entityManager->flush();
        $this->entityManager->commit();
    }

    public function rollBack(): void
    {
        $connection = $this->entityManager->getConnection();
        if (!$connection->isTransactionActive()) {
            return;
        }

        $this->entityManager->rollback();
    }
}
