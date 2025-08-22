<?php

namespace Candidacy\Application\Command\Process;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyErrorMessageEnum;
use Candidacy\Domain\Enums\CandidacyMessageEnum;
use Candidacy\Domain\Enums\CandidacyStateErrorMessageEnum;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Candidacy\Domain\Exceptions\CustomInvalidArgumentException;
use Candidacy\Domain\Exceptions\InvalidCandidacyTransitionException;
use Candidacy\Domain\Exceptions\NotFoundCandidacyException;
use Candidacy\Domain\Repository\ReadCandidacyRepository;
use User\Domain\Enums\UserRoleEnum;
use User\Domain\Repository\ReadUserRepository;
use User\Domain\User;

final readonly class ProcessCandidacyHandler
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
            $status = CandidacyStatusEnum::in($command->status);

            match ($status) {
                CandidacyStatusEnum::COMPLETE => $candidacy->complete(),
                CandidacyStatusEnum::SUBMITTED => (function () use ($candidacy) {
                    $candidacy->submitted();
                    $candidacy->publishCandidacyHasBeenSubmittedEvent();
                })(),
                CandidacyStatusEnum::VALIDATED => (function () use ($candidacy, $user) {
                    $this->handleValidatedTransition($candidacy, $user);
                    $candidacy->publishCandidacyHasBeenValidatedEvent();
                })(),
                CandidacyStatusEnum::REJECTED => $this->handleRejectTransition($candidacy, $user),
                default => new InvalidCandidacyTransitionException(
                    CandidacyErrorMessageEnum::CANDIDACY_STATUS_NOT_MATCH
                )
            };
        } catch (CustomInvalidArgumentException|InvalidCandidacyTransitionException $e) {
            $response->message = $e->getMessage();
            return $response;
        }

        $this->readCandidacyRepository->update($candidacy);

        $response->isUpdated = true;
        $response->message = CandidacyMessageEnum::CANDIDACY_UPDATED;
        return $response;
    }

    /**
     * @throws InvalidCandidacyTransitionException
     */
    private function handleValidatedTransition(Candidacy $candidacy, ?User $user): void
    {
        $this->checkIfUserHaveAuthorisation($user);

        $candidacy->validate();
    }

    /**
     * @throws InvalidCandidacyTransitionException
     */
    private function handleRejectTransition(Candidacy $candidacy, ?User $user): void
    {
        $this->checkIfUserHaveAuthorisation($user);

        $candidacy->reject();
    }

    private function isRecruiter(?User $user): bool
    {
        return isset($user) && $user->snapshot()->role == UserRoleEnum::RECRUITER->value;
    }

    /**
     * @param null|string $candidacyId
     * @return Candidacy
     * @throws NotFoundCandidacyException
     */
    public function getCandidacyOrThrowNotFoundException(?string $candidacyId): Candidacy
    {
        $candidacy = $this->readCandidacyRepository->ofId($candidacyId);
        if (!$candidacy)
            throw new NotFoundCandidacyException(CandidacyMessageEnum::CANDIDACY_NOT_FOUND);

        return $candidacy;
    }

    /**
     * @param null|string $userId
     * @return ?User
     */
    public function getUserOrReturnEmpty(?string $userId): ?User
    {
        return $this->readUserRepository->ofId($userId);
    }

    /**
     * @param \User\Domain\User|null $user
     * @return void
     * @throws \Candidacy\Domain\Exceptions\InvalidCandidacyTransitionException
     */
    public function checkIfUserHaveAuthorisation(?User $user): void
    {
        if (!$this->isRecruiter($user)) {
            throw new InvalidCandidacyTransitionException(
                CandidacyStateErrorMessageEnum::ONLY_RECRUITER_CAN_VALIDATE_SUBMITTED_CANDIDACY
            );
        }
    }
}