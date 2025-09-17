<?php

namespace Candidacy\Application\Command\Process\Submit;

use Candidacy\Application\Command\Process\ProcessCandidacyCommand;
use Candidacy\Application\Command\Process\ProcessCandidacyResponse;
use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyErrorMessageEnum;
use Candidacy\Domain\Enums\CandidacyMessageEnum;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Candidacy\Domain\Exceptions\CustomInvalidArgumentException;
use Candidacy\Domain\Exceptions\NotFoundCandidacyException;
use Candidacy\Domain\Repository\ReadCandidacyRepository;

final readonly class SubmitCandidacyHandler
{
    public function __construct(
        private ReadCandidacyRepository $readCandidacyRepository,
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

        try {
            $status = CandidacyStatusEnum::in($command->status);
        } catch (CustomInvalidArgumentException $e) {
            $response->message = $e->getMessage();
            return $response;
        }

        if ($candidacy->snapshot()->currentState !== CandidacyStatusEnum::COMPLETE->value) {
            $response->message = CandidacyErrorMessageEnum::CANDIDACY_MUST_BE_COMPLETE;
            return $response;
        }

        if ($status !== CandidacyStatusEnum::SUBMITTED) {
            $response->message = CandidacyErrorMessageEnum::INVALIDE_CANDIDACY_STATE;
            return $response;
        }

        $candidacy->submitted();
        $candidacy->publishCandidacyHasBeenSubmittedEvent();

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
    private function getCandidacyOrThrowNotFoundException(?string $candidacyId): Candidacy
    {
        if (!$candidacy = $this->readCandidacyRepository->ofId($candidacyId))
            throw new NotFoundCandidacyException(CandidacyMessageEnum::CANDIDACY_NOT_FOUND);

        return $candidacy;
    }
}