<?php

declare(strict_types=1);

namespace App\Training\Domain\Exception;

/**
 * Wyjątek rzucany, gdy na szkoleniu nie ma już wolnych miejsc.
 */
final class TrainingFullException extends \DomainException
{
}
