<?php

declare(strict_types=1);

namespace App\Training\Application\Handler;

use App\Training\Application\Message\PushRegistrationToCrm;
use App\Training\Application\Port\CrmPortInterface;
use App\Training\Domain\Repository\ProcessedMessageRepositoryInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Obsługuje wysyłkę danych uczestnika do systemu CRM.
 */
#[AsMessageHandler]
final readonly class PushRegistrationToCrmHandler
{
    private const string CONSUMER = 'crm.push_registration';

    public function __construct(
        private CrmPortInterface $crmPort,
        private ProcessedMessageRepositoryInterface $processedMessageRepository,
        private LoggerInterface $logger,
    ) {
    }

    /**
     * Przesyła dane do CRM, zapewniając idempotentność.
     *
     * @throws \Throwable
     */
    public function __invoke(PushRegistrationToCrm $message): void
    {
        if ($this->processedMessageRepository->hasBeenProcessed(self::CONSUMER, $message->getOutboxMessageId())) {
            return;
        }

        try {
            $this->crmPort->registerParticipant(
                $message->getTrainingId(),
                $message->getUserId(),
                $message->getEmail(),
            );

            $this->processedMessageRepository->markProcessed(self::CONSUMER, $message->getOutboxMessageId());

            $this->logger->info(\sprintf(
                'Sukces wysyłki do CRM [trainingId: %d, userId: %d]',
                $message->getTrainingId(),
                $message->getUserId(),
            ));
        } catch (\Throwable $exception) {
            $this->logger->error(\sprintf(
                'Błąd wysyłki do CRM [trainingId: %d, userId: %d, error: %s]',
                $message->getTrainingId(),
                $message->getUserId(),
                $exception->getMessage(),
            ));

            throw $exception;
        }
    }
}
