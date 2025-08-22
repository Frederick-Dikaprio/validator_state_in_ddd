<?php

namespace Receipt\Application\Command\Create;

use DateTimeImmutable;
use Receipt\Domain\Receipt;
use Receipt\Domain\Repository\ReceiptRepository;

final readonly class CreateReceiptHandler
{
    public function __construct(
        private ReceiptRepository $writeReceiptRepository
    )
    {
    }

    /**
     * @throws \Exception
     */
    public function handle(CreateReceiptCommand $command): CreateReceiptResponse
    {
        $response = new CreateReceiptResponse();

        $receipt = Receipt::create(
            candidacyId: $command->candidacyId,
            receiptNumber: $command->receiptNumber,
            date: new DateTimeImmutable($command->date)
        );

        $this->writeReceiptRepository->add($receipt->snapshot());

        $response->isCreated = true;
        $response->message = 'Receipt created successfully';

        return $response;
    }
}