<?php

declare(strict_types=1);

namespace App\Training\Domain\Exception;

use Symfony\Component\Messenger\Exception\UnrecoverableExceptionInterface;

/**
 * Wyjątek rzucany w przypadku trwałego błędu integracji, którego nie należy ponawiać.
 */
final class PermanentIntegrationException extends \RuntimeException implements UnrecoverableExceptionInterface
{
}
