<?php

declare(strict_types=1);

namespace App\Training\Application\Handler;

use App\Training\Application\Message\SendRegistrationConfirmation;
use App\Training\Application\Port\MailerPortInterface;
use App\Training\Domain\Exception\PermanentIntegrationException;
use App\Training\Domain\Repository\ProcessedMessageRepositoryInterface;
use App\Training\Domain\Repository\TrainingRepositoryInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Obsługuje wysyłkę e-maila potwierdzającego zapis na szkolenie.
 */
#[AsMessageHandler]
final readonly class SendRegistrationConfirmationHandler
{
    private const string CONSUMER = 'mailer.send_registration_confirmation';

    public function __construct(
        private TrainingRepositoryInterface $trainingRepository,
        private MailerPortInterface $mailer,
        private ProcessedMessageRepositoryInterface $processedMessageRepository,
        private LoggerInterface $logger,
    ) {
    }

    /**
     * Wysyła potwierdzenie mailem, sprawdzając uprzednio idempotentność.
     */
    public function __invoke(SendRegistrationConfirmation $message): void
    {
        if ($this->processedMessageRepository->hasBeenProcessed(self::CONSUMER, $message->getOutboxMessageId())) {
            return;
        }

        $training = $this->trainingRepository->getById($message->getTrainingId());

        if (null === $training) {
            $this->logger->error(\sprintf('Błąd wysyłki maila [trainingId: %d, email: %s, error: Szkolenie nie istnieje]', $message->getTrainingId(), $message->getEmail()));
            throw new PermanentIntegrationException(\sprintf('Szkolenie "%d" nie istnieje.', $message->getTrainingId()));
        }

        try {
            $this->mailer->sendRegistrationConfirmation(
                $message->getEmail(),
                $training->getTitle(),
                $training->getStartsAt(),
            );

            $this->processedMessageRepository->markProcessed(self::CONSUMER, $message->getOutboxMessageId());

            $this->logger->info(\sprintf(
                'Sukces wysyłki maila [trainingId: %d, email: %s]',
                $message->getTrainingId(),
                $message->getEmail(),
            ));
        } catch (\Throwable $exception) {
            $this->logger->error(\sprintf(
                'Błąd wysyłki maila [trainingId: %d, email: %s, error: %s]',
                $message->getTrainingId(),
                $message->getEmail(),
                $exception->getMessage(),
            ));

            throw $exception;
        }
    }
}
