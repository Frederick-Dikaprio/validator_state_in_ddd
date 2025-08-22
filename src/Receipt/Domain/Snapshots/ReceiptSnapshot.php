<?php

namespace Receipt\Domain\Snapshots;

class ReceiptSnapshot
{
    /**
     * @param string $id
     * @param string $candidacyId
     * @param string $receiptNumber
     * @param \DateTimeImmutable $date
     */
    public function __construct(
        public string             $id,
        public string             $candidacyId,
        public string             $receiptNumber,
        public \DateTimeImmutable $date
    ){}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'candidacyId' => $this->candidacyId,
            'receiptNumber' => $this->receiptNumber,
            'date' => $this->date->format('Y-m-d H:i:s'),
        ];
    }
}