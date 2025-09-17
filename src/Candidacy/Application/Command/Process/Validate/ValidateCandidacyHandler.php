<?php

namespace Candidacy\Application\Command\Process\Validate;

use Candidacy\Application\Command\Process\ProcessCandidacyCommand;
use Candidacy\Application\Command\Process\ProcessCandidacyResponse;
use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyMessageEnum;
use Candidacy\Domain\Enums\CandidacyStateErrorMessageEnum;
use Candidacy\Domain\Exceptions\InvalidCandidacyTransitionException;
use Candidacy\Domain\Exceptions\NotFoundCandidacyException;
use Candidacy\Domain\Repository\ReadCandidacyRepository;
use User\Domain\Enums\UserRoleEnum;
use User\Domain\Repository\ReadUserRepository;
use User\Domain\User;

final readonly class ValidateCandidacyHandler
{
    public function __construct(
        private ReadCandidacyRepository $readCandidacyRepository,
        private ReadUserRepository      $readUserRepository
    )
    {
    }

    /**
     * @throws NotFoundCandidacyException
     */
    public function handle(ProcessCandidacyCommand $command): ProcessCandidacyResponse
    {
        $response = new ProcessCandidacyResponse();
        $candidacy = $this->getCandidacyOrThrowNotFoundException($command->candidacyId);
        $user = $this->getUserOrReturnEmpty($command->userId);

        try {
            $this->checkIfUserHasAuthorisation($user);
            $candidacy->validate();
        } catch (InvalidCandidacyTransitionException $e) {
            $response->message = $e->getMessage();
            return $response;
        }

        $candidacy->publishCandidacyHasBeenValidatedEvent();

        $this->readCandidacyRepository->update($candidacy);

        $response->isUpdated = true;
        $response->message = CandidacyMessageEnum::CANDIDACY_UPDATED;
        return $response;
    }

    /**
     * @param null|string $candidacyId
     * @return Candidacy
     * @throws NotFoundCandidacyException
     */
    private
    function getCandidacyOrThrowNotFoundException(?string $candidacyId): Candidacy
    {
        if (!$candidacy = $this->readCandidacyRepository->ofId($candidacyId))
            throw new NotFoundCandidacyException(CandidacyMessageEnum::CANDIDACY_NOT_FOUND);

        return $candidacy;
    }

    /**
     * @param null|string $userId
     * @return ?User
     */
    private
    function getUserOrReturnEmpty(?string $userId): ?User
    {
        return $this->readUserRepository->ofId($userId);
    }

    /**
     * @param User|null $user
     * @return void
     * @throws InvalidCandidacyTransitionException
     */
    private
    function checkIfUserHasAuthorisation(?User $user): void
    {
        if (!$this->isRecruiter($user)) {
            throw new InvalidCandidacyTransitionException(
                CandidacyStateErrorMessageEnum::ONLY_RECRUITER_CAN_VALIDATE_SUBMITTED_CANDIDACY
            );
        }
    }

    /**
     * @param User|null $user
     * @return bool
     */
    private
    function isRecruiter(?User $user): bool
    {
        return isset($user) && $user->snapshot()->role == UserRoleEnum::RECRUITER->value;
    }
}