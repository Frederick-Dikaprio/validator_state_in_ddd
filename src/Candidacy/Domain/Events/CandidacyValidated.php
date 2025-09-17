<?php

namespace Candidacy\Domain\Events;

use DateTimeImmutable;
use Override;

class CandidacyValidated implements DomainEvent
{
    private DateTimeImmutable $occurredOn;

    /**
     * @param string $candidacyId
     */
    public function __construct(
        public string $candidacyId,
    )
    {
        $this->occurredOn = new DateTimeImmutable();
    }

    #[Override]
    public function occurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }
}