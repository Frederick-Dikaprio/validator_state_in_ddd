<?php

namespace Shared\Domain\Events;

use Candidacy\Domain\Events\DomainEvent;

interface DomainEventSubscriber
{
    public function handle(DomainEvent $event): void;

    public function isSubscribedTo(DomainEvent $event): bool;
}