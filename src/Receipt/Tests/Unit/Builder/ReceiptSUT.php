<?php

namespace Receipt\Tests\Unit\Builder;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Candidacy\Domain\Events\CandidacySubmitted;
use Candidacy\Domain\Events\DomainEvent;
use Candidacy\Domain\Exceptions\InvalidCandidacyException;
use Candidacy\Domain\Exceptions\InvalidCandidacyTransitionException;
use Candidacy\Domain\Exceptions\InvalidEmailException;
use Candidacy\Domain\Exceptions\InvalidFileException;
use Candidacy\Domain\States\CandidacyState;
use Candidacy\Domain\States\CompleteCandidacyState;
use Candidacy\Domain\States\SubmittedCandidacyState;
use Candidacy\Domain\Vo\Email;
use Candidacy\Domain\Vo\File;
use Candidacy\Tests\Unit\Repository\InMemoryReadCandidacyRepository;
use DateTime;
use User\Domain\Enums\UserRoleEnum;
use User\Domain\User;
use User\Tests\Unit\Repository\InMemoryReadUserRepository;

class ReceiptSUT
{
    public ?User $user;
    public ?Candidacy $candidacy;
    public DomainEvent $event;

    public static function initialize(): self
    {
        $self = new self();
        $self->user = null;
        $self->candidacy = null;
        return $self;
    }

    /**
     * @throws InvalidFileException
     * @throws InvalidCandidacyException
     * @throws InvalidEmailException
     */
    public function withCandidacyState(CandidacyStatusEnum $statusEnum, InMemoryReadCandidacyRepository $readCandidacyRepository): self
    {
        $minimumBirthDate = (new DateTime('today'))->modify('-18 years');

        $this->candidacy = Candidacy::create(
            fullName: "john Doe",
            email: Email::create("doe@gmail.com"),
            dateOfBirth: $minimumBirthDate->format('Y-m-d'),
            cvFileName: File::create("cv.pdf"),
        );
        match ($statusEnum) {
            CandidacyStatusEnum::DRAFT => $this->candidacy->complete(),
            CandidacyStatusEnum::COMPLETE => $this->candidacy->submitted(),
            CandidacyStatusEnum::SUBMITTED => $this->candidacy->reject(),
            CandidacyStatusEnum::VALIDATED => throw new \DomainException('La candidature validée ne peut plus être modifiée.'),
            default => throw new \DomainException('Statut non reconnu.'),
        };

        $readCandidacyRepository->candidacies[$this->candidacy->snapshot()->id] = $this->candidacy;

        $this->event = new CandidacySubmitted(
            candidacyId: $this->candidacy->snapshot()->id,
        );

        return $this;
    }

    public function build(): static
    {
        return $this;
    }
}