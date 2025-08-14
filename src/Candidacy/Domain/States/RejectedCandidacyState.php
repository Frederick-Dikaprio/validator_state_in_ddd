<?php

namespace Candidacy\Domain\States;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyStatusEnum;

class RejectedCandidacyState extends CandidacyState
{

    #[\Override] public static function create(Candidacy $context): self
    {
        return new self(
            status: CandidacyStatusEnum::REJECTED->value,
            context: $context
        );
    }

    #[\Override] public function complete(): void
    {
    }

    #[\Override] public function submitted(): void
    {
    }

    #[\Override] public function validate(): void
    {
    }

    #[\Override] public function reject(): void
    {
        $this->context->transitionTo(DraftCandidacyState::create($this->context));
    }
}