<?php

namespace Candidacy\Tests\Unit\Builder;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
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
use User\Domain\Enums\UserRoleEnum;
use User\Domain\User;
use User\Tests\Unit\Repository\InMemoryReadUserRepository;

class CandidacySUT
{
    public ?User $user;
    public ?Candidacy $candidacy;

    public static function initialize(): static
    {
        $static = new static();
        $static->user = null;
        $static->candidacy = null;
        return $static;
    }

    /**
     * @throws InvalidFileException
     * @throws InvalidCandidacyException
     * @throws InvalidEmailException
     */
    public function withCandidacy(CandidacyState $state,InMemoryReadCandidacyRepository $readUserRepository): static
    {
        $this->candidacy = Candidacy::create(
            fullName: "Fred",
            email: Email::create("fred@gmail.com"),
            dateOfBirth: "1990-01-01",
            cvFileName: File::create("cv.pdf"),
        );

        $this->candidacy->transitionTo($state);

        $readUserRepository->candidacies[$this->candidacy->snapshot()->id] = $this->candidacy;

        return $this;
    }

    public function withUser(UserRoleEnum $role, InMemoryReadUserRepository $readUserRepository): static
    {
        $this->user = User::create(
            fullName: 'john Doe',
            role: $role->value
        );
        $readUserRepository->users[$this->user->snapshot()->id] = $this->user;

        return $this;
    }

    public function build(): static
    {
        return $this;
    }
}