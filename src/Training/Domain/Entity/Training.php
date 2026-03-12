<?php

namespace App\Training\Domain\Entity;

use App\Training\Domain\Exception\TrainingClosedException;
use App\Training\Domain\Exception\TrainingFullException;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Reprezentuje szkolenie w systemie.
 */
#[ORM\Entity]
#[ORM\Table(name: 'training')]
#[ORM\Index(name: 'idx_training_starts_at', columns: ['starts_at'])]
#[ORM\Index(name: 'idx_training_title', columns: ['title'])]
class Training
{
    /**
     * @var int|null Unikalny identyfikator szkolenia.
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var string Tytuł szkolenia.
     */
    #[ORM\Column(length: 255)]
    private string $title;

    /**
     * @var \DateTimeImmutable Data i godzina rozpoczęcia szkolenia.
     */
    #[ORM\Column(name: 'starts_at', type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $startsAt;

    /**
     * @var int Limit miejsc na szkoleniu.
     */
    #[ORM\Column]
    private int $capacity;

    /**
     * @var int Liczba osób już zapisanych.
     */
    #[ORM\Column(name: 'registered_count')]
    private int $registeredCount = 0;

    /** @var Collection<int, TrainingRegistration> */
    #[ORM\OneToMany(targetEntity: TrainingRegistration::class, mappedBy: 'training')]
    private Collection $registrations;

    public function __construct()
    {
        $this->registrations = new ArrayCollection();
    }

    /**
     * Pobiera ID szkolenia.
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Pobiera tytuł szkolenia.
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Ustawia tytuł szkolenia.
     */
    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    /**
     * Pobiera datę rozpoczęcia.
     */
    public function getStartsAt(): \DateTimeImmutable
    {
        return $this->startsAt;
    }

    /**
     * Ustawia datę rozpoczęcia.
     */
    public function setStartsAt(\DateTimeImmutable $startsAt): self
    {
        $this->startsAt = $startsAt;

        return $this;
    }

    /**
     * Pobiera limit miejsc.
     */
    public function getCapacity(): int
    {
        return $this->capacity;
    }

    /**
     * Ustawia limit miejsc.
     */
    public function setCapacity(int $capacity): self
    {
        $this->capacity = $capacity;

        return $this;
    }

    /**
     * Pobiera liczbę zapisanych osób.
     */
    public function getRegisteredCount(): int
    {
        return $this->registeredCount;
    }

    /**
     * Ustawia liczbę zapisanych osób.
     */
    public function setRegisteredCount(int $registeredCount): self
    {
        $this->registeredCount = $registeredCount;

        return $this;
    }

    /**
     * Sprawdza, czy zapisy na szkolenie są jeszcze otwarte.
     * 
     * @throws TrainingClosedException Jeśli szkolenie już się rozpoczęło lub zakończyło.
     */
    public function assertRegistrationOpen(?\DateTimeImmutable $now = null): void
    {
        $now ??= new \DateTimeImmutable();
        if ($this->startsAt <= $now) {
            throw new TrainingClosedException('Zapisy na to szkolenie są już zamknięte.');
        }
    }

    /**
     * Rezerwuje miejsce na szkoleniu.
     * 
     * @throws TrainingClosedException Jeśli zapisy są zamknięte.
     * @throws TrainingFullException Jeśli brak wolnych miejsc.
     */
    public function reserveSeat(?\DateTimeImmutable $now = null): void
    {
        $this->assertRegistrationOpen($now);

        if ($this->registeredCount >= $this->capacity) {
            throw new TrainingFullException('Szkolenie osiągnęło już maksymalną liczbę uczestników.');
        }

        ++$this->registeredCount;
    }

    /** @return Collection<int, TrainingRegistration> */
    public function getRegistrations(): Collection
    {
        return $this->registrations;
    }
}
