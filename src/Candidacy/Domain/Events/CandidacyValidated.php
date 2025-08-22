<?php

namespace Candidacy\Domain\Events;

class CandidacyValidated
{

    /**
     * @param string $id
     * @param string $generateReceiptNumber
     */
    public function __construct(string $id, $param, $param1, string $generateReceiptNumber)
    {
    }
}