<?php

namespace Candidacy\Domain\Validator;

use Candidacy\Domain\Candidacy;
use Candidacy\Domain\Enums\CandidacyMinimumAgeRequiredEnum;
use Candidacy\Domain\Enums\CandidacyErrorMessageEnum;
use Candidacy\Domain\Exceptions\InvalidCandidacyException;

class CandidacyValidator
{
    const int MINIMUM_NAME_LENGTH = 3;

    public function __construct(
        private readonly Candidacy                  $candidacy,
        private readonly CandidacyValidationHandler $validationHandler
    ){}

    /**
     * @throws InvalidCandidacyException
     */
    public function validate(): void
    {
        if ($this->isFullNameEmpty()) {
            $this->handleError(CandidacyErrorMessageEnum::INVALID_NAME);
        }

        if ($this->isUnderAge()) {
            $this->handleError(CandidacyErrorMessageEnum::INVALID_AGE);
        }
    }

    private function isFullNameEmpty(): bool
    {
        $fullName = trim($this->candidacy->snapshot()->fullName);
        return empty($fullName) || strlen($fullName) < self::MINIMUM_NAME_LENGTH;
    }

    private function isUnderAge(): bool
    {
        $dateOfBirth = $this->candidacy->snapshot()->dateOfBirth;
        $age = date_diff(date_create($dateOfBirth), date_create('today'))->y;
        return $age < CandidacyMinimumAgeRequiredEnum::AGE_REQUIRED;
    }

    /**
     * @throws InvalidCandidacyException
     */
    private function handleError(string $error): void
    {
        $this->validationHandler->handleError($error);
    }
}