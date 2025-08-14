<?php

namespace Candidacy\Domain\States;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyStatusEnum;

class CompleteCandidacyState extends CandidacyState
{
    #[\Override] public static function create(Candidacy $context): static
    {
        $self = new static(
            status: CandidacyStatusEnum::COMPLETE->value,
            context: $context
        );

        var_dump($self);
        die();
    }

    #[\Override] public function complete(): void
    {
    }

    #[\Override] public function submitted(): void
    {
        $this->context->transitionTo(SubmittedCandidacyState::create($this->context));
    }

    #[\Override] public function validate(): void
    {
    }

    #[\Override] public function reject(): void
    {
    }
}