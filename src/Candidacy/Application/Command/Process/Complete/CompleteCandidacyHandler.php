<?php

namespace Candidacy\Application\Command\Process\Complete;

use Candidacy\Application\Command\Process\ProcessCandidacyCommand;
use Candidacy\Application\Command\Process\ProcessCandidacyResponse;
use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyErrorMessageEnum;
use Candidacy\Domain\Enums\CandidacyMessageEnum;
use Candidacy\Domain\Enums\CandidacyStatusEnum;
use Candidacy\Domain\Exceptions\CustomInvalidArgumentException;
use Candidacy\Domain\Exceptions\NotFoundCandidacyException;
use Candidacy\Domain\Repository\ReadCandidacyRepository;

final readonly class CompleteCandidacyHandler
{
    public function __construct(
        private ReadCandidacyRepository $readCandidacyRepository,
    ){}

    /**
     * @throws NotFoundCandidacyException
     * @throws CustomInvalidArgumentException
     */
    public function handle(ProcessCandidacyCommand $command): ProcessCandidacyResponse
    {
        $response = new ProcessCandidacyResponse();
        $candidacy = $this->getCandidacyOrThrowNotFoundException($command->candidacyId);

        $status = CandidacyStatusEnum::in($command->status);
        if ($status !== CandidacyStatusEnum::COMPLETE) {
            $response->message = CandidacyErrorMessageEnum::INVALIDE_CANDIDACY_STATE;
            return $response;
        }

        $candidacy->complete();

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