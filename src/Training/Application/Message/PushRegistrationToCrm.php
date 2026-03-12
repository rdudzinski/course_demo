<?php

declare(strict_types=1);

namespace App\Training\Application\Message;

/**
 * Wiadomość o konieczności wysyłki danych rejestracyjnych do CRM.
 */
final readonly class PushRegistrationToCrm
{
    /**
     * @param int $outboxMessageId ID źródłowej wiadomości outbox.
     * @param int $trainingId ID szkolenia.
     * @param int $userId ID użytkownika.
     * @param string $email Adres e-mail użytkownika.
     */
    public function __construct(
        private int $outboxMessageId,
        private int $trainingId,
        private int $userId,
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

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
