<?php

namespace Candidacy\Domain\Events;

interface DomainEvent
{
    public function occurredOn() : \DateTimeImmutable;
}