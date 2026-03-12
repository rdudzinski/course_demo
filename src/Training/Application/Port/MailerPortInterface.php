<?php

declare(strict_types=1);

namespace App\Training\Application\Port;

/**
 * Interfejs portu do wysyłki e-maili.
 */
interface MailerPortInterface
{
    /**
     * Wysyła potwierdzenie zapisu na szkolenie.
     */
    public function sendRegistrationConfirmation(string $email, string $trainingTitle, \DateTimeImmutable $startsAt): void;
}
