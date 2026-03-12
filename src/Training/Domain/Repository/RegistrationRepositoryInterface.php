<?php

declare(strict_types=1);

namespace App\Training\Domain\Repository;

use App\Training\Domain\Entity\TrainingRegistration;

/**
 * Interfejs repozytorium dla zapisów na szkolenia.
 */
interface RegistrationRepositoryInterface
{
    /**
     * Sprawdza, czy dany użytkownik jest już zapisany na konkretne szkolenie.
     */
    public function existsForUserAndTraining(int $userId, int $trainingId): bool;

    /**
     * Zapisuje nową rejestrację.
     */
    public function save(TrainingRegistration $registration): void;
}
