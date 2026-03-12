<?php

declare(strict_types=1);

namespace App\Training\Domain\Exception;

/**
 * Wyjątek rzucany w przypadku tymczasowego błędu integracji.
 *
 * Ponowienia są wykonywane zgodnie z konfiguracją retry_strategy transportu
 * (np. max_retries), bez wymuszania nieskończonych prób.
 */
final class TransientIntegrationException extends \RuntimeException
{
}
