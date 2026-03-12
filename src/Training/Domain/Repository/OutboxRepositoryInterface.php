<?php

declare(strict_types=1);

namespace App\Training\Domain\Repository;

use App\Training\Domain\Entity\OutboxMessage;

/**
 * Interfejs repozytorium dla wiadomości outbox.
 */
interface OutboxRepositoryInterface
{
    /**
     * Zapisuje wiadomość w bazie danych.
     */
    public function save(OutboxMessage $message): void;

    /**
     * Pobiera paczkę nieopublikowanych jeszcze wiadomości.
     * 
     * @return list<OutboxMessage>
     */
    public function findUnpublishedBatch(int $limit = 100): array;

    /**
     * Oznacza wiadomość jako opublikowaną.
     */
    public function markPublished(OutboxMessage $message): void;
}
