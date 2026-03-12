<?php

declare(strict_types=1);

namespace App\Training\Domain\Exception;

/**
 * Wyjątek rzucany, gdy szkolenie o danym identyfikatorze nie istnieje.
 */
final class TrainingNotFoundException extends \DomainException
{
}
