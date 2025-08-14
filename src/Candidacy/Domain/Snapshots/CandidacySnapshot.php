<?php

namespace Candidacy\Domain\Snapshots;

readonly class CandidacySnapshot
{

    /**
     * @param string $id
     * @param string $fullName
     * @param string $email
     * @param string $dateOfBirth
     * @param string|null $cvFileName
     */
    public function __construct(
        public string  $id,
        public string  $fullName,
        public string  $email,
        public string  $dateOfBirth,
        public ?string $cvFileName,
        public string  $currentState
    )
    {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'fullName' => $this->fullName,
            'email' => $this->email,
            'dateOfBirth' => $this->dateOfBirth,
            'cvFileName' => $this->cvFileName,
        ];
    }
}