<?php

declare(strict_types=1);

namespace App\Training\Application\Handler;

use App\Training\Application\Command\RegisterForTrainingCommand;
use App\Training\Application\Port\TransactionPortInterface;
use App\Training\Domain\Entity\OutboxMessage;
use App\Training\Domain\Entity\TrainingRegistration;
use App\Training\Domain\Exception\DuplicateRegistrationException;
use App\Training\Domain\Exception\TrainingFullException;
use App\Training\Domain\Exception\TrainingNotFoundException;
use App\Training\Domain\Repository\OutboxRepositoryInterface;
use App\Training\Domain\Repository\RegistrationRepositoryInterface;
use App\Training\Domain\Repository\TrainingRepositoryInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Obsługuje proces zapisu użytkownika na szkolenie.
 */
#[AsMessageHandler]
final readonly class SendForTrainingHandler
{
    public function __construct(
        private TransactionPortInterface $transactionManager,
        private TrainingRepositoryInterface $trainingRepository,
        private RegistrationRepositoryInterface $registrationRepository,
        private OutboxRepositoryInterface $outboxRepository,
        private LoggerInterface $logger,
    ) {
    }

    /**
     * Wykonuje logikę zapisu na szkolenie.
     * 
     * @throws \Throwable Jeśli wystąpi nieoczekiwany błąd podczas transakcji.
     */
    public function __invoke(RegisterForTrainingCommand $command): void
    {
        $this->logger->info(\sprintf(
            'Rozpoczęcie zapisu na szkolenie [trainingId: %d, userId: %d, email: %s]',
            $command->trainingId,
            $command->userId,
            $command->email,
        ));

        $this->transactionManager->begin();

        try {
            $training = $this->trainingRepository->getByIdForInsert($command->trainingId);

            if (null === $training) {
                throw new TrainingNotFoundException(\sprintf('Szkolenie "%d" nie istnieje.', $command->trainingId));
            }

            try {
                $training->reserveSeat();
            } catch (TrainingFullException $exception) {
                $this->logger->warning(\sprintf('Brak miejsc na szkolenie [trainingId: %d]', $command->trainingId));
                throw $exception;
            }

            if ($this->registrationRepository->existsForUserAndTraining($command->userId, $command->trainingId)) {
                $this->logger->warning(\sprintf('Duplikat zapisu [userId: %d, trainingId: %d]', $command->userId, $command->trainingId));
                throw new DuplicateRegistrationException('Użytkownik jest już zapisany na to szkolenie.');
            }

            $registration = (new TrainingRegistration())
                ->setTraining($training)
                ->setUserId($command->userId)
                ->setEmail($command->email)
                ->setRegisteredAt(new \DateTimeImmutable());

            $this->registrationRepository->save($registration);

            $outboxMessage = (new OutboxMessage())
                ->setType('training.registration.created')
                ->setPayload([
                    'trainingId' => $command->trainingId,
                    'userId' => $command->userId,
                    'email' => $command->email,
                    'registeredAt' => $registration->getRegisteredAt()->format(\DateTimeInterface::ATOM),
                ])
                ->setOccurredAt(new \DateTimeImmutable());

            $this->outboxRepository->save($outboxMessage);
            $this->transactionManager->commit();

            $this->logger->info(\sprintf(
                'Udany zapis na szkolenie [trainingId: %d, userId: %d]',
                $command->trainingId,
                $command->userId,
            ));

        } catch (\Throwable $exception) {

            $this->transactionManager->rollBack();
            throw $exception;
        }
    }
}
