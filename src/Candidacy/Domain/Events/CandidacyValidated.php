<?php

namespace Candidacy\Domain\Events;

use DateTimeImmutable;

class CandidacyValidated implements DomainEvent
{
    private \DateTimeImmutable $occurredOn;

    /**
     * @param string $candidacyId
     * @param string $serialNumber
     */
    public function __construct(
        public string $candidacyId,
        public string $serialNumber,
    )
    {
        $this->occurredOn = new DateTimeImmutable();
    }

    #[\Override] public function occurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }
}