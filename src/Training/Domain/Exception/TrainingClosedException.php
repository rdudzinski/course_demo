<?php

declare(strict_types=1);

namespace App\Training\Domain\Exception;

/**
 * Wyjątek rzucany, gdy zapisy na szkolenie zostały już zamknięte.
 */
final class TrainingClosedException extends \DomainException
{
}
