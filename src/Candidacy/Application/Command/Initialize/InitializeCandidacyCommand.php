<?php

namespace Candidacy\Application\Command\Initialize;

class InitializeCandidacyCommand
{
    public function __construct(
        public string  $fullName,
        public string  $email,
        public string  $dateOfBirth,
        public ?string $cvFileName,
    ){}
}