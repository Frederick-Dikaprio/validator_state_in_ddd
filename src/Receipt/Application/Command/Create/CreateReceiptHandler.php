<?php

namespace Receipt\Application\Command\Create;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyMessageEnum;
use Candidacy\Domain\Exceptions\NotFoundCandidacyException;
use Candidacy\Domain\Repository\ReadCandidacyRepository;
use Receipt\Domain\Enums\ReceiptMessageEnum;
use Receipt\Domain\Receipt;
use Receipt\Domain\Repository\ReceiptRepository;

final readonly class CreateReceiptHandler
{
    public function __construct(
        private ReceiptRepository       $writeReceiptRepository,
        private ReadCandidacyRepository $readCandidacyRepository,
    )
    {
    }


    /**
     * @throws NotFoundCandidacyException
     */
    public function handle(CreateReceiptCommand $command): CreateReceiptResponse
    {
        $response = new CreateReceiptResponse();

        $candidacy = $this->getCandidacyOrThrowNotFoundException($command->candidacyId);

        $receipt = Receipt::create(
            candidacyId: $candidacy->snapshot()->id,
            date: $command->date
        );

        $this->writeReceiptRepository->add($receipt->snapshot());

        $response->isCreated = true;
        $response->message = ReceiptMessageEnum::RECEIPT_CREATED;
        $response->candidacyId = $receipt->snapshot()->candidacyId;

        return $response;
    }

    /**
     * @param string $candidacyId
     * @return Candidacy|null
     * @throws NotFoundCandidacyException
     */
    public function getCandidacyOrThrowNotFoundException(string $candidacyId): ?Candidacy
    {
        if (!$candidacy = $this->readCandidacyRepository->ofId($candidacyId))
            throw new NotFoundCandidacyException(CandidacyMessageEnum::CANDIDACY_NOT_FOUND);

        return $candidacy;
    }
}