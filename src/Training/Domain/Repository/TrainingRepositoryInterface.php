<?php

declare(strict_types=1);

namespace App\Training\Domain\Repository;

use App\Training\Domain\Entity\Training;

/**
 * Interfejs repozytorium dla szkoleń.
 */
interface TrainingRepositoryInterface
{
    /**
     * Pobiera szkolenie po jego ID.
     */
    public function getById(int $id): ?Training;

    /**
     * Pobiera szkolenie po jego ID z blokadą do zapisu.
     */
    public function getByIdForInsert(int $id): ?Training;

    /**
     * Zapisuje lub aktualizuje szkolenie.
     */
    public function save(Training $training): void;
}
