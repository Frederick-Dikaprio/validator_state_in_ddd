<?php

namespace Candidacy\Domain\States;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Override;

class SubmittedCandidacyState extends CandidacyState
{

    #[Override] public static function create(Candidacy $context): self
    {
        return new self(
            status: CandidacyStatusEnum::SUBMITTED->value,
            context: $context
        );
    }

    #[Override] public function complete(): void
    {
    }

    #[Override] public function submitted(): void
    {
    }

    #[Override] public function validate(): void
    {
        $this->context->transitionTo(ValidatedCandidacyState::create($this->context));
    }

    #[Override] public function reject(): void
    {
        $this->context->transitionTo(RejectedCandidacyState::create($this->context));
    }
}