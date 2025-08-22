<?php

namespace Receipt\Domain;

use Receipt\Domain\Snapshots\ReceiptSnapshot;

readonly  class Receipt
{
    private function __construct(
        private string             $id,
        private string             $candidacyId,
        private string             $receiptNumber,
        private \DateTimeImmutable $date
    ){}

    public static function create(
        string             $candidacyId,
        string             $receiptNumber,
        \DateTimeImmutable $date
    ): self
    {
        return new self(
            id: uniqid(),
            candidacyId: $candidacyId,
            receiptNumber: $receiptNumber,
            date: $date
        );
    }

    public function snapshot(): ReceiptSnapshot
    {
        return new ReceiptSnapshot(
            id: $this->id,
            candidacyId: $this->candidacyId,
            receiptNumber: $this->receiptNumber,
            date: $this->date
        );
    }
}