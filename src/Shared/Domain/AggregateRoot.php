<?php

namespace Candidacy\Domain;

abstract class AggregateRoot
{
    /**
     * @var DomainEventPublisher|mixed
     */
    protected DomainEventPublisher $domainEventPublisher;

    public function __construct(
    ) {
        $this->domainEventPublisher = app(DomainEventPublisher::class);
    }
}