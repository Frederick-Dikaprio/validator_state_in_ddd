<?php

namespace Candidacy\Application\Command\Initialize;


use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyMessageEnum;
use Candidacy\Domain\Exceptions\InvalidCandidacyException;
use Candidacy\Domain\Exceptions\InvalidEmailException;
use Candidacy\Domain\Exceptions\InvalidFileException;
use Candidacy\Domain\Repository\WriteCandidacyRepository;
use Candidacy\Domain\Vo\Email;
use Candidacy\Domain\Vo\File;

final readonly class InitializeCandidacyHandler
{
    public function __construct(
        private WriteCandidacyRepository $writeCandidacyRepository
    )
    {
    }

    public function handle(InitializeCandidacyCommand $command): InitializeCandidacyResponse
    {
        $response = new InitializeCandidacyResponse();

        try {
            $candidacy = Candidacy::create(
                fullName: $command->fullName,
                email: Email::create($command->email),
                dateOfBirth: $command->dateOfBirth,
                cvFileName: $command->cvFileName ? File::create($command->cvFileName) : null
            );
        } catch (InvalidCandidacyException|InvalidEmailException|InvalidFileException $e) {
            $response->message = $e->getMessage();
            return $response;
        }

        $this->writeCandidacyRepository->add($candidacy->snapshot());

        $response->isCreated = true;
        $response->message = CandidacyMessageEnum::CANDIDACY_SAVED;
        return $response;
    }
}