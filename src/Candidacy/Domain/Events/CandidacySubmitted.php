<?php

namespace Candidacy\Domain\Events;

use DateTimeImmutable;

class CandidacySubmitted implements DomainEvent
{
    private \DateTimeImmutable $occurredOn;

    /**
     * @param string $candidacyId
     * @param string $receiptNumber
     */
    public function __construct(
        public string $candidacyId,
        public string $receiptNumber,
    )
    {
        $this->occurredOn = new DateTimeImmutable();
    }

    #[\Override] public function occurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }
}
