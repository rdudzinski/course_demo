<?php

declare(strict_types=1);

namespace App\Training\Application\Message;

/**
 * Wiadomość o konieczności wysyłki potwierdzenia zapisu mailem.
 */
final readonly class SendRegistrationConfirmation
{
    /**
     * @param int $outboxMessageId ID źródłowej wiadomości outbox.
     * @param int $trainingId ID szkolenia.
     * @param string $email Adres e-mail odbiorcy.
     */
    public function __construct(
        private int $outboxMessageId,
        private int $trainingId,
        private string $email,
    ) {
    }

    public function getOutboxMessageId(): int
    {
        return $this->outboxMessageId;
    }

    public function getTrainingId(): int
    {
        return $this->trainingId;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
