<?php

declare(strict_types=1);

namespace App\Training\Infrastructure\Console;

use App\Training\Application\Command\RegisterForTrainingCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\MessageBusInterface;

/**
 * Komenda konsolowa do ręcznej rejestracji na szkolenie.
 */
#[AsCommand(
    name: 'app:training:register',
    description: 'Rejestruje użytkownika na szkolenie',
)]
final class RegisterForTrainingConsoleCommand extends Command
{
    /**
     * @param MessageBusInterface $commandBus Szyna wiadomości do wysyłki komend.
     */
    public function __construct(private readonly MessageBusInterface $commandBus)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('trainingId', InputArgument::REQUIRED, 'ID szkolenia jest wymagane')
            ->addArgument('userId', InputArgument::REQUIRED, 'ID użytkownika jest wymagane')
            ->addArgument('email', InputArgument::REQUIRED, 'Adres e-mail jest wymagany');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {

        $trainingId = (int) $input->getArgument('trainingId');
        $userId = (int) $input->getArgument('userId');
        $email = (string) $input->getArgument('email');

        if (false === \filter_var($email, \FILTER_VALIDATE_EMAIL)) {
            $output->writeln(\sprintf('<error>Nieprawidłowy adres e-mail "%s".</error>', $email));

            return Command::INVALID;
        }

        try {
            $this->commandBus->dispatch(new RegisterForTrainingCommand(
                trainingId: $trainingId,
                userId: $userId,
                email: $email,
            ));
        } catch (\Throwable $exception) {
            $output->writeln(\sprintf('<error>%s</error>', $exception->getMessage()));

            return Command::FAILURE;
        }

        $output->writeln(\sprintf(
            '<info>Użytkownik %d pomyślnie zarejestrowany na szkolenie %d.</info>',
            $userId,
            $trainingId,
        ));

        return Command::SUCCESS;
    }
}
