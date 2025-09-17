<?php

namespace Candidacy\Domain;

use Candidacy\Domain\Enums\CandidacyErrorMessageEnum;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Candidacy\Domain\Events\CandidacySubmitted;
use Candidacy\Domain\Events\CandidacyValidated;
use Candidacy\Domain\Exceptions\InvalidCandidacyException;
use Candidacy\Domain\Snapshots\CandidacySnapshot;
use Candidacy\Domain\States\CandidacyState;
use Candidacy\Domain\States\DraftCandidacyState;
use Candidacy\Domain\Validator\CandidacyValidationHandler;
use Candidacy\Domain\Validator\CandidacyValidator;
use Candidacy\Domain\Vo\Email;
use Candidacy\Domain\Vo\File;
use Shared\Domain\AggregateRoot;

class Candidacy extends AggregateRoot
{
    private CandidacyState $currentState;

    private function __construct(
        private readonly string $id,
        private string          $fullName,
        private Email           $email,
        private string          $dateOfBirth,
        private ?File           $cvFileName,
    )
    {
        parent::__construct();
    }

    /**
     * @throws InvalidCandidacyException
     */
    public static function create(
        string $fullName,
        Email  $email,
        string $dateOfBirth,
        ?File  $cvFileName = null
    ): self
    {
        $self = new self(
            id: uniqid(),
            fullName: $fullName,
            email: $email,
            dateOfBirth: $dateOfBirth,
            cvFileName: $cvFileName,
        );
        $draftState = DraftCandidacyState::create($self);
        $self->currentState = $draftState;

        $self->transitionTo($draftState);

        (new CandidacyValidator($self, new CandidacyValidationHandler()))->validate();

        return $self;
    }

    public static function createFromDataBase(
        string  $id,
        string  $fullName,
        string  $email,
        string  $dateOfBirth,
        ?string $cvFileName,
        string  $state
    ): self
    {
        $self = new self(
            id: $id,
            fullName: $fullName,
            email: Email::create($email),
            dateOfBirth: $dateOfBirth,
            cvFileName: File::create($cvFileName),
        );
        $self->currentState = CandidacyState::createFromDataBase($state, $self);

        return $self;
    }

    /**
     * @throws InvalidCandidacyException
     */
    public function update(
        ?string $fullName,
        ?Email  $email,
        ?string $dateOfBirth,
        ?File   $cvFileName
    ): void
    {
        if ($this->currentState->state() !== CandidacyStatusEnum::DRAFT->value) {
            throw new InvalidCandidacyException(
                CandidacyErrorMessageEnum::CANDIDACY_NOT_UPDATED
            );
        }

        $this->fullName = $fullName ?? $this->fullName;
        $this->email = $email ?? $this->email;
        $this->dateOfBirth = $dateOfBirth ?? $this->dateOfBirth;
        $this->cvFileName = $cvFileName ?? $this->cvFileName;

        (new CandidacyValidator($this, new CandidacyValidationHandler()))->validate();
    }

    public function transitionTo(CandidacyState $state): void
    {
        $this->currentState = $state;
    }

    public function complete(): void
    {
        $this->currentState->complete();
    }

    public function submitted(): void
    {
        $this->currentState->submitted();
    }

    public function validate(): void
    {
        $this->currentState->validate();
    }

    public function reject(): void
    {
        $this->currentState->reject();
    }

    public function publishCandidacyHasBeenSubmittedEvent(): void
    {
        $this->domainEventPublisher->publish(
            new CandidacySubmitted(
                candidacyId: $this->id,
            )
        );
    }

    public function publishCandidacyHasBeenValidatedEvent(): void
    {
        $this->domainEventPublisher->publish(
            new CandidacyValidated(
                candidacyId: $this->id,
            )
        );
    }

    public function snapshot(): CandidacySnapshot
    {
        return new CandidacySnapshot(
            id: $this->id,
            fullName: $this->fullName,
            email: $this->email->value,
            dateOfBirth: $this->dateOfBirth,
            cvFileName: $this->cvFileName?->fileName,
            currentState: $this->currentState->state()
        );
    }
}