<?php

namespace Receipt\Application\Command\Create;

class CreateReceiptCommand
{
    public function __construct(
        public string $candidacyId,
        public string $receiptNumber,
        public string $date
    ){}
}