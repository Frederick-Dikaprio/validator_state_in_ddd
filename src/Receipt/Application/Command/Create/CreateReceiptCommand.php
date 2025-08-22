<?php

namespace Receipt\Application\Command\Create;

class CreateReceiptHandler
{
    public function __construct(
        public string $candidacyId,
        public string $receiptNumber,
        public string $date
    ){}
}