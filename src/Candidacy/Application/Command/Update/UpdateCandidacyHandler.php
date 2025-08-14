<?php

namespace Candidacy\Application\Command\Update;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyMessageEnum;
use Candidacy\Domain\Exceptions\InvalidCandidacyException;
use Candidacy\Domain\Exceptions\InvalidEmailException;
use Candidacy\Domain\Exceptions\InvalidFileException;
use Candidacy\Domain\Exceptions\NotFoundCandidacyException;
use Candidacy\Domain\Repository\ReadCandidacyRepository;
use Candidacy\Domain\Vo\Email;
use Candidacy\Domain\Vo\File;

final readonly class UpdateCandidacyHandler
{
    public function __construct(
        private ReadCandidacyRepository $readCandidacyRepository,
    )
    {
    }

    /**
     * @throws NotFoundCandidacyException
     */
    public function handle(UpdateCandidacyCommand $command): UpdateCandidacyResponse
    {
        $response = new UpdateCandidacyResponse();
        $candidacy = $this->getCandidacyOrThrowNotFoundException($command->candidacyId);

        try {
            $candidacy->update(
                fullName: $command->fullName,
                email: Email::create($command->email),
                dateOfBirth: $command->dateOfBirth,
                cvFileName: $command->cvFileName ? File::create($command->cvFileName) : null
            );
        } catch (InvalidCandidacyException|InvalidFileException|InvalidEmailException $e) {
            $response->message = $e->getMessage();
            return $response;
        }

        $this->readCandidacyRepository->update($candidacy->snapshot());

        $response->isUpdated = true;
        $response->message = CandidacyMessageEnum::CANDIDACY_UPDATED;
        return $response;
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
}