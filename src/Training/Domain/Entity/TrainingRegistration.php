<?php

namespace App\Training\Domain\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reprezentuje zapis konkretnego użytkownika na szkolenie.
 */
#[ORM\Entity]
#[ORM\Table(name: 'training_registration')]
#[ORM\UniqueConstraint(name: 'uniq_training_registration_training_user', columns: ['training_id', 'user_id'])]
#[ORM\Index(name: 'idx_training_registration_email', columns: ['email'])]
#[ORM\Index(name: 'idx_training_registration_registered_at', columns: ['registered_at'])]
#[ORM\Index(name: 'idx_training_registration_training_registered_at', columns: ['training_id', 'registered_at'])]
class TrainingRegistration
{
    /**
     * @var int|null Unikalny identyfikator zapisu.
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var Training|null Szkolenie, na które dokonano zapisu.
     */
    #[ORM\ManyToOne(targetEntity: Training::class, inversedBy: 'registrations')]
    #[ORM\JoinColumn(name: 'training_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?Training $training = null;

    /**
     * @var int ID użytkownika.
     */
    #[ORM\Column(name: 'user_id')]
    private int $userId;

    /**
     * @var string Adres e-mail użytkownika.
     */
    #[ORM\Column(length: 180)]
    private string $email;

    /**
     * @var \DateTimeImmutable Data i godzina dokonania zapisu.
     */
    #[ORM\Column(name: 'registered_at', type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $registeredAt;

    /**
     * Pobiera ID zapisu.
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Pobiera obiekt szkolenia.
     */
    public function getTraining(): ?Training
    {
        return $this->training;
    }

    /**
     * Ustawia obiekt szkolenia.
     */
    public function setTraining(Training $training): self
    {
        $this->training = $training;

        return $this;
    }

    /**
     * Pobiera ID użytkownika.
     */
    public function getUserId(): int
    {
        return $this->userId;
    }

    /**
     * Ustawia ID użytkownika.
     */
    public function setUserId(int $userId): self
    {
        $this->userId = $userId;

        return $this;
    }

    /**
     * Pobiera adres e-mail.
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * Ustawia adres e-mail.
     */
    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Pobiera datę zapisu.
     */
    public function getRegisteredAt(): \DateTimeImmutable
    {
        return $this->registeredAt;
    }

    /**
     * Ustawia datę zapisu.
     */
    public function setRegisteredAt(\DateTimeImmutable $registeredAt): self
    {
        $this->registeredAt = $registeredAt;

        return $this;
    }
}
