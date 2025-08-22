<?php

namespace Candidacy\Domain\Events;

class ReceiptCreated implements DomainEvent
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
        $this->occurredOn = new \DateTimeImmutable();
    }

    #[\Override] public function occurredOn(): \DateTimeImmutable
    {
        return $this->occurredOn;
    }
}