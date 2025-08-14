<?php

namespace Candidacy\Domain\States;

use Candidacy\Domain\Candidacy;

abstract class CandidacyState
{
    public function __construct(
        protected readonly string $status,
        protected readonly Candidacy $context
    ){}

    abstract public static function create(Candidacy $context): static;

    abstract public function complete(): void;

    abstract  public function submitted(): void;

    abstract public function validate(): void;

    abstract public function reject(): void;

    public function state(): string
    {
        return $this->status;
    }
}