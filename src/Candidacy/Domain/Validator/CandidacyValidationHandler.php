<?php

namespace Candidacy\Domain\Validator;

use Candidacy\Domain\Exceptions\InvalidCandidacyException;

class CandidacyValidationHandler
{
    /**
     * @param string $error
     * @return void
     * @throws InvalidCandidacyException
     */
    public function handleError(string $error): void
    {
        throw new InvalidCandidacyException($error);
    }
}