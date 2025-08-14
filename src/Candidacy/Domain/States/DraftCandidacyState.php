<?php

namespace Candidacy\Domain\States;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyStatusEnum;

class DraftCandidacyState extends CandidacyState
{
    #[\Override] public static function create(Candidacy $context): self
    {
        return new self(
            status: CandidacyStatusEnum::DRAFT->value,
            context: $context
        );
    }

    #[\Override] public function complete(): void
    {
        $this->context->transitionTo(CompleteCandidacyState::create($this->context));
    }

    #[\Override] public function submitted(): void
    {
    }

    #[\Override] public function validate(): void
    {
    }

    #[\Override] public function reject(): void
    {
    }
}