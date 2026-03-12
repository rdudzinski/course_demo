<?php

declare(strict_types=1);

namespace App\Training\Application\Port;

/**
 * Interfejs portu do integracji z systemem CRM.
 */
interface CrmPortInterface
{
    /**
     * Rejestruje uczestnika w zewnętrznym systemie CRM.
     */
    public function registerParticipant(int $trainingId, int $userId, string $email): void;
}
