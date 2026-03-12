<?php

declare(strict_types=1);

namespace App\Training\Infrastructure\Integration;

use App\Training\Application\Port\MailerPortInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

/**
 * Implementacja portu Mailer wykorzystująca komponent Symfony Mailer.
 */
final readonly class SymfonyMailer implements MailerPortInterface
{
    /**
     * @param MailerInterface $mailer Usługa Symfony Mailer.
     * @param string $trainingMailFrom Adres e-mail nadawcy potwierdzeń.
     */
    public function __construct(
        private MailerInterface $mailer,
        private string $trainingMailFrom,
    ) {
    }

    /**
     * Buduje i wysyła e-mail potwierdzający zapis na szkolenie.
     * 
     * @throws \Symfony\Component\Mailer\Exception\TransportExceptionInterface Jeśli wysyłka się nie powiedzie.
     */
    public function sendRegistrationConfirmation(string $email, string $trainingTitle, \DateTimeImmutable $startsAt): void
    {
        $message = (new Email())
            ->from(new Address($this->trainingMailFrom))
            ->to(new Address($email))
            ->subject('Potwierdzenie zapisu na szkolenie')
            ->text(sprintf(
                "Zostałeś zarejestrowany na szkolenie \"%s\".\nRozpoczęcie: %s",
                $trainingTitle,
                $startsAt->format(\DateTimeInterface::ATOM),
            ));

        $this->mailer->send($message);
    }
}
