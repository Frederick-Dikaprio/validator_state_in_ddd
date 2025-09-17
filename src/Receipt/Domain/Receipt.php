<?php

namespace Receipt\Domain;

use Receipt\Domain\Snapshots\ReceiptSnapshot;

readonly  class Receipt
{
    private string $receiptNumber;

    private function __construct(
        private readonly string $id,
        private string          $candidacyId,
        private string          $date
    )
    {
    }

    public static function create(
        string $candidacyId,
        string $date
    ): self
    {
        $self = new self(
            id: uniqid(),
            candidacyId: $candidacyId,
            date: $date
        );
        $self->receiptNumber = $self->generateReceiptNumber();
        return $self;
    }

    public function generateReceiptNumber(): string
    {
        return 'R-' . str_pad($this->id, 5, '0', STR_PAD_LEFT) . '-' . date('Y');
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