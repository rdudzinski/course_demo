<?php

declare(strict_types=1);

namespace App\Training\Infrastructure\Messaging;

use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Messenger\Event\WorkerMessageRetriedEvent;
use Symfony\Component\Messenger\Stamp\RedeliveryStamp;

/**
 * Subskrybent zdarzeń Messengera logujący ponowienia prób przetwarzania wiadomości.
 */
final readonly class MessengerRetryLoggingSubscriber implements EventSubscriberInterface
{
    /**
     * @param LoggerInterface $logger Logger PSR do rejestrowania prób ponowień.
     */
    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            WorkerMessageRetriedEvent::class => 'onWorkerMessageRetried',
        ];
    }

    /**
     * Reaguje na zdarzenie ponowienia próby przetwarzania wiadomości przez workera.
     */
    public function onWorkerMessageRetried(WorkerMessageRetriedEvent $event): void
    {
        $envelope = $event->getEnvelope();
        $retryCount = RedeliveryStamp::getRetryCountFromEnvelope($envelope);

        $this->logger->warning(\sprintf(
            'Ponowienie próby przetwarzania wiadomości [%s] (próba: %d)',
            \get_class($envelope->getMessage()),
            $retryCount,
        ));
    }
}
