<?php

declare(strict_types=1);

namespace App\Training\Infrastructure\Console;

use App\Training\Application\Message\PushRegistrationToCrm;
use App\Training\Application\Message\SendRegistrationConfirmation;
use App\Training\Domain\Entity\OutboxMessage;
use App\Training\Domain\Repository\OutboxRepositoryInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Psr\Log\LoggerInterface;

/**
 * Komenda konsolowa do publikowania nieopublikowanych wiadomości z tabeli outbox.
 */
#[AsCommand(
    name: 'app:training:outbox:publish',
    description: 'Publikuje nieopublikowane wiadomości z tabeli outbox do transportu Messengera',
)]
final class PublishOutboxConsoleCommand extends Command
{
    /**
     * @param OutboxRepositoryInterface $outboxRepository Repozytorium outbox.
     * @param MessageBusInterface $messageBus Szyna wiadomości Symfony.
     * @param LoggerInterface $logger Logger PSR.
     */
    public function __construct(
        private readonly OutboxRepositoryInterface $outboxRepository,
        private readonly MessageBusInterface $messageBus,
        private readonly LoggerInterface $logger,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('limit', null, InputOption::VALUE_REQUIRED, 'Maksymalna liczba rekordów outbox na jedno uruchomienie', '100');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $limit = (int) $input->getOption('limit');

        if ($limit <= 0) {
            $output->writeln('<error>Opcja — limit musi być większa od 0.</error>');

            return Command::INVALID;
        }

        $batch = $this->outboxRepository->findUnpublishedBatch($limit);

        if ([] === $batch) {
            $output->writeln('<info>Nie znaleziono nieopublikowanych wiadomości outbox.</info>');

            return Command::SUCCESS;
        }

        $published = 0;
        $failed = 0;

        foreach ($batch as $outboxMessage) {
            try {
                $this->logger->info(\sprintf(
                    'Publikacja wiadomości outbox [id: %s, type: %s]',
                    (string) $outboxMessage->getId(),
                    $outboxMessage->getType(),
                ));

                foreach ($this->mapToMessages($outboxMessage) as $message) {
                    $this->messageBus->dispatch($message);
                }

                $this->outboxRepository->markPublished($outboxMessage);
                ++$published;
            } catch (\Throwable $exception) {
                ++$failed;
                $this->logger->error(\sprintf(
                    'Błąd publikacji wiadomości outbox [id: %s, error: %s]',
                    (string) $outboxMessage->getId(),
                    $exception->getMessage(),
                ));
                $output->writeln(\sprintf(
                    '<error>Wiadomość outbox o id %s nie powiodła się: %s</error>',
                    (string) $outboxMessage->getId(),
                    $exception->getMessage(),
                ));
            }
        }

        $output->writeln(\sprintf(
            '<info>Opublikowano: %d, niepowodzeń: %d, łącznie: %d</info>',
            $published,
            $failed,
            \count($batch),
        ));

        return $failed > 0 ? Command::FAILURE : Command::SUCCESS;
    }

    /**
     * Mapuje wiadomość outbox na konkretne wiadomości aplikacji/zdarzenia.
     * 
     * @return array<int, object>
     */
    private function mapToMessages(OutboxMessage $outboxMessage): array
    {
        return match ($outboxMessage->getType()) {
            'training.registration.created' => $this->mapTrainingRegistrationCreated($outboxMessage),
            default => throw new \RuntimeException(\sprintf('Nieobsługiwany typ outbox "%s".', $outboxMessage->getType())),
        };
    }

    /**
     * Mapuje zdarzenie utworzenia rejestracji na wiadomości integracyjne (CRM, Mailer).
     * 
     * @return array{0: PushRegistrationToCrm, 1: SendRegistrationConfirmation}
     */
    private function mapTrainingRegistrationCreated(OutboxMessage $outboxMessage): array
    {
        $outboxMessageId = $outboxMessage->getId();

        if (null === $outboxMessageId) {
            throw new \RuntimeException('Brak identyfikatora wiadomości outbox.');
        }

        $payload = $outboxMessage->getPayload();
        $trainingId = (int) ($payload['trainingId'] ?? 0);
        $userId = (int) ($payload['userId'] ?? 0);
        $email = (string) ($payload['email'] ?? '');

        return [
            new PushRegistrationToCrm($outboxMessageId, $trainingId, $userId, $email),
            new SendRegistrationConfirmation($outboxMessageId, $trainingId, $email),
        ];
    }

}
