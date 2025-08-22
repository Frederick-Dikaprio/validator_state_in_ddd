<?php

namespace Receipt\Tests\Unit\Repository;

use Receipt\Domain\Repository\ReceiptRepository;
use Receipt\Domain\Snapshots\ReceiptSnapshot;

class InMemoryReceiptRepository implements ReceiptRepository
{
    /**
     * @var ReceiptSnapshot[]
     */
    public array $receipts = [];

    #[\Override] public function add(ReceiptSnapshot $receiptSnapshot): void
    {
        $this->receipts[$receiptSnapshot->candidacyId] = $receiptSnapshot;
    }

    #[\Override] public function ofCandidacyId(string $receiptId): ?ReceiptSnapshot
    {
        return $this->receipts[$receiptId] ??= null;
    }
}