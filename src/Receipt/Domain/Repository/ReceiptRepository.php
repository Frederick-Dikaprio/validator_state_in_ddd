<?php

namespace Receipt\Domain\Repository;

use Receipt\Domain\Snapshots\ReceiptSnapshot;

interface ReceiptRepository
{
    public function add(ReceiptSnapshot $receiptSnapshot): void;

    public function ofCandidacyId(string $receiptId): ?ReceiptSnapshot;
}