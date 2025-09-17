<?php

namespace Candidacy\Tests\Unit\Repository;

use Candidacy\Domain\Events\DomainEvent;
use Shared\Domain\Events\DomainEventPublisher;

class InMemoryDomainEventPublisher extends DomainEventPublisher
{
    /**
     * @var DomainEvent[]
     */
    public array $publishedEvents = [];

    public function publish(DomainEvent $domainEvent): void
    {
        $this->publishedEvents[] = $domainEvent;
    }
}