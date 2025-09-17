<?php

namespace Receipt\Domain\Subscriber;

use Candidacy\Domain\Events\CandidacySubmitted;
use Candidacy\Domain\Events\DomainEvent;
use Override;
use Receipt\Application\Command\Create\CreateReceiptCommand;
use Receipt\Application\Command\Create\CreateReceiptHandler;
use Receipt\Tests\Unit\Repository\InMemoryReceiptRepository;
use Shared\Domain\Events\DomainEventSubscriber;

readonly class ReceiptSubscriber implements DomainEventSubscriber
{
    public function __construct(
        private InMemoryReceiptRepository $writeReceiptRepository
    )
    {
    }

    /**
     * @throws \Exception
     */
    #[Override]
    public function handle(DomainEvent $event): void
    {
        if ($event instanceof CandidacySubmitted) {
            (new CreateReceiptHandler($this->writeReceiptRepository)
            )->handle(
                new CreateReceiptCommand(
                    candidacyId: $event->candidacyId,
                    receiptNumber: $event->receiptNumber,
                    date: $event->occurredOn()->format('Y-m-d H:i:s')
                )
            );
        }
    }

    #[Override]
    public function isSubscribedTo(DomainEvent $event): bool
    {
        return get_class($event) === CandidacySubmitted::class;
    }
}
