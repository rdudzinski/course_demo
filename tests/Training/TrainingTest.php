<?php

namespace App\Tests\Training;

use App\Training\Application\Command\RegisterForTrainingCommand;
use App\Training\Application\Handler\SendForTrainingHandler;
use App\Training\Application\Handler\PushRegistrationToCrmHandler;
use App\Training\Application\Message\PushRegistrationToCrm;
use App\Training\Application\Port\CrmPortInterface;
use App\Training\Application\Port\TransactionPortInterface;
use App\Training\Domain\Entity\Training;
use App\Training\Domain\Exception\DuplicateRegistrationException;
use App\Training\Domain\Repository\OutboxRepositoryInterface;
use App\Training\Domain\Repository\ProcessedMessageRepositoryInterface;
use App\Training\Domain\Repository\RegistrationRepositoryInterface;
use App\Training\Domain\Repository\TrainingRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

class TrainingTest extends TestCase
{
    public function testSuccessfulRegistration(): void
    {
        $trainingRepository = $this->createMock(TrainingRepositoryInterface::class);
        $registrationRepository = $this->createMock(RegistrationRepositoryInterface::class);
        $outboxRepository = $this->createMock(OutboxRepositoryInterface::class);
        $transactionManager = $this->createMock(TransactionPortInterface::class);
        $logger = $this->createMock(LoggerInterface::class);

        $handler = new SendForTrainingHandler(
            $transactionManager,
            $trainingRepository,
            $registrationRepository,
            $outboxRepository,
            $logger
        );

        $training = new Training();
        $training->setStartsAt(new \DateTimeImmutable('+1 day'));
        $training->setCapacity(10);
        $training->setRegisteredCount(0);

        $trainingRepository->method('getByIdForInsert')->willReturn($training);
        $registrationRepository->method('existsForUserAndTraining')->willReturn(false);

        $registrationRepository->expects($this->once())->method('save');
        $outboxRepository->expects($this->once())->method('save');

        ($handler)(new RegisterForTrainingCommand(1, 100, 'test@example.com'));

        $this->assertEquals(1, $training->getRegisteredCount());
    }

    public function testDuplicateRegistration(): void
    {
        $trainingRepository = $this->createMock(TrainingRepositoryInterface::class);
        $registrationRepository = $this->createMock(RegistrationRepositoryInterface::class);
        $transactionManager = $this->createMock(TransactionPortInterface::class);
        $logger = $this->createMock(LoggerInterface::class);

        $handler = new SendForTrainingHandler(
            $transactionManager,
            $trainingRepository,
            $registrationRepository,
            $this->createMock(OutboxRepositoryInterface::class),
            $logger
        );

        $training = new Training();
        $training->setStartsAt(new \DateTimeImmutable('+1 day'));
        $training->setCapacity(10);

        $trainingRepository->method('getByIdForInsert')->willReturn($training);
        $registrationRepository->method('existsForUserAndTraining')->willReturn(true);

        $this->expectException(DuplicateRegistrationException::class);

        ($handler)(new RegisterForTrainingCommand(1, 100, 'test@example.com'));
    }

    public function testCrmIntegration(): void
    {
        $crmPort = $this->createMock(CrmPortInterface::class);
        $processedMessageRepository = $this->createMock(ProcessedMessageRepositoryInterface::class);
        $logger = $this->createMock(LoggerInterface::class);

        $handler = new PushRegistrationToCrmHandler(
            $crmPort,
            $processedMessageRepository,
            $logger
        );

        $processedMessageRepository->method('hasBeenProcessed')->willReturn(false);
        $crmPort->expects($this->once())
            ->method('registerParticipant')
            ->with(1, 100, 'test@example.com');

        ($handler)(new PushRegistrationToCrm(123, 1, 100, 'test@example.com'));
    }
}
