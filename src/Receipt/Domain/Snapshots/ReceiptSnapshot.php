<?php

namespace Receipt\Domain\Snapshots;

class ReceiptSnapshot
{
    /**
     * @param string $id
     * @param string $candidacyId
     * @param string $receiptNumber
     * @param string $date
     */
    public function __construct(
        public string $id,
        public string $candidacyId,
        public string $receiptNumber,
        public string $date
    )
    {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'candidacyId' => $this->candidacyId,
            'receiptNumber' => $this->receiptNumber,
            'date' => $this->date,
        ];
    }
}