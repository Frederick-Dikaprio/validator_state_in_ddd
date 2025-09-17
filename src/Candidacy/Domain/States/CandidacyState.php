<?php

namespace Candidacy\Domain\States;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyStatusEnum;

abstract class CandidacyState
{
    public function __construct(
        protected readonly string    $status,
        protected readonly Candidacy $context
    ){}

    abstract public static function create(Candidacy $context): self;

    abstract public function complete(): void;

    abstract public function submitted(): void;

    abstract public function validate(): void;

    abstract public function reject(): void;

    public function state(): string
    {
        return $this->status;
    }

    public static function createFromDataBase(string $status, Candidacy $context): self
    {
        return match ($status) {
            CandidacyStatusEnum::DRAFT->value => DraftCandidacyState::create($context),
            CandidacyStatusEnum::COMPLETE->value => CompleteCandidacyState::create($context),
            CandidacyStatusEnum::SUBMITTED->value => SubmittedCandidacyState::create($context),
            CandidacyStatusEnum::VALIDATED->value => ValidatedCandidacyState::create($context),
            CandidacyStatusEnum::REJECTED->value => RejectedCandidacyState::create($context),
            default => throw new \DomainException('Statut non reconnu.'),
        };
    }
}