<?php

namespace Candidacy\Tests\Unit\Builder;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Candidacy\Tests\Unit\Repository\InMemoryReadCandidacyRepository;
use DateTime;
use User\Domain\Enums\UserRoleEnum;
use User\Domain\User;
use User\Tests\Unit\Repository\InMemoryReadUserRepository;

class CandidacySUT
{
    public ?User $user;
    public ?Candidacy $candidacy;

    public static function initialize(): self
    {
        return new self();
    }

    public function withDefinedState(CandidacyStatusEnum $statusEnum, InMemoryReadCandidacyRepository $readCandidacyRepository): self
    {
        $this->candidacy = Candidacy::createFromDataBase(
            id: uniqid(),
            fullName: 'John Doe',
            email: 'doe@gmail.com',
            dateOfBirth: '2000-01-01',
            cvFileName: 'floriant.pdf',
            state: $statusEnum->value
        );
        $readCandidacyRepository->candidacies[$this->candidacy->snapshot()->id] = $this->candidacy;

        return $this;
    }

    public function withUser(UserRoleEnum $role, InMemoryReadUserRepository $readUserRepository): self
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