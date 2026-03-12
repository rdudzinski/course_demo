<?php

declare(strict_types=1);

namespace App\Training\Application\Port;

/**
 * Interfejs portu do zarządzania transakcjami bazodanowymi.
 */
interface TransactionPortInterface
{
    /**
     * Rozpoczyna transakcję.
     */
    public function begin(): void;

    /**
     * Zatwierdza transakcję.
     */
    public function commit(): void;

    /**
     * Wycofuje transakcję.
     */
    public function rollBack(): void;
}
