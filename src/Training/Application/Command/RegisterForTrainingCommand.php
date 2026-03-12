<?php

declare(strict_types=1);

namespace App\Training\Application\Command;

/**
 * Komenda do zapisu użytkownika na szkolenie.
 */
final readonly class RegisterForTrainingCommand
{
    /**
     * @param int $trainingId ID szkolenia.
     * @param int $userId ID użytkownika.
     * @param string $email Adres e-mail do potwierdzenia.
     */
    public function __construct(
        public int $trainingId,
        public int $userId,
        public string $email,
    ) {
    }
}
