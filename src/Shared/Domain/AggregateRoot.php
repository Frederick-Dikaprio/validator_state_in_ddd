<?php

namespace Shared\Domain;


use Shared\Domain\Events\DomainEventPublisher;

abstract class AggregateRoot
{
    /**
     * @var DomainEventPublisher|mixed
     */
    protected DomainEventPublisher $domainEventPublisher;

    public function __construct(DomainEventPublisher $publisher = null)
    {
        $this->domainEventPublisher = $publisher ?? DomainEventPublisher::instance();
    }
}