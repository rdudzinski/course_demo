<?php

namespace App\Training\Domain\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reprezentuje wiadomość w tabeli outbox, przeznaczoną do asynchronicznej publikacji.
 */
#[ORM\Entity]
#[ORM\Table(name: 'outbox_message')]
#[ORM\Index(name: 'idx_outbox_message_type', columns: ['type'])]
#[ORM\Index(name: 'idx_outbox_message_occurred_at', columns: ['occurred_at'])]
#[ORM\Index(name: 'idx_outbox_message_published_at', columns: ['published_at'])]
class OutboxMessage
{
    /**
     * @var int|null Unikalny identyfikator wiadomości.
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var string Typ zdarzenia (np. 'training.registration.created').
     */
    #[ORM\Column(length: 50)]
    private string $type;

    /** @var array<string, mixed> */
    #[ORM\Column(type: Types::JSON, options: ['jsonb' => true])]
    private array $payload = [];

    /**
     * @var \DateTimeImmutable Data i godzina wystąpienia zdarzenia.
     */
    #[ORM\Column(name: 'occurred_at', type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $occurredAt;

    /**
     * @var \DateTimeImmutable|null Data i godzina opublikowania wiadomości.
     */
    #[ORM\Column(name: 'published_at', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $publishedAt = null;

    /**
     * @var int Liczba prób publikacji.
     */
    #[ORM\Column(options: ['default' => 0])]
    private int $attempts = 0;

    /**
     * Pobiera ID wiadomości.
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Pobiera typ wiadomości.
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * Ustawia typ wiadomości.
     */
    public function setType(string $type): self
    {
        $this->type = $type;

        return $this;
    }

    /** @return array<string, mixed> */
    public function getPayload(): array
    {
        return $this->payload;
    }

    /** @param array<string, mixed> $payload */
    public function setPayload(array $payload): self
    {
        $this->payload = $payload;

        return $this;
    }

    /**
     * Pobiera datę wystąpienia zdarzenia.
     */
    public function getOccurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }

    /**
     * Ustawia datę wystąpienia zdarzenia.
     */
    public function setOccurredAt(\DateTimeImmutable $occurredAt): self
    {
        $this->occurredAt = $occurredAt;

        return $this;
    }

    /**
     * Pobiera datę publikacji.
     */
    public function getPublishedAt(): ?\DateTimeImmutable
    {
        return $this->publishedAt;
    }

    /**
     * Ustawia datę publikacji.
     */
    public function setPublishedAt(?\DateTimeImmutable $publishedAt): self
    {
        $this->publishedAt = $publishedAt;

        return $this;
    }

    /**
     * Pobiera liczbę prób.
     */
    public function getAttempts(): int
    {
        return $this->attempts;
    }

    /**
     * Ustawia liczbę prób.
     */
    public function setAttempts(int $attempts): self
    {
        $this->attempts = $attempts;

        return $this;
    }
}
