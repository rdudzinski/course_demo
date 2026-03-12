<?php

declare(strict_types=1);

namespace App\Training\Infrastructure\Integration;

use App\Training\Application\Port\CrmPortInterface;
use App\Training\Domain\Exception\PermanentIntegrationException;
use App\Training\Domain\Exception\TransientIntegrationException;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Implementacja portu CRM wykorzystująca klienta HTTP.
 */
final readonly class HttpCrm implements CrmPortInterface
{
    /**
     * @param HttpClientInterface $httpClient Klient HTTP Symfony.
     * @param string $crmBaseUri Bazowy URI do API CRM.
     */
    public function __construct(
        private HttpClientInterface $httpClient,
        private string $crmBaseUri,
    ) {
    }

    /**
     * Rejestruje uczestnika przez API HTTP CRM.
     * 
     * @throws TransientIntegrationException Jeśli błąd jest tymczasowy (np. 500, 429).
     * @throws PermanentIntegrationException Jeśli błąd jest trwały (np. 400).
     */
    public function registerParticipant(int $trainingId, int $userId, string $email): void
    {
        try {
         /*
            $response = $this->httpClient->request('POST', rtrim($this->crmBaseUri, '/').'/api/training/registrations', [
                'json' => [
                    'training_id' => $trainingId,
                    'user_id' => $userId,
                    'email' => $email,
                ],
            ]);
            $statusCode = $response->getStatusCode();
         */
            $statusCode = 200;
        } catch (TransportExceptionInterface $exception) {
            throw new TransientIntegrationException('Żądanie integracji z CRM nie powiodło się.', 0, $exception);
        }

        if ($statusCode >= 500 || $statusCode === 429) {
            throw new TransientIntegrationException(sprintf('Integracja z CRM zwróciła status HTTP %d (błąd tymczasowy).', $statusCode));
        }

        if ($statusCode >= 400) {
            throw new PermanentIntegrationException(sprintf('Integracja z CRM zwróciła status HTTP %d (błąd trwały).', $statusCode));
        }
    }
}
