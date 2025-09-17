<?php

namespace Receipt\Application\Command\Create;

class CreateReceiptResponse
{
    public bool $isCreated;
    public string $candidacyId;
    public string $message;
}