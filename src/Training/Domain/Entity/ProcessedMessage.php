<?php

namespace App\Training\Domain\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Śledzi przetworzone wiadomości przez konkretnych konsumentów w celu zapewnienia idempotentności.
 */
#[ORM\Entity]
#[ORM\Table(name: 'processed_message')]
#[ORM\Index(name: 'idx_processed_message_processed_at', columns: ['processed_at'])]
class ProcessedMessage
{
    /**
     * @var string Nazwa konsumenta (np. 'crm.push_registration').
     */
    #[ORM\Id]
    #[ORM\Column(length: 120)]
    private string $consumer;

    /**
     * @var int ID wiadomości z outboxu.
     */
    #[ORM\Id]
    #[ORM\Column(name: 'message_id')]
    private int $messageId;

    /**
     * @var \DateTimeImmutable Data i godzina przetworzenia.
     */
    #[ORM\Column(name: 'processed_at', type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $processedAt;

    /**
     * Pobiera nazwę konsumenta.
     */
    public function getConsumer(): string
    {
        return $this->consumer;
    }

    /**
     * Ustawia nazwę konsumenta.
     */
    public function setConsumer(string $consumer): self
    {
        $this->consumer = $consumer;

        return $this;
    }

    /**
     * Pobiera ID wiadomości.
     */
    public function getMessageId(): int
    {
        return $this->messageId;
    }

    /**
     * Ustawia ID wiadomości.
     */
    public function setMessageId(int $messageId): self
    {
        $this->messageId = $messageId;

        return $this;
    }

    /**
     * Pobiera datę przetworzenia.
     */
    public function getProcessedAt(): \DateTimeImmutable
    {
        return $this->processedAt;
    }

    /**
     * Ustawia datę przetworzenia.
     */
    public function setProcessedAt(\DateTimeImmutable $processedAt): self
    {
        $this->processedAt = $processedAt;

        return $this;
    }
}
