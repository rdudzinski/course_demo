<?php

declare(strict_types=1);

namespace App\Training\Domain\Repository;

/**
 * Interfejs repozytorium do śledzenia przetworzonych wiadomości.
 */
interface ProcessedMessageRepositoryInterface
{
    /**
     * Sprawdza, czy dana wiadomość została już przetworzona przez konsumenta.
     */
    public function hasBeenProcessed(string $consumer, int $messageId): bool;

    /**
     * Oznacza wiadomość jako przetworzoną przez konsumenta.
     */
    public function markProcessed(string $consumer, int $messageId): void;
}
