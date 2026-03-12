<?php

declare(strict_types=1);

namespace App\Training\Domain\Exception;

/**
 * Wyjątek rzucany, gdy użytkownik jest już zapisany na dane szkolenie.
 */
final class DuplicateRegistrationException extends \DomainException
{
}
