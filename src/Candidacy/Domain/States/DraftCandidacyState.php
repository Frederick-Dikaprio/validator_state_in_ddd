<?php

namespace Candidacy\Domain\States;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyErrorMessageEnum;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Candidacy\Domain\Exceptions\InvalidCandidacyTransitionException;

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

    /**
     * @throws InvalidCandidacyTransitionException
     */
    #[\Override] public function submitted(): void
    {
        throw new InvalidCandidacyTransitionException(CandidacyErrorMessageEnum::CANDIDACY_NOT_SUBMIT_IN_DRAFT);
    }

    /**
     * @throws InvalidCandidacyTransitionException
     */
    #[\Override] public function validate(): void
    {
        throw new InvalidCandidacyTransitionException(CandidacyErrorMessageEnum::CANDIDACY_NOT_VALIDATED_IN_DRAFT);
    }

    /**
     * @throws InvalidCandidacyTransitionException
     */
    #[\Override] public function reject(): void
    {
        throw new InvalidCandidacyTransitionException(CandidacyErrorMessageEnum::CANDIDACY_NOT_REJECTED_IN_DRAFT);
    }
}