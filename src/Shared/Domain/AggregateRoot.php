<?php

namespace Shared\Domain;


use Shared\Domain\Events\DomainEventPublisher;

abstract class AggregateRoot
{
    protected DomainEventPublisher $domainEventPublisher;

    public function __construct()
    {
        $this->domainEventPublisher = DomainEventPublisher::instance();
    }
}